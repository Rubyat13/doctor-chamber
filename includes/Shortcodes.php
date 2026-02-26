<?php
namespace DoctorChamber;

class Shortcodes {
	public function __construct() {
		add_shortcode( 'doctor_booking', [ $this, 'render_booking_form' ] );
		add_shortcode( 'doctor_booking_status', [ $this, 'render_status_by_name' ] );
		add_shortcode( 'visitor_queue', [ $this, 'render_visitor_queue' ] );

		// AJAX handlers
		add_action( 'wp_ajax_dc_get_booking_status', [ $this, 'ajax_get_booking_status' ] );
		add_action( 'wp_ajax_nopriv_dc_get_booking_status', [ $this, 'ajax_get_booking_status' ] );
		
		add_action( 'wp_ajax_dc_book_appointment', [ $this, 'ajax_book_appointment' ] );
		add_action( 'wp_ajax_nopriv_dc_book_appointment', [ $this, 'ajax_book_appointment' ] );
		add_action( 'wp_ajax_dc_get_sessions_by_chamber', [ $this, 'ajax_get_sessions_by_chamber' ] );
		add_action( 'wp_ajax_nopriv_dc_get_sessions_by_chamber', [ $this, 'ajax_get_sessions_by_chamber' ] );

		// Monitor Mode Takeover
		add_action( 'template_redirect', [ $this, 'handle_visitor_takeover' ] );
	}

	public function handle_visitor_takeover() {
		if ( isset( $_GET['dc_visitor_queue'] ) && $_GET['dc_visitor_queue'] == '1' ) {
			echo '<!DOCTYPE html><html><head><title>Live Queue - Doctor Chamber</title>';
			wp_head();
			echo '</head><body style="margin:0; padding:0; background:#0f172a;">';
			echo $this->render_visitor_queue( [] );
			wp_footer();
			echo '</body></html>';
			exit;
		}
	}

	public function ajax_get_sessions_by_chamber() {
		global $wpdb;
		$chamber_id = intval( $_POST['chamber_id'] );
		
		if ( ! $chamber_id ) {
			wp_send_json_error( __( 'Please select a valid chamber.', 'doctor-chamber' ) );
		}

		$today = current_time('Y-m-d');
		$results = $wpdb->get_results( $wpdb->prepare(
			"SELECT id, session_date, start_time 
			FROM {$wpdb->prefix}dc_sessions 
			WHERE chamber_id = %d AND session_date >= %s 
			ORDER BY session_date ASC, start_time ASC",
			$chamber_id,
			$today
		) );

		if ( $results ) {
			$sessions = [];
			foreach ( $results as $row ) {
				$sessions[] = [
					'id'             => $row->id,
					'day_label'      => date_i18n( 'D', strtotime( $row->session_date ) ),
					'date_label'     => date_i18n( 'M j', strtotime( $row->session_date ) ),
					'time_label'     => date( 'h:i A', strtotime( $row->start_time ) ),
					'full_date_label' => date_i18n( 'l, F j, Y', strtotime( $row->session_date ) )
				];
			}
			wp_send_json_success( $sessions );
		} else {
			wp_send_json_error( __( 'No upcomming sessions found for this chamber.', 'doctor-chamber' ) );
		}
	}

	public function ajax_book_appointment() {
		global $wpdb;
		
		$session_id      = intval( $_POST['session_id'] );
		$name            = sanitize_text_field( $_POST['patient_name'] );
		$phone           = sanitize_text_field( $_POST['patient_phone'] );
		$age             = intval( $_POST['patient_age'] );
		$gender          = sanitize_text_field( $_POST['patient_gender'] );
		$problem         = sanitize_textarea_field( $_POST['patient_problem'] );

		if ( ! $session_id || ! $name || ! $phone ) {
			wp_send_json_error( __( 'Required fields are missing.', 'doctor-chamber' ) );
		}

		// 1. Check if patient exists, or create new
		$patient = $wpdb->get_row( $wpdb->prepare( "SELECT id FROM {$wpdb->prefix}dc_patients WHERE phone = %s", $phone ) );
		if ( $patient ) {
			$patient_id = $patient->id;
		} else {
			$wpdb->insert( "{$wpdb->prefix}dc_patients", [
				'full_name' => $name,
				'phone'     => $phone,
				'age'       => $age,
				'gender'    => $gender,
				'created_at' => current_time( 'mysql' )
			] );
			$patient_id = $wpdb->insert_id;
		}

		// 2. Assign Serial Number
		$last_serial = $wpdb->get_var( $wpdb->prepare( 
			"SELECT MAX(serial_number) FROM {$wpdb->prefix}dc_appointments WHERE session_id = %d", 
			$session_id 
		) );
		$next_serial = intval($last_serial) + 1;

		// 3. Create Appointment
		$result = $wpdb->insert( "{$wpdb->prefix}dc_appointments", [
			'session_id'    => $session_id,
			'patient_id'    => $patient_id,
			'serial_number' => $next_serial,
			'status'        => 'waiting',
			'created_at'    => current_time( 'mysql' )
		] );

		if ( $result ) {
			wp_send_json_success( [ 
				'message' => __( 'Appointment booked successfully!', 'doctor-chamber' ),
				'serial'  => $next_serial 
			] );
		} else {
			wp_send_json_error( __( 'Failed to book appointment.', 'doctor-chamber' ) );
		}
	}

	public function ajax_get_booking_status() {
		global $wpdb;

		$phone = isset( $_POST['phone'] ) ? sanitize_text_field( $_POST['phone'] ) : '';

		if ( empty( $phone ) ) {
			wp_send_json_error( __( 'Phone number is required.', 'doctor-chamber' ) );
		}

		// Query to find the latest active appointment for this phone number
		$query = $wpdb->prepare(
			"SELECT 
				p.full_name as patient_name,
				a.serial_number,
				a.status,
				s.session_date,
				c.name as chamber_name
			FROM {$wpdb->prefix}dc_appointments a
			JOIN {$wpdb->prefix}dc_patients p ON a.patient_id = p.id
			JOIN {$wpdb->prefix}dc_sessions s ON a.session_id = s.id
			JOIN {$wpdb->prefix}dc_chambers c ON s.chamber_id = c.id
			WHERE p.phone = %s
			ORDER BY s.session_date DESC, a.created_at DESC
			LIMIT 1",
			$phone
		);

		$booking = $wpdb->get_row( $query );

		if ( $booking ) {
			wp_send_json_success( [
				'patient_name'  => $booking->patient_name,
				'serial_number' => $booking->serial_number,
				'status'        => $booking->status,
				'session_date'  => date_i18n( get_option( 'date_format' ), strtotime( $booking->session_date ) ),
				'chamber_name'  => $booking->chamber_name,
			] );
		} else {
			wp_send_json_error( __( 'No active booking found for this phone number.', 'doctor-chamber' ) );
		}
	}

	public function render_status_by_name( $atts ) {
		ob_start();
		include DC_PLUGIN_DIR . 'templates/booking-status-by-name.php';
		return ob_get_clean();
	}

	public function render_booking_form( $atts ) {
		global $wpdb;
		
		// Fetch active sessions for the next 30 days
		// This logic is now handled by AJAX based on chamber selection
		// $today = current_time('Y-m-d');
		// $sessions = $wpdb->get_results( $wpdb->prepare(
		// 	"SELECT s.id, s.session_date, s.start_time, c.name as chamber_name 
		// 	FROM {$wpdb->prefix}dc_sessions s
		// 	JOIN {$wpdb->prefix}dc_chambers c ON s.chamber_id = c.id
		// 	WHERE s.session_date >= %s 
		// 	ORDER BY s.session_date ASC, s.start_time ASC",
		// 	$today
		// ) );

		ob_start();
		?>
		<div class="dc-booking-form-wrap">
			<div id="dc-booking-message" style="display:none; margin-bottom: 20px; padding: 15px; border-radius: 12px;"></div>
			
			<form id="dc-front-booking-form">
				<div class="dc-form-row">
					<div class="dc-form-group">
						<label><?php _e( 'Full Name', 'doctor-chamber' ); ?> *</label>
						<input type="text" name="patient_name" placeholder="Enter your full name" required>
					</div>
					<div class="dc-form-group">
						<label><?php _e( 'Phone Number', 'doctor-chamber' ); ?> *</label>
						<input type="text" name="patient_phone" placeholder="01XXXXXXXXX" required>
					</div>
				</div>

				<div class="dc-form-row">
					<div class="dc-form-group">
						<label><?php _e( 'Age', 'doctor-chamber' ); ?></label>
						<input type="number" name="patient_age" placeholder="Age">
					</div>
					<div class="dc-form-group">
						<label><?php _e( 'Gender', 'doctor-chamber' ); ?></label>
						<select name="patient_gender">
							<option value="male"><?php _e( 'Male', 'doctor-chamber' ); ?></option>
							<option value="female"><?php _e( 'Female', 'doctor-chamber' ); ?></option>
						</select>
					</div>
				</div>

				<div class="dc-form-group">
					<label><?php _e( "Select Chamber", "doctor-chamber" ); ?> *</label>
					<div style="display: flex; gap: 10px;">
						<select name="chamber_id" required style="flex: 1;">
							<option value=""><?php _e( "Choose a chamber...", "doctor-chamber" ); ?></option>
							<?php
							$chambers = $wpdb->get_results("SELECT id, name FROM {$wpdb->prefix}dc_chambers ORDER BY name ASC");
							if ($chambers) {
								foreach ($chambers as $chamber) {
									echo sprintf('<option value="%d">%s</option>', $chamber->id, esc_html($chamber->name));
								}
							}
							?>
						</select>
						<button type="button" id="dc-fetch-dates-btn" class="dc-btn dc-btn-secondary" style="padding: 0 15px; font-size: 13px; white-space: nowrap;"><?php _e('Availability', 'doctor-chamber'); ?></button>
					</div>
				</div>
				<div class="dc-form-group">
					<label><?php _e( "Availability", "doctor-chamber" ); ?> *</label>
					<input type="hidden" name="session_id" id="dc-hidden-session-id">
					<div id="dc-selected-slot-status" style="margin-bottom: 12px; font-size: 13px; font-weight: 600; color: #10b981; display: none;">
						<?php _e('Selected appointment slot:', 'doctor-chamber'); ?> <span id="dc-selected-slot-label"></span>
					</div>
					<div id="dc-availability-grid" class="dc-slots-grid">
						<div class="dc-grid-empty"><?php _e('Choose a chamber and click "Availability" to see time slots.', 'doctor-chamber'); ?></div>
					</div>
				</div>

				<div class="dc-form-group">
					<label><?php _e( 'Problem / Details', 'doctor-chamber' ); ?></label>
					<textarea name="patient_problem" rows="3" placeholder="Describe your problem or symptoms..."></textarea>
				</div>

				<div class="dc-form-group" style="margin-top: 10px;">
					<button type="submit" class="dc-btn-submit">
						<span><?php _e( 'Confirm Booking', 'doctor-chamber' ); ?></span>
					</button>
				</div>
			</form>
		</div>
		
		<script>
		jQuery(document).ready(function($) {
			let availableSessions = []; 

			const $chamberSelect = $('#dc-front-booking-form select[name="chamber_id"]');
			const $hiddenSessionId = $('#dc-hidden-session-id');
			const $fetchDatesBtn = $('#dc-fetch-dates-btn');
			const $grid = $('#dc-availability-grid');
			const $selectedSlotStatus = $('#dc-selected-slot-status');
			const $selectedSlotLabel = $('#dc-selected-slot-label');

			// Reset UI when chamber changes
			$chamberSelect.on('change', function() {
				$grid.html('<div class="dc-grid-empty"><?php _e('Choose a chamber and click "Availability" to see time slots.', 'doctor-chamber'); ?></div>');
				$hiddenSessionId.val('');
				$selectedSlotStatus.hide();
				availableSessions = [];
				$fetchDatesBtn.prop('disabled', false).text('<?php _e("Availability", "doctor-chamber"); ?>');
			});

			// Fetch and show slots in a grid
			$fetchDatesBtn.on('click', function() {
				const chamberId = $chamberSelect.val();
				
				if (!chamberId) {
					alert('<?php _e("Please choose a chamber first.", "doctor-chamber"); ?>');
					return;
				}

				const $btn = $(this);
				$btn.prop('disabled', true).text('<?php _e("Checking...", "doctor-chamber"); ?>');
				$grid.html('<div class="dc-grid-loader"><?php _e("Finding available slots...", "doctor-chamber"); ?></div>');
				$selectedSlotStatus.hide();
				availableSessions = [];

				console.log('Fetching sessions for chamber:', chamberId);

				jQuery.ajax({
					url: '<?php echo admin_url("admin-ajax.php"); ?>',
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'dc_get_sessions_by_chamber',
						chamber_id: chamberId
					},
					success: function(response) {
						console.log('AJAX Response:', response);
						$btn.prop('disabled', false).text('<?php _e("Availability", "doctor-chamber"); ?>');
						
						if (response.success) {
							availableSessions = response.data;
							if (!availableSessions || availableSessions.length === 0) {
								$grid.html('<div class="dc-grid-empty"><?php _e("No upcoming sessions found.", "doctor-chamber"); ?></div>');
								return;
							}

							$grid.empty();
							availableSessions.forEach(session => {
								const $slot = jQuery(`
									<div class="dc-slot-card" data-id="${session.id}">
										<div class="dc-slot-day">${session.day_label}</div>
										<div class="dc-slot-date">${session.date_label}</div>
										<div class="dc-slot-time">${session.time_label}</div>
									</div>
								`);
								$grid.append($slot);
							});
						} else {
							console.error('AJAX Error:', response.data);
							$grid.html(`<div class="dc-grid-error">${response.data}</div>`);
							// alert('Error: ' + response.data);
						}
					},
					error: function(xhr, status, error) {
						console.error('AJAX Failure:', status, error, xhr.responseText);
						$btn.prop('disabled', false).text('<?php _e("Availability", "doctor-chamber"); ?>');
						$grid.html('<div class="dc-grid-error"><?php _e("Failed to load availability. Please try again.", "doctor-chamber"); ?></div>');
						alert('AJAX Failure: ' + status + ' - ' + error + '\nCheck console for details.');
					}
				});
			});

			// Slot selection logic
			$grid.on('click', '.dc-slot-card', function() {
				jQuery('.dc-slot-card').removeClass('is-selected');
				jQuery(this).addClass('is-selected');

				const sessionId = jQuery(this).data('id');
				const session = availableSessions.find(s => s.id == sessionId);
				
				if (session) {
					$hiddenSessionId.val(sessionId);
					$selectedSlotLabel.text(`${session.full_date_label} @ ${session.time_label}`);
					$selectedSlotStatus.fadeIn();
				}
			});

			$('#dc-front-booking-form').on('submit', function(e) {
				e.preventDefault();
				const $btn = $(this).find('.dc-btn-submit');
				const $msg = $('#dc-booking-message');
				const formData = $(this).serialize();

				// Basic validation for session_id
				if (!$hiddenSessionId.val()) {
					$msg.css({'background': '#fee2e2', 'color': '#991b1b', 'border': '1px solid #fecaca'})
						.text('<?php _e( "Please select a date and time for your appointment.", "doctor-chamber" ); ?>')
						.fadeIn();
					return;
				}

				$btn.prop('disabled', true).css('opacity', '0.7').find('span').text('Booking...');
				$msg.hide();

				$.post('<?php echo admin_url('admin-ajax.php'); ?>', formData + '&action=dc_book_appointment', function(response) {
					if (response.success) {
						$msg.css({'background': '#dcfce7', 'color': '#166534', 'border': '1px solid #bbf7d0'})
							.html('<strong>' + response.data.message + '</strong><br>Your Serial Number is: <span style="font-size: 20px; font-weight: 800;">' + response.data.serial + '</span>')
							.fadeIn();
						$('#dc-front-booking-form')[0].reset();
						
						// Reset grid and selected slot
						$grid.html('<div class="dc-grid-empty"><?php _e('Choose a chamber and click "Availability" to see time slots.', 'doctor-chamber'); ?></div>');
						$hiddenSessionId.val('');
						$selectedSlotStatus.hide();
						availableSessions = [];
						$chamberSelect.val(''); // Reset chamber selection
						$fetchDatesBtn.prop('disabled', false).text('<?php _e("Availability", "doctor-chamber"); ?>'); // Ensure button is enabled
					} else {
						$msg.css({'background': '#fee2e2', 'color': '#991b1b', 'border': '1px solid #fecaca'})
							.text(response.data)
							.fadeIn();
					}
					$btn.prop('disabled', false).css('opacity', '1').find('span').text('Confirm Booking');
				});
			});
		});
		</script>
		<style>
			@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

			.dc-booking-form-wrap {
				max-width: 600px;
				margin: 40px auto;
				padding: 45px;
				background: #ffffff;
				border-radius: 28px;
				box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
				border: 1px solid #f1f5f9;
				font-family: 'Inter', -apple-system, sans-serif;
			}
			.dc-booking-form-wrap .dc-form-group { margin-bottom: 24px; }
			.dc-booking-form-wrap label { 
				display: block; 
				margin-bottom: 10px; 
				font-weight: 600; 
				color: #1f2937;
				font-size: 14px;
				letter-spacing: -0.01em;
			}
			.dc-booking-form-wrap input, 
			.dc-booking-form-wrap select,
			.dc-booking-form-wrap textarea { 
				width: 100%; 
				padding: 14px 18px; 
				border: 1px solid #e2e8f0; 
				border-radius: 14px; 
				background: #f8fafc;
				font-size: 15px;
				color: #334155;
				transition: all 0.2s ease;
				box-sizing: border-box;
				font-family: inherit;
			}
			.dc-booking-form-wrap textarea {
				resize: vertical;
				min-height: 100px;
			}
			.dc-booking-form-wrap input:focus,
			.dc-booking-form-wrap select:focus,
			.dc-booking-form-wrap textarea:focus {
				outline: none;
				border-color: #10b981;
				background: #ffffff;
				box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
			}
			.dc-booking-form-wrap .dc-btn-submit { 
				width: 100%; 
				padding: 18px; 
				background: #10b981; 
				color: white; 
				border: none; 
				border-radius: 16px; 
				cursor: pointer; 
				font-weight: 700; 
				font-size: 16px;
				transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
				box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
				display: flex;
				align-items: center;
				justify-content: center;
			}
			.dc-booking-form-wrap .dc-btn-submit:hover { 
				background: #059669; 
				transform: translateY(-2px);
				box-shadow: 0 8px 25px rgba(5, 150, 105, 0.3);
			}
			.dc-booking-form-wrap .dc-btn-submit:active {
				transform: translateY(0);
			}
			.dc-form-row { display: flex; gap: 20px; }
			.dc-form-row .dc-form-group { flex: 1; }
			
			/* Custom Input Styling */
			.dc-booking-form-wrap input::placeholder,
			.dc-booking-form-wrap textarea::placeholder {
				color: #94a3b8;
			}

			/* Flatpickr overrides */
			.flatpickr-calendar {
				border-radius: 14px;
				box-shadow: 0 10px 20px rgba(0,0,0,0.08);
				border: 1px solid #e2e8f0;
			}
			.flatpickr-day.selected, .flatpickr-day.selected:hover, .flatpickr-day.startRange, .flatpickr-day.startRange:hover, .flatpickr-day.endRange, .flatpickr-day.endRange:hover {
				background: #10b981;
				border-color: #10b981;
			}
			.flatpickr-day.today:not(.selected):not(.startRange):not(.endRange) {
				border-color: #10b981;
				color: #10b981;
			}
			.flatpickr-day.today:not(.selected):not(.startRange):not(.endRange):hover {
				background: #e0f2f7;
			}
			.flatpickr-day.inRange {
				background: #e0f2f7;
				border-color: #e0f2f7;
			}
			.flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover {
				color: #cbd5e1;
			}
			.flatpickr-current-month .flatpickr-monthDropdown-months .flatpickr-month, .flatpickr-current-month .flatpickr-numInputWrapper .numInput.cur-year {
				color: #1f2937;
			}
			.flatpickr-current-month .flatpickr-monthDropdown-months .flatpickr-month:hover, .flatpickr-current-month .flatpickr-numInputWrapper .numInput.cur-year:hover {
				background: #f1f5f9;
			}
			.flatpickr-current-month .flatpickr-monthDropdown-months .flatpickr-month.selected {
				background: #10b981;
				color: white;
			}
			.flatpickr-months .flatpickr-prev-month, .flatpickr-months .flatpickr-next-month {
				color: #1f2937;
			}
			.flatpickr-months .flatpickr-prev-month:hover, .flatpickr-months .flatpickr-next-month:hover {
				color: #10b981;
			}

			/* Small select for time slots */
			.dc-booking-form-wrap .dc-small-select {
				padding: 10px 14px;
				font-size: 14px;
				border-radius: 10px;
			}

			/* New button styles */
			.dc-btn {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				padding: 10px 15px;
				border-radius: 14px;
				font-weight: 600;
				font-size: 14px;
				cursor: pointer;
				transition: all 0.2s ease;
				border: 1px solid transparent;
				text-decoration: none;
			}

			.dc-btn-secondary {
				background-color: #e2e8f0;
				color: #334155;
				border-color: #e2e8f0;
			}

			.dc-btn-secondary:hover {
				background-color: #cbd5e1;
				border-color: #cbd5e1;
				color: #1f2937;
			}

			.dc-btn:disabled {
				opacity: 0.6;
				cursor: not-allowed;
			}
			
			/* Responsive adjustments */
			@media (max-width: 600px) {
				.dc-form-row { flex-direction: column; gap: 0; }
				.dc-booking-form-wrap { padding: 30px 20px; border-radius: 20px; }
			}

			/* New styles for availability grid */
			.dc-slots-grid {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
				gap: 10px;
				margin-top: 15px;
				max-height: 300px;
				overflow-y: auto;
				padding-right: 5px; /* For scrollbar */
			}

			.dc-slot-card {
				background-color: #f8fafc;
				border: 1px solid #e2e8f0;
				border-radius: 12px;
				padding: 12px 8px;
				text-align: center;
				cursor: pointer;
				transition: all 0.2s ease;
				font-size: 13px;
				line-height: 1.4;
				display: flex;
				flex-direction: column;
				justify-content: center;
				align-items: center;
			}

			.dc-slot-card:hover {
				border-color: #10b981;
				box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
			}

			.dc-slot-card.is-selected {
				background-color: #10b981;
				color: white;
				border-color: #10b981;
				box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
			}

			.dc-slot-card.is-selected .dc-slot-day,
			.dc-slot-card.is-selected .dc-slot-date,
			.dc-slot-card.is-selected .dc-slot-time {
				color: white;
			}

			.dc-slot-day {
				font-weight: 500;
				color: #64748b;
			}

			.dc-slot-date {
				font-weight: 600;
				font-size: 14px;
				color: #1f2937;
			}

			.dc-slot-time {
				font-weight: 700;
				font-size: 15px;
				color: #1f2937;
				margin-top: 4px;
			}

			.dc-grid-empty, .dc-grid-loader, .dc-grid-error {
				grid-column: 1 / -1; /* Span all columns */
				text-align: center;
				padding: 20px;
				color: #64748b;
				font-style: italic;
			}

			.dc-grid-loader {
				color: #10b981;
				font-weight: 600;
			}

			.dc-grid-error {
				color: #dc2626;
				font-weight: 600;
			}
		</style>
		<?php
		return ob_get_clean();
	}

	public function render_visitor_queue( $atts ) {
		$session_id = isset( $_GET['session_id'] ) ? intval( $_GET['session_id'] ) : 0;
		if ( ! $session_id ) {
			return '<div class="dc-visitor-error">' . __( 'No active session selected.', 'doctor-chamber' ) . '</div>';
		}

		ob_start();
		?>
		<div id="dc-visitor-queue-layout" class="dc-visitor-wrap" data-session-id="<?php echo $session_id; ?>">
			<div class="dc-visitor-header">
				<div class="dc-chamber-info">
					<h1 id="dc-visitor-chamber-name">Loading...</h1>
					<p id="dc-visitor-session-time"></p>
				</div>
                <div class="dc-live-indicator">
                    <span class="pulse"></span> LIVE
                </div>
			</div>

			<div class="dc-visitor-content">
				<div class="dc-current-patient-card">
					<div class="label" id="dc-current-label">NOW SEEING</div>
					<div class="serial" id="dc-current-serial">—</div>
					<div class="name" id="dc-current-name">Waiting for next...</div>
				</div>

				<div class="dc-next-patients-list">
					<div class="list-title">UPCOMING</div>
					<div id="dc-upcoming-list" class="upcoming-grid">
						<!-- Polled patients will appear here -->
					</div>
				</div>
			</div>

            <div class="dc-visitor-footer">
                Powered by Doctor Chamber
            </div>
		</div>

		<script>
		jQuery(document).ready(function($) {
			const sessionId = $('#dc-visitor-queue-layout').data('session-id');
			
			function updateQueue() {
				$.get('<?php echo admin_url("admin-ajax.php"); ?>', {
					action: 'dc_get_visitor_queue',
					session_id: sessionId
				}, function(response) {
					if (response.success) {
						const { patients, session } = response.data;
						
						$('#dc-visitor-chamber-name').text(session.chamber_name);
						$('#dc-visitor-session-time').text(session.session_date + ' | ' + session.start_time);

						const ongoing = patients.find(p => p.status === 'ongoing');
						const waiting = patients.filter(p => p.status === 'waiting');
						let displayPatient = null;

						if (ongoing) {
							displayPatient = ongoing;
							$('#dc-current-label').text('NOW SEEING');
							$('.dc-current-patient-card').addClass('has-ongoing').removeClass('is-next-only');
						} else if (waiting.length > 0) {
							displayPatient = waiting[0];
							$('#dc-current-label').text('NEXT IN LINE');
							$('.dc-current-patient-card').removeClass('has-ongoing').addClass('is-next-only');
						}

						if (displayPatient) {
							$('#dc-current-serial').text(displayPatient.serial_number);
							$('#dc-current-name').text(displayPatient.full_name);
						} else {
							$('#dc-current-label').text('NOW SEEING');
							$('#dc-current-serial').text('—');
							$('#dc-current-name').text('Waiting for next...');
							$('.dc-current-patient-card').removeClass('has-ongoing is-next-only');
						}

						let upcomingHtml = '';
						// Show next 8 waiting, skip the one shown in the main card
						const listPatients = waiting.filter(p => !displayPatient || p.serial_number !== displayPatient.serial_number);
						
						listPatients.slice(0, 8).forEach(p => {
							upcomingHtml += `
								<div class="upcoming-item">
									<div class="u-serial">${p.serial_number}</div>
									<div class="u-info">
                                        <div class="u-name">${p.full_name}</div>
                                        <div class="u-phone">${p.phone}</div>
                                    </div>
								</div>
							`;
						});

						if (waiting.length === 0) {
							upcomingHtml = '<div class="dc-empty-upcoming">No more patients in queue</div>';
						}

						$('#dc-upcoming-list').html(upcomingHtml);
					}
				});
			}

			updateQueue();
			setInterval(updateQueue, 5000); // Update every 5 seconds for live feel
		});
		</script>

		<style>
            #dc-visitor-queue-layout {
                font-family: 'Inter', sans-serif;
                background: #0f172a;
                color: #fff;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                margin: -20px; /* Bypass some theme paddings */
                overflow: hidden;
            }
            .dc-visitor-header {
                padding: 30px 50px;
                background: #1e293b;
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 4px solid #3b82f6;
            }
            #dc-visitor-chamber-name { margin: 0; font-size: 32px; font-weight: 800; color: #3b82f6; }
            #dc-visitor-session-time { margin: 5px 0 0; color: #94a3b8; font-size: 18px; }
            
            .dc-live-indicator {
                display: flex;
                align-items: center;
                gap: 10px;
                font-weight: 700;
                color: #ef4444;
            }
            .pulse {
                width: 12px;
                height: 12px;
                background: #ef4444;
                border-radius: 50%;
                animation: pulse-red 1.5s infinite;
            }
            @keyframes pulse-red {
                0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
                70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
                100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
            }

            .dc-visitor-content {
                flex: 1;
                display: grid;
                grid-template-columns: 1.2fr 1fr;
                gap: 40px;
                padding: 40px;
            }

            .dc-current-patient-card {
                background: #1e293b;
                border-radius: 30px;
                padding: 60px;
                text-align: center;
                display: flex;
                flex-direction: column;
                justify-content: center;
                border: 2px solid #334155;
            }
            .dc-current-patient-card.has-ongoing {
                border-color: #10b981;
                background: radial-gradient(circle at top right, #064e3b, #1e293b);
            }
            .dc-current-patient-card.is-next-only {
                border-color: #3b82f6;
                background: radial-gradient(circle at top right, #1e3a8a, #1e293b);
            }
            .dc-current-patient-card.is-next-only .serial {
                color: #3b82f6;
            }
            .dc-current-patient-card .label { font-size: 24px; font-weight: 700; color: #94a3b8; margin-bottom: 20px; letter-spacing: 2px; }
            .dc-current-patient-card .serial { font-size: 180px; font-weight: 900; line-height: 1; color: #10b981; margin: 10px 0; }
            .dc-current-patient-card .name { font-size: 48px; font-weight: 700; color: #fff; }

            .dc-next-patients-list {
                background: #1e293b;
                border-radius: 30px;
                padding: 40px;
                display: flex;
                flex-direction: column;
                border: 2px solid #334155;
            }
            .list-title { font-size: 20px; font-weight: 700; color: #3b82f6; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 1px solid #334155; }
            
            .upcoming-grid {
                display: flex;
                flex-direction: column;
                gap: 15px;
                overflow-y: auto;
            }
            .upcoming-item {
                display: flex;
                align-items: center;
                background: #334155;
                padding: 20px;
                border-radius: 15px;
                gap: 20px;
            }
            .u-serial {
                background: #3b82f6;
                color: #fff;
                width: 50px;
                height: 50px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                font-weight: 800;
            }
            .u-name { font-size: 20px; font-weight: 600; }
            .u-phone { color: #94a3b8; font-size: 14px; margin-top: 4px; }

            .dc-visitor-footer {
                padding: 20px;
                text-align: center;
                color: #475569;
                font-size: 14px;
            }

            @media (max-width: 1024px) {
                .dc-visitor-content { grid-template-columns: 1fr; }
                .dc-current-patient-card .serial { font-size: 120px; }
            }
		</style>
		<?php
		return ob_get_clean();
	}
}
