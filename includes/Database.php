<?php
namespace DoctorChamber;

class Database {
	public static function install() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		$tables = [
			"CREATE TABLE {$wpdb->prefix}dc_chambers (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				name varchar(255) NOT NULL,
				address text,
				phone varchar(50),
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;",

			"CREATE TABLE {$wpdb->prefix}dc_patients (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				full_name varchar(255) NOT NULL,
				phone varchar(50) NOT NULL,
				age int(3),
				gender varchar(20),
				blood_group varchar(10),
				address text,
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;",

			"CREATE TABLE {$wpdb->prefix}dc_sessions (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				chamber_id bigint(20) NOT NULL,
				session_date date NOT NULL,
				start_time time,
				end_time time,
				max_patients int(11) DEFAULT 0,
				status varchar(50) DEFAULT 'scheduled',
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;",

			"CREATE TABLE {$wpdb->prefix}dc_transactions (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				type enum('income', 'expense') NOT NULL,
				amount decimal(10,2) NOT NULL,
				category varchar(100),
				payment_method varchar(50),
				patient_id bigint(20),
				appointment_id bigint(20),
				transaction_date date NOT NULL,
				description text,
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;",

			"CREATE TABLE {$wpdb->prefix}dc_prescription_templates (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				name varchar(255) NOT NULL,
				content longtext,
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;",

			"CREATE TABLE {$wpdb->prefix}dc_appointments (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				session_id bigint(20) NOT NULL,
				patient_id bigint(20) NOT NULL,
				serial_number int(11) NOT NULL,
				status varchar(50) DEFAULT 'waiting',
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;",

			"CREATE TABLE {$wpdb->prefix}dc_staff (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				wp_user_id bigint(20),
				full_name varchar(255) NOT NULL,
				phone varchar(50),
				email varchar(255),
				role varchar(100),
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;",

			"CREATE TABLE {$wpdb->prefix}dc_chamber_staff (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				chamber_id bigint(20) NOT NULL,
				staff_id bigint(20) NOT NULL,
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;",

			"CREATE TABLE {$wpdb->prefix}dc_prescriptions (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				patient_id bigint(20) NOT NULL,
				doctor_id bigint(20) NOT NULL,
				chamber_id bigint(20),
				diagnosis text,
				medicines longtext,
				notes text,
				created_at datetime DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (id)
			) $charset_collate;"
		];

		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		foreach ( $tables as $sql ) {
			dbDelta( $sql );
		}
	}
}
