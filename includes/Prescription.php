<?php
namespace DoctorChamber;

class Prescription {
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_prescription_menu' ], 35 );
		add_action( 'wp_ajax_dc_save_prescription', [ $this, 'ajax_save_prescription' ] );
		add_action( 'wp_ajax_dc_delete_prescription', [ $this, 'ajax_delete_prescription' ] );
		add_action( 'wp_ajax_dc_print_prescription', [ $this, 'ajax_print_prescription' ] );
		add_action( 'wp_ajax_dc_search_patients_for_prescription', [ $this, 'ajax_search_patients' ] );
		add_action( 'wp_ajax_dc_get_patient_prescriptions', [ $this, 'ajax_get_patient_prescriptions' ] );
		
		// Ensure table exists (in case activation hook didn't run or table was missing)
		if ( is_admin() ) {
			\DoctorChamber\Database::install();
		}
	}

	public function add_prescription_menu() {
		add_submenu_page(
			'doctor-chamber',
			__( 'Prescriptions', 'doctor-chamber' ),
			__( 'Prescriptions', 'doctor-chamber' ),
			'manage_options',
			'dc-prescriptions',
			[ $this, 'render_prescription_page' ]
		);
	}

	public function render_prescription_page() {
		include DC_PLUGIN_DIR . 'templates/prescription-list.php';
	}

	public function render_template_settings_page() {
		if ( isset( $_POST['dc_save_template_settings'] ) && check_admin_referer( 'dc_save_template', 'dc_template_nonce' ) ) {
			$settings = [
				'doctor_name'      => sanitize_text_field( $_POST['doctor_name'] ),
				'credentials'      => sanitize_textarea_field( $_POST['credentials'] ),
				'chamber_name'     => sanitize_text_field( $_POST['chamber_name'] ),
				'chamber_info'     => sanitize_textarea_field( $_POST['chamber_info'] ),
				'contact_numbers'  => sanitize_text_field( $_POST['contact_numbers'] ),
				'specialization'   => sanitize_textarea_field( $_POST['specialization'] ),
				'timing_info'      => sanitize_text_field( $_POST['timing_info'] ),
				'watermark_text'   => sanitize_text_field( $_POST['watermark_text'] ),
			];
			update_option( 'dc_prescription_settings', $settings );
			echo '<div class="updated"><p>' . __( 'Settings saved successfully!', 'doctor-chamber' ) . '</p></div>';
		}
		
		$settings = get_option( 'dc_prescription_settings', [] );
		include DC_PLUGIN_DIR . 'templates/template-edit.php';
	}

	public function ajax_search_patients() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		
		global $wpdb;
		$term = sanitize_text_field( $_GET['term'] );
		
		$patients = $wpdb->get_results( $wpdb->prepare(
			"SELECT id, full_name, phone FROM {$wpdb->prefix}dc_patients 
			WHERE full_name LIKE %s OR phone LIKE %s LIMIT 10",
			'%' . $wpdb->esc_like( $term ) . '%',
			'%' . $wpdb->esc_like( $term ) . '%'
		) );
		
		wp_send_json_success( $patients );
	}

	public function ajax_save_prescription() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );
		}

		global $wpdb;
		$chamber_id = isset($_POST['chamber_id']) ? intval( $_POST['chamber_id'] ) : 0;
		$doctor_id = get_current_user_id();
		$diagnosis = sanitize_textarea_field( $_POST['diagnosis'] );
		$medicines = isset($_POST['medicines']) ? json_encode( $_POST['medicines'] ) : '[]';
		$notes = sanitize_textarea_field( $_POST['notes'] );

		$patient_id = 0;
		$is_new_patient = isset( $_POST['is_new_patient'] ) && $_POST['is_new_patient'] === '1';

		if ( $is_new_patient ) {
			$new_name = sanitize_text_field( $_POST['new_patient_name'] );
			$new_phone = sanitize_text_field( $_POST['new_patient_phone'] );
			$new_age = intval( $_POST['new_patient_age'] );
			$new_gender = sanitize_text_field( $_POST['new_patient_gender'] );

			if ( empty( $new_name ) || empty( $new_phone ) ) {
				wp_send_json_error( [ 'message' => __( 'Patient name and phone are required for new patients.', 'doctor-chamber' ) ] );
			}

			$wpdb->insert( "{$wpdb->prefix}dc_patients", [
				'full_name' => $new_name,
				'phone'     => $new_phone,
				'age'       => $new_age,
				'gender'    => $new_gender,
				'created_at' => current_time( 'mysql' )
			] );
			$patient_id = $wpdb->insert_id;
		} else {
			$patient_id = intval( $_POST['patient_id'] );
		}

		if ( ! $patient_id ) {
			wp_send_json_error( [ 'message' => __( 'Please select a patient or add a new one.', 'doctor-chamber' ) ] );
		}

		$result = $wpdb->insert( "{$wpdb->prefix}dc_prescriptions", [
			'patient_id' => $patient_id,
			'doctor_id'  => $doctor_id,
			'chamber_id' => $chamber_id ? $chamber_id : null,
			'diagnosis'  => $diagnosis,
			'medicines'  => $medicines,
			'notes'      => $notes,
			'created_at' => current_time( 'mysql' )
		], [ '%d', '%d', '%d', '%s', '%s', '%s', '%s' ] );

		if ( $result ) {
			wp_send_json_success( [ 'message' => __( 'Prescription saved successfully!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 
				'message' => __( 'Failed to save prescription.', 'doctor-chamber' ),
				'error'   => $wpdb->last_error 
			] );
		}
	}

	public function ajax_delete_prescription() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );
		}

		global $wpdb;
		$id = intval( $_POST['id'] );
		$result = $wpdb->delete( "{$wpdb->prefix}dc_prescriptions", [ 'id' => $id ] );

		if ( $result ) {
			wp_send_json_success( [ 'message' => __( 'Prescription deleted successfully!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Failed to delete prescription.', 'doctor-chamber' ) ] );
		}
	}

	public function ajax_print_prescription() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		
		global $wpdb;
		$id = intval( $_GET['id'] );
		
		$prescription = $wpdb->get_row( $wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}dc_prescriptions WHERE id = %d", $id
		) );

		if ( ! $prescription ) {
			wp_die( __( 'Prescription not found.', 'doctor-chamber' ) );
		}

		$patient = $wpdb->get_row( $wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}dc_patients WHERE id = %d", $prescription->patient_id
		) );

		$chamber = null;
		if ( $prescription->chamber_id ) {
			$chamber = $wpdb->get_row( $wpdb->prepare(
				"SELECT * FROM {$wpdb->prefix}dc_chambers WHERE id = %d", $prescription->chamber_id
			) );
		}

		include DC_PLUGIN_DIR . 'templates/print-prescription.php';
		exit;
	}

	public function ajax_get_patient_prescriptions() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		global $wpdb;

		$patient_id = intval( $_GET['patient_id'] );
		if ( ! $patient_id ) {
			wp_send_json_error( [ 'message' => __( 'Invalid patient ID.', 'doctor-chamber' ) ] );
		}

		$prescriptions = $wpdb->get_results( $wpdb->prepare(
			"SELECT p.*, c.name as chamber_name 
			FROM {$wpdb->prefix}dc_prescriptions p
			LEFT JOIN {$wpdb->prefix}dc_chambers c ON p.chamber_id = c.id
			WHERE p.patient_id = %d
			ORDER BY p.created_at DESC",
			$patient_id
		) );

		// Format medicines for frontend if needed
		foreach ( $prescriptions as $p ) {
			$p->medicines = json_decode( $p->medicines );
			$p->formatted_date = date( 'M j, Y', strtotime( $p->created_at ) );
		}

		wp_send_json_success( $prescriptions );
	}
}
