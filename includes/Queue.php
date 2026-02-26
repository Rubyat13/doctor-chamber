<?php
namespace DoctorChamber;

class Queue {
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_queue_menu' ], 40 );
		add_action( 'wp_ajax_dc_save_session', [ $this, 'ajax_save_session' ] );
		add_action( 'wp_ajax_dc_get_sessions', [ $this, 'ajax_get_sessions' ] );
		add_action( 'wp_ajax_dc_get_session_patients', [ $this, 'ajax_get_session_patients' ] );
		add_action( 'wp_ajax_dc_update_appointment_status', [ $this, 'ajax_update_appointment_status' ] );
		add_action( 'wp_ajax_dc_add_to_queue', [ $this, 'ajax_add_to_queue' ] );
		add_action( 'wp_ajax_dc_delete_appointment', [ $this, 'ajax_delete_appointment' ] );
		add_action( 'wp_ajax_dc_update_appointment_serial', [ $this, 'ajax_update_appointment_serial' ] );
		add_action( 'wp_ajax_dc_delete_session', [ $this, 'ajax_delete_session' ] );

		// Visitor facing live queue
		add_action( 'wp_ajax_dc_get_visitor_queue', [ $this, 'ajax_get_visitor_queue' ] );
		add_action( 'wp_ajax_nopriv_dc_get_visitor_queue', [ $this, 'ajax_get_visitor_queue' ] );
		add_action( 'wp_ajax_dc_get_all_appointments', [ $this, 'ajax_get_all_appointments' ] );

		// Ensure max_patients column exists
		$this->ensure_sessions_table_schema();
	}

	private function ensure_sessions_table_schema() {
		global $wpdb;
		$table_name = "{$wpdb->prefix}dc_sessions";
		$column = $wpdb->get_results( $wpdb->prepare( "SHOW COLUMNS FROM $table_name LIKE %s", 'max_patients' ) );
		if ( empty( $column ) ) {
			$wpdb->query( "ALTER TABLE $table_name ADD max_patients int(11) DEFAULT 0 AFTER end_time" );
		}
	}

	public function ajax_get_visitor_queue() {
		global $wpdb;
		$session_id = intval( $_GET['session_id'] );

		if ( ! $session_id ) {
			wp_send_json_error( 'Invalid session ID' );
		}

		$patients = $wpdb->get_results( $wpdb->prepare(
			"SELECT 
				a.serial_number, 
				a.status, 
				p.full_name,
				CASE 
                    WHEN CHAR_LENGTH(p.phone) > 4 THEN CONCAT(SUBSTRING(p.phone, 1, 3), '****', SUBSTRING(p.phone, -2))
                    ELSE '****'
                END as phone
			FROM {$wpdb->prefix}dc_appointments a
			JOIN {$wpdb->prefix}dc_patients p ON a.patient_id = p.id
			WHERE a.session_id = %d
			ORDER BY a.serial_number ASC",
			$session_id
		) );

		// Get session info
		$session = $wpdb->get_row( $wpdb->prepare(
			"SELECT s.*, c.name as chamber_name 
			 FROM {$wpdb->prefix}dc_sessions s
			 JOIN {$wpdb->prefix}dc_chambers c ON s.chamber_id = c.id
			 WHERE s.id = %d",
			$session_id
		) );

		wp_send_json_success( [
			'patients' => $patients,
			'session'  => $session
		] );
	}

	public function ajax_get_session_patients() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		global $wpdb;
		$session_id = intval( $_GET['session_id'] );

		$patients = $wpdb->get_results( $wpdb->prepare(
			"SELECT a.*, p.full_name, p.phone, t.id as transaction_id
			FROM {$wpdb->prefix}dc_appointments a
			JOIN {$wpdb->prefix}dc_patients p ON a.patient_id = p.id
			LEFT JOIN {$wpdb->prefix}dc_transactions t ON a.id = t.appointment_id
			WHERE a.session_id = %d
			ORDER BY a.serial_number ASC",
			$session_id
		) );

		wp_send_json_success( $patients );
	}

	public function ajax_update_appointment_status() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );

		global $wpdb;
		$id     = intval( $_POST['id'] );
		$status = sanitize_text_field( $_POST['status'] );

		// If status is ongoing, make sure no other appointment in the same session is ongoing
		if ( $status === 'ongoing' ) {
			$session_id = $wpdb->get_var( $wpdb->prepare( "SELECT session_id FROM {$wpdb->prefix}dc_appointments WHERE id = %d", $id ) );
			$wpdb->update( "{$wpdb->prefix}dc_appointments", [ 'status' => 'waiting' ], [ 'session_id' => $session_id, 'status' => 'ongoing' ] );
		}

		$result = $wpdb->update( "{$wpdb->prefix}dc_appointments", [ 'status' => $status ], [ 'id' => $id ] );

		if ( $result !== false ) {
			wp_send_json_success( [ 'message' => __( 'Status updated!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Database update failed.', 'doctor-chamber' ) ] );
		}
	}

	public function ajax_add_to_queue() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

		global $wpdb;
		$session_id = intval( $_POST['session_id'] );
		$is_new     = $_POST['is_new'] === '1';
		
		if ( $is_new ) {
			$name   = sanitize_text_field( $_POST['patient_name'] );
			$phone  = sanitize_text_field( $_POST['patient_phone'] );
			if ( empty($name) || empty($phone) ) wp_send_json_error(['message' => __('Name and Phone are required.', 'doctor-chamber')]);
			
			// Try to find existing first
			$patient_id = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$wpdb->prefix}dc_patients WHERE phone = %s", $phone ) );
			
			if ( ! $patient_id ) {
				$wpdb->insert( "{$wpdb->prefix}dc_patients", [
					'full_name' => $name,
					'phone'     => $phone,
					'created_at' => current_time( 'mysql' )
				] );
				$patient_id = $wpdb->insert_id;
			}
		} else {
			$patient_id = intval( $_POST['patient_id'] );
		}

		if ( ! $patient_id ) wp_send_json_error(['message' => __('Patient not found.', 'doctor-chamber')]);

		// Assign Serial
		$last_serial = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(serial_number) FROM {$wpdb->prefix}dc_appointments WHERE session_id = %d", $session_id ) );
		$next_serial = intval($last_serial) + 1;

		$result = $wpdb->insert( "{$wpdb->prefix}dc_appointments", [
			'session_id'    => $session_id,
			'patient_id'    => $patient_id,
			'serial_number' => $next_serial,
			'status'        => 'waiting',
			'created_at'    => current_time( 'mysql' )
		] );

		if ( $result ) {
			wp_send_json_success( [ 'message' => __( 'Added to queue!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error();
		}
	}

	public function ajax_delete_appointment() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

		global $wpdb;
		$id = intval( $_POST['id'] );
		$result = $wpdb->delete( "{$wpdb->prefix}dc_appointments", [ 'id' => $id ] );

		if ( $result ) {
			wp_send_json_success();
		} else {
			wp_send_json_error();
		}
	}

	public function ajax_update_appointment_serial() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

		global $wpdb;
		$id     = intval( $_POST['id'] );
		$serial = intval( $_POST['serial'] );

		$result = $wpdb->update( "{$wpdb->prefix}dc_appointments", [ 'serial_number' => $serial ], [ 'id' => $id ] );

		if ( $result !== false ) {
			wp_send_json_success();
		} else {
			wp_send_json_error();
		}
	}

	public function add_queue_menu() {
		add_submenu_page(
			'doctor-chamber',
			__( 'Queue Management', 'doctor-chamber' ),
			__( 'Queue Management', 'doctor-chamber' ),
			'manage_options',
			'dc-queue',
			[ $this, 'render_queue_page' ]
		);
	}

	public function ajax_save_session() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );
		}

		global $wpdb;
		$chamber_id    = intval( $_POST['chamber_id'] );
		$session_dates = sanitize_text_field( $_POST['session_dates'] ); // Comma-separated string
		$start_time    = sanitize_text_field( $_POST['start_time'] );
		$end_time      = sanitize_text_field( $_POST['end_time'] );
		$max_patients  = intval( $_POST['max_patients'] );

		if ( empty( $session_dates ) ) {
			wp_send_json_error( [ 'message' => __( 'Please select at least one date.', 'doctor-chamber' ) ] );
		}

		$dates = explode( ', ', $session_dates );
		$success_count = 0;

		foreach ( $dates as $date ) {
			$date = trim($date);
			if ( empty($date) ) continue;

			$result = $wpdb->insert(
				"{$wpdb->prefix}dc_sessions",
				[
					'chamber_id'   => $chamber_id,
					'session_date' => $date,
					'start_time'   => $start_time,
					'end_time'     => $end_time,
					'max_patients' => $max_patients,
					'status'       => 'scheduled',
					'created_at'   => current_time( 'mysql' )
				]
			);
			if ( $result ) $success_count++;
		}

		if ( $success_count > 0 ) {
			wp_send_json_success( [ 'message' => sprintf( __( '%d sessions created successfully!', 'doctor-chamber' ), $success_count ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Failed to create sessions.', 'doctor-chamber' ) ] );
		}
	}

	public function ajax_delete_session() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );
		}

		global $wpdb;
		$id = intval( $_POST['id'] );

		// 1. Delete associated appointments first
		$wpdb->delete( "{$wpdb->prefix}dc_appointments", [ 'session_id' => $id ] );

		// 2. Delete the session
		$result = $wpdb->delete( "{$wpdb->prefix}dc_sessions", [ 'id' => $id ] );

		if ( $result ) {
			wp_send_json_success( [ 'message' => __( 'Session deleted successfully!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Failed to delete session.', 'doctor-chamber' ) ] );
		}
	}

	public function ajax_get_sessions() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		global $wpdb;
		$date = sanitize_text_field( $_GET['date'] );
		
		$sessions = $wpdb->get_results( $wpdb->prepare(
			"SELECT s.*, c.name as chamber_name 
			FROM {$wpdb->prefix}dc_sessions s
			JOIN {$wpdb->prefix}dc_chambers c ON s.chamber_id = c.id
			WHERE s.session_date = %s
			ORDER BY s.start_time ASC",
			$date
		) );

		wp_send_json_success( $sessions );
	}

	public function ajax_get_all_appointments() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		global $wpdb;

		$appointments = $wpdb->get_results( "
			SELECT 
				a.id,
				a.status,
				a.serial_number,
				a.patient_id,
				a.created_at as booking_time,
				p.full_name as patient_name,
				p.phone as patient_phone,
				c.name as chamber_name,
				s.session_date,
				s.start_time,
				t.id as transaction_id
			FROM {$wpdb->prefix}dc_appointments a
			JOIN {$wpdb->prefix}dc_patients p ON a.patient_id = p.id
			JOIN {$wpdb->prefix}dc_sessions s ON a.session_id = s.id
			JOIN {$wpdb->prefix}dc_chambers c ON s.chamber_id = c.id
			LEFT JOIN {$wpdb->prefix}dc_transactions t ON a.id = t.appointment_id
			ORDER BY s.session_date DESC, s.start_time DESC, a.serial_number ASC
		" );

		foreach ( $appointments as $a ) {
			$a->formatted_date = date_i18n( 'M j, Y', strtotime( $a->session_date ) );
			$a->day_name = date_i18n( 'l', strtotime( $a->session_date ) );
			$a->formatted_time = date( 'h:i A', strtotime( $a->start_time ) );
			$a->payment_status = $a->transaction_id ? 'Paid' : 'Unpaid';
			$a->presence_status = ( $a->status === 'visited' || $a->status === 'completed' ) ? 'Visited' : 'Upcoming';
		}

		wp_send_json_success( $appointments );
	}

	public function render_queue_page() {
		include DC_PLUGIN_DIR . 'templates/queue-management.php';
	}
}
