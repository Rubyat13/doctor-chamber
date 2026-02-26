<?php
namespace DoctorChamber;

class Main {
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
		new Shortcodes();
		new Chamber();
		new Queue();
		new Finance();
		new Prescription();
		new Patient();
		new Settings();
	}

	public function add_admin_menu() {
		add_menu_page(
			__( 'Dashboard', 'doctor-chamber' ),
			__( 'Doctor Chamber', 'doctor-chamber' ),
			'manage_options',
			'doctor-chamber',
			[ $this, 'render_dashboard' ],
			'dashicons-clipboard',
			25
		);

		add_submenu_page(
			'doctor-chamber',
			__( 'Patients', 'doctor-chamber' ),
			__( 'Patients', 'doctor-chamber' ),
			'manage_options',
			'dc-patients',
			[ $this, 'render_patients' ]
		);
	}

	public function enqueue_admin_assets( $hook ) {
		if ( strpos( $hook, 'doctor-chamber' ) === false && strpos( $hook, 'dc-patients' ) === false && strpos( $hook, 'dc-finance' ) === false && strpos( $hook, 'dc-queue' ) === false && strpos( $hook, 'dc-chambers' ) === false && strpos( $hook, 'dc-prescriptions' ) === false && strpos( $hook, 'dc-settings' ) === false ) {
			return;
		}

		wp_enqueue_style( 'dc-admin-style', DC_PLUGIN_URL . 'assets/css/admin-style.css', [], DC_VERSION );
		
		// Flatpickr for calendars
		wp_enqueue_style( 'flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css', [], '4.6.13' );
		wp_enqueue_script( 'flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr', [], '4.6.13', true );

		wp_enqueue_script( 'dc-admin-script', DC_PLUGIN_URL . 'assets/js/admin-script.js', [ 'jquery', 'flatpickr' ], DC_VERSION, true );

		// Localize for AJAX
		wp_localize_script( 'dc-admin-script', 'dc_ajax', [
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'home_url' => home_url( '/' ),
			'nonce'    => wp_create_nonce( 'dc_nonce' )
		] );
	}

	public function enqueue_frontend_assets() {
		wp_enqueue_script( 'jquery' );
		wp_enqueue_style( 'flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css', [], '4.6.13' );
		wp_enqueue_script( 'flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr', [], '4.6.13', true );
	}

	public function render_dashboard() {
		global $wpdb;
		$today = current_time( 'Y-m-d' );

		// 1. Appointments Stats
		$appointments_summary = $wpdb->get_row( $wpdb->prepare( "
			SELECT 
				COUNT(a.id) as total,
				SUM(CASE WHEN a.status = 'waiting' THEN 1 ELSE 0 END) as waiting
			FROM {$wpdb->prefix}dc_appointments a
			JOIN {$wpdb->prefix}dc_sessions s ON a.session_id = s.id
			WHERE s.session_date = %s
		", $today ) );

		// 2. Current Token
		$current_token = $wpdb->get_var( $wpdb->prepare( "
			SELECT a.serial_number 
			FROM {$wpdb->prefix}dc_appointments a
			JOIN {$wpdb->prefix}dc_sessions s ON a.session_id = s.id
			WHERE s.session_date = %s AND a.status = 'ongoing'
			LIMIT 1
		", $today ) );

		// 3. Financial Stats for Today
		$finance_summary = $wpdb->get_row( $wpdb->prepare( "
			SELECT 
				SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as revenue,
				SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense
			FROM {$wpdb->prefix}dc_transactions
			WHERE DATE(transaction_date) = %s
		", $today ) );

		// 4. Patient Count
		$total_patients = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}dc_patients" );

		// 5. Today's Sessions
		$today_sessions = $wpdb->get_results( $wpdb->prepare( "
			SELECT s.*, c.name as chamber_name
			FROM {$wpdb->prefix}dc_sessions s
			JOIN {$wpdb->prefix}dc_chambers c ON s.chamber_id = c.id
			WHERE s.session_date = %s
			ORDER BY s.start_time ASC
		", $today ) );

		$stats = [
			'total_appointments' => isset($appointments_summary->total) ? intval($appointments_summary->total) : 0,
			'waiting_patients'   => isset($appointments_summary->waiting) ? intval($appointments_summary->waiting) : 0,
			'current_token'      => $current_token ?: '—',
			'revenue'            => isset($finance_summary->revenue) ? floatval($finance_summary->revenue) : 0,
			'expense'            => isset($finance_summary->expense) ? floatval($finance_summary->expense) : 0,
			'total_patients'     => intval($total_patients) ?: 0,
			'sessions_count'     => count($today_sessions),
			'net_profit'         => (isset($finance_summary->revenue) ? floatval($finance_summary->revenue) : 0) - (isset($finance_summary->expense) ? floatval($finance_summary->expense) : 0)
		];

		include DC_PLUGIN_DIR . 'templates/admin-dashboard.php';
	}

	public function render_patients() {
		include DC_PLUGIN_DIR . 'templates/patients-list.php';
	}
}
