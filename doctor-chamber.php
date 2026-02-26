<?php
/**
 * Plugin Name: Doctor Chamber
 * Description: All-in-one management system for doctor chambers, patients, appointments, and finances.
 * Version: 1.0.0
 * Author: Al Rubyat
 * Text Domain: doctor-chamber
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define constants
define( 'DC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'DC_VERSION', '1.0.0' );

// Basic Autoloader
spl_autoload_register( function ( $class ) {
	$prefix = 'DoctorChamber\\';
	$base_dir = DC_PLUGIN_DIR . 'includes/';

	$len = strlen( $prefix );
	if ( strncmp( $prefix, $class, $len ) !== 0 ) {
		return;
	}

	$relative_class = substr( $class, $len );
	$file = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

	if ( file_exists( $file ) ) {
		require $file;
	}
} );

// Initialize Plugin
function dc_init_plugin() {
	new \DoctorChamber\Main();
}

add_action( 'plugins_loaded', 'dc_init_plugin' );

// Activation Hook
register_activation_hook( __FILE__, [ '\DoctorChamber\Database', 'install' ] );
