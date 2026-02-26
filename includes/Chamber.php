<?php
namespace DoctorChamber;

class Chamber {
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_chamber_menu' ], 30 );
		add_action( 'wp_ajax_dc_save_chamber', [ $this, 'ajax_save_chamber' ] );
		add_action( 'wp_ajax_dc_get_chamber_staff', [ $this, 'ajax_get_chamber_staff' ] );
	}

	public function add_chamber_menu() {
		add_submenu_page(
			'doctor-chamber',
			__( 'Chambers', 'doctor-chamber' ),
			__( 'Chambers', 'doctor-chamber' ),
			'manage_options',
			'dc-chambers',
			[ $this, 'render_chambers' ]
		);
	}

	public function render_chambers() {
		include DC_PLUGIN_DIR . 'templates/chambers-list.php';
	}

	public function ajax_save_chamber() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'doctor-chamber' ) ] );
		}

		global $wpdb;
		$chamber_id = isset( $_POST['chamber_id'] ) ? intval( $_POST['chamber_id'] ) : 0;
		$name = sanitize_text_field( $_POST['chamber_name'] );
		$address = sanitize_textarea_field( $_POST['chamber_address'] );
		$phone = sanitize_text_field( $_POST['chamber_phone'] );

		$data = [
			'name' => $name,
			'address' => $address,
			'phone' => $phone,
		];

		if ( $chamber_id > 0 ) {
			$wpdb->update( "{$wpdb->prefix}dc_chambers", $data, [ 'id' => $chamber_id ] );
		} else {
			$wpdb->insert( "{$wpdb->prefix}dc_chambers", $data );
			$chamber_id = $wpdb->insert_id;
		}

		// Handle staff creation/assignment
		if ( isset( $_POST['staff'] ) && is_array( $_POST['staff'] ) ) {
			foreach ( $_POST['staff'] as $staff_json ) {
				$staff_data = json_decode( stripslashes( $staff_json ), true );
				
				if ( ! $staff_data || empty( $staff_data['email'] ) ) continue;

				$email = sanitize_email( $staff_data['email'] );
				$name = sanitize_text_field( $staff_data['name'] );
				$role = sanitize_text_field( $staff_data['role'] );
				$password = $staff_data['password'];

				// 1. Create WP User if not exists
				$user_id = email_exists( $email );
				if ( ! $user_id ) {
					$username = strstr( $email, '@', true );
					// Ensure unique username
					if ( username_exists( $username ) ) {
						$username .= '_' . wp_generate_password( 4, false );
					}
					
					$user_id = wp_create_user( $username, $password, $email );
					if ( ! is_wp_error( $user_id ) ) {
						wp_update_user( [
							'ID' => $user_id,
							'display_name' => $name,
							'first_name' => $name,
							'role' => 'subscriber' // Default role for staff
						] );
					}
				}

				if ( $user_id && ! is_wp_error( $user_id ) ) {
					// 2. Add to dc_staff if not already there
					$staff_id = $wpdb->get_var( $wpdb->prepare(
						"SELECT id FROM {$wpdb->prefix}dc_staff WHERE wp_user_id = %d",
						$user_id
					) );

					if ( ! $staff_id ) {
						$wpdb->insert( "{$wpdb->prefix}dc_staff", [
							'wp_user_id' => $user_id,
							'full_name' => $name,
							'email' => $email,
							'role' => $role
						] );
						$staff_id = $wpdb->insert_id;
					}

					// 3. Link to chamber
					$exists = $wpdb->get_var( $wpdb->prepare(
						"SELECT id FROM {$wpdb->prefix}dc_chamber_staff WHERE chamber_id = %d AND staff_id = %d",
						$chamber_id,
						$staff_id
					) );

					if ( ! $exists ) {
						$wpdb->insert( "{$wpdb->prefix}dc_chamber_staff", [
							'chamber_id' => $chamber_id,
							'staff_id' => $staff_id
						] );
					}
				}
			}
		}


		wp_send_json_success( [ 'message' => __( 'Chamber and Staff saved successfully!', 'doctor-chamber' ) ] );
	}

	public function ajax_get_chamber_staff() {
		check_ajax_referer( 'dc_nonce', 'nonce' );
		
		global $wpdb;
		$chamber_id = intval( $_GET['chamber_id'] );
		
		$staff = $wpdb->get_results( $wpdb->prepare(
			"SELECT s.* FROM {$wpdb->prefix}dc_staff s 
			JOIN {$wpdb->prefix}dc_chamber_staff cs ON s.id = cs.staff_id 
			WHERE cs.chamber_id = %d",
			$chamber_id
		) );
		
		wp_send_json_success( $staff );
	}
}
