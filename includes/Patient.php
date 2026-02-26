<?php
namespace DoctorChamber;

class Patient {
	public function __construct() {
		add_action( 'wp_ajax_dc_add_patient', [ $this, 'ajax_add_patient' ] );
		add_action( 'wp_ajax_dc_get_patient', [ $this, 'ajax_get_patient' ] );
		add_action( 'wp_ajax_dc_update_patient', [ $this, 'ajax_update_patient' ] );
		add_action( 'wp_ajax_dc_delete_patient', [ $this, 'ajax_delete_patient' ] );
		add_action( 'wp_ajax_dc_search_patients', [ $this, 'ajax_search_patients' ] );
	}

	public function ajax_search_patients() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		global $wpdb;
		$term = sanitize_text_field( $_GET['term'] );

		if ( empty( $term ) ) {
			wp_send_json_success( [] );
		}

		$patients = $wpdb->get_results( $wpdb->prepare(
			"SELECT id, full_name, phone FROM {$wpdb->prefix}dc_patients 
			WHERE full_name LIKE %s OR phone LIKE %s 
			LIMIT 10",
			'%' . $wpdb->esc_like( $term ) . '%',
			'%' . $wpdb->esc_like( $term ) . '%'
		) );

		wp_send_json_success( $patients );
	}

	public function ajax_add_patient() {
		check_ajax_referer( 'dc_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );
		}

		global $wpdb;
		$full_name   = sanitize_text_field( $_POST['full_name'] );
		$phone       = sanitize_text_field( $_POST['phone'] );
		$age         = intval( $_POST['age'] );
		$gender      = sanitize_text_field( $_POST['gender'] );
		$blood_group = sanitize_text_field( $_POST['blood_group'] );
		$address     = sanitize_textarea_field( $_POST['address'] );

		if ( empty( $full_name ) || empty( $phone ) ) {
			wp_send_json_error( [ 'message' => __( 'Full name and phone number are required.', 'doctor-chamber' ) ] );
		}

		$table_name = $wpdb->prefix . 'dc_patients';

		$result = $wpdb->insert(
			$table_name,
			[
				'full_name'   => $full_name,
				'phone'       => $phone,
				'age'         => $age,
				'gender'      => $gender,
				'blood_group' => $blood_group,
				'address'     => $address,
				'created_at'  => current_time( 'mysql' ),
			],
			[ '%s', '%s', '%d', '%s', '%s', '%s', '%s' ]
		);

		if ( $result ) {
			wp_send_json_success( [ 'message' => __( 'Patient added successfully!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Failed to add patient.', 'doctor-chamber' ) ] );
		}
	}

	public function ajax_get_patient() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		global $wpdb;
		$id = intval( $_GET['id'] );
		$patient = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}dc_patients WHERE id = %d", $id ) );

		if ( $patient ) {
			wp_send_json_success( $patient );
		} else {
			wp_send_json_error( [ 'message' => __( 'Patient not found.', 'doctor-chamber' ) ] );
		}
	}

	public function ajax_update_patient() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );
		}

		global $wpdb;
		$id = intval( $_POST['id'] );
		$full_name = sanitize_text_field( $_POST['full_name'] );
		$phone = sanitize_text_field( $_POST['phone'] );
		$age = intval( $_POST['age'] );
		$gender = sanitize_text_field( $_POST['gender'] );
		$blood_group = sanitize_text_field( $_POST['blood_group'] );
		$address = sanitize_textarea_field( $_POST['address'] );

		$result = $wpdb->update(
			"{$wpdb->prefix}dc_patients",
			[
				'full_name' => $full_name,
				'phone' => $phone,
				'age' => $age,
				'gender' => $gender,
				'blood_group' => $blood_group,
				'address' => $address
			],
			[ 'id' => $id ]
		);

		if ( $result !== false ) {
			wp_send_json_success( [ 'message' => __( 'Patient updated successfully!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Failed to update patient.', 'doctor-chamber' ) ] );
		}
	}

	public function ajax_delete_patient() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );
		}

		global $wpdb;
		$id = intval( $_POST['id'] );
		$result = $wpdb->delete( "{$wpdb->prefix}dc_patients", [ 'id' => $id ] );

		if ( $result ) {
			wp_send_json_success( [ 'message' => __( 'Patient deleted successfully!', 'doctor-chamber' ) ] );
		} else {
			wp_send_json_error( [ 'message' => __( 'Failed to delete patient.', 'doctor-chamber' ) ] );
		}
	}
}
