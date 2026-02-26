<?php
namespace DoctorChamber;

class Finance {
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_finance_menu' ], 50 );
		add_action( 'wp_ajax_dc_collect_consulting_fee', [ $this, 'ajax_collect_consulting_fee' ] );
		add_action( 'wp_ajax_dc_save_manual_transaction', [ $this, 'ajax_save_manual_transaction' ] );
		add_action( 'wp_ajax_dc_export_transactions', [ $this, 'ajax_export_transactions' ] );

		$this->ensure_transactions_table_schema();
	}

	public function ajax_export_transactions() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_die( __( 'Permission denied.', 'doctor-chamber' ) );

		global $wpdb;
		$start_date = isset($_GET['start_date']) ? sanitize_text_field($_GET['start_date']) : '';
		$end_date = isset($_GET['end_date']) ? sanitize_text_field($_GET['end_date']) : '';
		$search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';

		$where = "";
		$params = [];
		if ($start_date) {
			$where .= " AND t.transaction_date >= %s";
			$params[] = $start_date;
		}
		if ($end_date) {
			$where .= " AND t.transaction_date <= %s";
			$params[] = $end_date;
		}
		if ($search) {
			$where .= " AND (p.full_name LIKE %s OR p.phone LIKE %s OR t.description LIKE %s)";
			$params[] = '%' . $wpdb->esc_like($search) . '%';
			$params[] = '%' . $wpdb->esc_like($search) . '%';
			$params[] = '%' . $wpdb->esc_like($search) . '%';
		}

		$sql = "
			SELECT t.*, p.full_name as patient_name 
			FROM {$wpdb->prefix}dc_transactions t
			LEFT JOIN {$wpdb->prefix}dc_patients p ON t.patient_id = p.id
			WHERE 1=1 $where
			ORDER BY t.created_at DESC
		";

		if (!empty($params)) {
			$results = $wpdb->get_results( $wpdb->prepare($sql, ...$params) );
		} else {
			$results = $wpdb->get_results( $sql );
		}

		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename=transactions_' . current_time('Y-m-d') . '.csv');

		$output = fopen('php://output', 'w');
		fputcsv($output, [
			__('Date', 'doctor-chamber'),
			__('Type', 'doctor-chamber'),
			__('Category', 'doctor-chamber'),
			__('Patient/Details', 'doctor-chamber'),
			__('Amount', 'doctor-chamber'),
			__('Payment Method', 'doctor-chamber'),
			__('Description', 'doctor-chamber')
		]);

		foreach ($results as $row) {
			fputcsv($output, [
				$row->transaction_date,
				ucfirst($row->type),
				$row->category,
				$row->patient_name ?: $row->description,
				$row->amount,
				$row->payment_method,
				$row->description
			]);
		}
		fclose($output);
		exit;
	}

	public function ajax_save_manual_transaction() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );

		global $wpdb;
		$type        = sanitize_text_field( $_POST['type'] );
		$amount      = floatval( $_POST['amount'] );
		$category    = sanitize_text_field( $_POST['category'] );
		$method      = sanitize_text_field( $_POST['method'] );
		$date        = sanitize_text_field( $_POST['date'] );
		$patient_id  = isset($_POST['patient_id']) ? intval($_POST['patient_id']) : 0;
		$patient_name_search = isset($_POST['patient_name_search']) ? sanitize_text_field($_POST['patient_name_search']) : '';
		$description = sanitize_textarea_field( $_POST['description'] );

		if ( ! empty($patient_name_search) && ! $patient_id ) {
			$description = ( ! empty($description) ? $patient_name_search . ' - ' . $description : $patient_name_search );
		}

		if ( ! in_array( $type, [ 'income', 'expense' ] ) || $amount <= 0 || empty( $category ) ) {
			wp_send_json_error( [ 'message' => __( 'Please fill all required fields.', 'doctor-chamber' ) ] );
		}

		$result = $wpdb->insert( "{$wpdb->prefix}dc_transactions", [
			'type'             => $type,
			'amount'           => $amount,
			'category'         => $category,
			'payment_method'   => $method,
			'patient_id'       => $patient_id,
			'transaction_date' => $date ?: current_time( 'mysql' ),
			'description'      => $description,
			'created_at'       => current_time( 'mysql' )
		] );

		if ( $result !== false ) {
			wp_send_json_success( [ 'message' => __( 'Transaction saved!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Database error.', 'doctor-chamber' ) ] );
		}
	}

	private function ensure_transactions_table_schema() {
		global $wpdb;
		$table_name = "{$wpdb->prefix}dc_transactions";
		$column = $wpdb->get_results( $wpdb->prepare( "SHOW COLUMNS FROM $table_name LIKE %s", 'appointment_id' ) );
		if ( empty( $column ) ) {
			$wpdb->query( "ALTER TABLE $table_name ADD appointment_id bigint(20) AFTER patient_id" );
		}
	}

	public function add_finance_menu() {
		add_submenu_page(
			'doctor-chamber',
			__( 'Finance', 'doctor-chamber' ),
			__( 'Finance', 'doctor-chamber' ),
			'manage_options',
			'dc-finance',
			[ $this, 'render_finance_page' ]
		);
	}

	public function ajax_collect_consulting_fee() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );

		global $wpdb;
		$patient_id     = intval( $_POST['patient_id'] );
		$appointment_id = intval( $_POST['appointment_id'] );
		$amount         = floatval( $_POST['amount'] );
		$method         = sanitize_text_field( $_POST['method'] );
		$description    = sanitize_textarea_field( $_POST['description'] );

		if ( ! $patient_id || ! $appointment_id || $amount <= 0 ) {
			wp_send_json_error( [ 'message' => __( 'Invalid data provided.', 'doctor-chamber' ) ] );
		}

		$result = $wpdb->insert( "{$wpdb->prefix}dc_transactions", [
			'type'             => 'income',
			'amount'           => $amount,
			'category'         => 'Consulting Fee',
			'payment_method'   => $method,
			'patient_id'       => $patient_id,
			'appointment_id'   => $appointment_id,
			'transaction_date' => current_time( 'mysql' ),
			'description'      => $description,
			'created_at'       => current_time( 'mysql' )
		] );

		if ( $result !== false ) {
			wp_send_json_success( [ 'message' => __( 'Fee collected successfully!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Failed to save transaction.', 'doctor-chamber' ) ] );
		}
	}

	public function render_finance_page() {
		global $wpdb;
		
		$start_date = isset($_GET['start_date']) ? sanitize_text_field($_GET['start_date']) : '';
		$end_date = isset($_GET['end_date']) ? sanitize_text_field($_GET['end_date']) : '';
		$search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';

		$where = "";
		$params = [];
		if ($start_date) {
			$where .= " AND t.transaction_date >= %s";
			$params[] = $start_date;
		}
		if ($end_date) {
			$where .= " AND t.transaction_date <= %s";
			$params[] = $end_date;
		}
		if ($search) {
			$where .= " AND (p.full_name LIKE %s OR p.phone LIKE %s OR t.description LIKE %s)";
			$params[] = '%' . $wpdb->esc_like($search) . '%';
			$params[] = '%' . $wpdb->esc_like($search) . '%';
			$params[] = '%' . $wpdb->esc_like($search) . '%';
		}

		$sql = "
			SELECT t.*, p.full_name as patient_name 
			FROM {$wpdb->prefix}dc_transactions t
			LEFT JOIN {$wpdb->prefix}dc_patients p ON t.patient_id = p.id
			WHERE 1=1 $where
			ORDER BY t.created_at DESC
		";

		if (!empty($params)) {
			$transactions = $wpdb->get_results( $wpdb->prepare($sql, ...$params) );
		} else {
			$transactions = $wpdb->get_results( $sql );
		}

		$today = current_time('Y-m-d');
		$summary = [
			'today_income' => 0,
			'cash'         => 0,
			'digital'      => 0,
			'total_income' => 0,
			'total_expense'=> 0,
			'net_profit'   => 0
		];

		foreach ( $transactions as $t ) {
			if ( $t->type === 'income' ) {
				$summary['total_income'] += $t->amount;
				if ( date('Y-m-d', strtotime($t->created_at)) === $today ) {
					$summary['today_income'] += $t->amount;
				}
				if ( in_array($t->payment_method, ['Cash', '💵 Cash'])) {
					$summary['cash'] += $t->amount;
				} else if ( in_array($t->payment_method, ['bKash', 'Nagad', '📱 bKash', '📱 Nagad'])) {
					$summary['digital'] += $t->amount;
				}
			} else {
				$summary['total_expense'] += $t->amount;
			}
		}
		$summary['net_profit'] = $summary['total_income'] - $summary['total_expense'];

		include DC_PLUGIN_DIR . 'templates/finance.php';
	}
}
