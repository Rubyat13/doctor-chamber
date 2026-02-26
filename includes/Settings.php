<?php
namespace DoctorChamber;

class Settings {
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_settings_menu' ], 60 );
	}

	public function add_settings_menu() {
		add_submenu_page(
			'doctor-chamber',
			__( 'Settings', 'doctor-chamber' ),
			__( 'Settings', 'doctor-chamber' ),
			'manage_options',
			'dc-settings',
			[ $this, 'render_settings_page' ]
		);
	}

	public function render_settings_page() {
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
			echo '<div class="updated"><p>' . __( 'Template settings saved successfully!', 'doctor-chamber' ) . '</p></div>';
		}

		$prescription_settings = get_option( 'dc_prescription_settings', [] );
		include DC_PLUGIN_DIR . 'templates/settings-hub.php';
	}
}
