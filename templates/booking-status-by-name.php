<div class="dc-queue-tracker-wrap">
    <div class="dc-tracker-card" id="dc-tracker-card-main">
        <div class="dc-tracker-header" style="text-align: center; margin-bottom: 30px;">
            <h2 style="font-size: 22px; margin: 0; color: #1f2937;"><?php _e('Track by Phone Number', 'doctor-chamber'); ?></h2>
            <p style="color: #64748b; font-size: 14px; margin-top: 5px;"><?php _e('Search for your booking using your mobile number', 'doctor-chamber'); ?></p>
        </div>

        <div class="dc-tracker-body">
            <div class="dc-form-group">
                <label><?php _e('Mobile Number', 'doctor-chamber'); ?> <span style="color:red">*</span></label>
                <div class="dc-input-with-icon">
                    <span class="dashicons dashicons-phone"></span>
                    <input type="text" id="dc-search-patient-phone" placeholder="<?php _e('01XXXXXXXXX', 'doctor-chamber'); ?>">
                </div>
                <p class="dc-input-help"><?php _e('Enter the phone number used during booking', 'doctor-chamber'); ?></p>
            </div>

            <button class="dc-btn-check dc-btn-purple" id="dc-find-booking-btn">
                <span class="dashicons dashicons-search"></span> <?php _e('Find My Booking', 'doctor-chamber'); ?>
            </button>
        </div>
    </div>

    <!-- Results Area (Hidden by default) -->
    <div class="dc-tracker-card" id="dc-status-result" style="display: none; margin-top: 20px;">
        <div class="dc-result-header" style="text-align: center; margin-bottom: 25px;">
            <div class="dc-success-icon" style="width: 60px; height: 60px; background: #ecfdf5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <span class="dashicons dashicons-yes-alt" style="color: #10b981; font-size: 32px;"></span>
            </div>
            <h2 style="font-size: 20px; color: #1f2937; margin: 0;"><?php _e('Booking Found!', 'doctor-chamber'); ?></h2>
            <p style="color: #64748b; font-size: 14px; margin: 5px 0 0;" id="dc-res-patient-name"></p>
        </div>

        <div class="dc-result-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px;">
            <div class="dc-res-card" style="background: #f8fafc; padding: 15px; border-radius: 16px; text-align: center;">
                <p style="font-size: 12px; color: #64748b; margin: 0 0 5px; font-weight: 600;"><?php _e('YOUR SERIAL', 'doctor-chamber'); ?></p>
                <div style="font-size: 32px; font-weight: 800; color: #8b5cf6;" id="dc-res-serial">#0</div>
            </div>
            <div class="dc-res-card" style="background: #f8fafc; padding: 15px; border-radius: 16px; text-align: center;">
                <p style="font-size: 12px; color: #64748b; margin: 0 0 5px; font-weight: 600;"><?php _e('CURRENT STATUS', 'doctor-chamber'); ?></p>
                <div style="font-size: 14px; font-weight: 700; padding: 5px 10px; border-radius: 8px; display: inline-block; margin-top: 5px;" id="dc-res-status-pill"></div>
            </div>
        </div>

        <div class="dc-res-info" style="border-top: 1px solid #f1f5f9; padding-top: 20px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: #64748b; font-size: 14px;"><?php _e('Chamber:', 'doctor-chamber'); ?></span>
                <span style="font-weight: 600; color: #1f2937;" id="dc-res-chamber"></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: #64748b; font-size: 14px;"><?php _e('Appointment Date:', 'doctor-chamber'); ?></span>
                <span style="font-weight: 600; color: #1f2937;" id="dc-res-date"></span>
            </div>
        </div>

        <button class="dc-btn-outline" style="width: 100%; margin-top: 20px; border-radius: 14px; padding: 12px;" onclick="location.reload();">
            <?php _e('Check Another', 'doctor-chamber'); ?>
        </button>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    $('#dc-find-booking-btn').on('click', function() {
        const phone = $('#dc-search-patient-phone').val();
        if (!phone) {
            alert('Please enter your phone number');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).html('<span class="dashicons dashicons-update spin"></span> Searching...');

        $.ajax({
            url: dc_ajax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'dc_get_booking_status',
                phone: phone,
                nonce: dc_ajax?.nonce
            },
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    $('#dc-tracker-card-main').hide();
                    $('#dc-res-patient-name').text(data.patient_name);
                    $('#dc-res-serial').text('#' + data.serial_number);
                    $('#dc-res-chamber').text(data.chamber_name);
                    $('#dc-res-date').text(data.session_date);
                    
                    const statusPill = $('#dc-res-status-pill');
                    statusPill.text(data.status.toUpperCase());
                    
                    // Style status pill
                    if (data.status === 'waiting') {
                        statusPill.css({'background': '#fef3c7', 'color': '#92400e'});
                    } else if (data.status === 'current') {
                        statusPill.css({'background': '#ecfdf5', 'color': '#065f46'});
                    } else {
                        statusPill.css({'background': '#f3f4f6', 'color': '#374151'});
                    }

                    $('#dc-status-result').fadeIn();
                } else {
                    alert(response.data || 'No booking found for this phone number');
                }
            },
            error: function() {
                alert('Something went wrong. Please try again.');
            },
            complete: function() {
                btn.prop('disabled', false).html('<span class="dashicons dashicons-search"></span> Find My Booking');
            }
        });
    });
});
</script>

<style>
.dc-queue-tracker-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 60px 20px;
    background: #f9fafb;
    min-height: 400px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}
.dc-tracker-card {
    background: #fff;
    width: 100%;
    max-width: 500px;
    border-radius: 24px;
    box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.05);
    padding: 40px;
    border: 1px solid #f1f5f9;
}
.dc-form-group {
    margin-bottom: 25px;
}
.dc-form-group label {
    display: block;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 12px;
    color: #374151;
}
.dc-input-with-icon {
    position: relative;
    margin-bottom: 10px;
}
.dc-input-with-icon .dashicons {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 20px;
}
.dc-input-with-icon input {
    width: 100%;
    padding: 16px 16px 16px 50px;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #f8fafc;
    font-size: 16px;
    color: #1f2937;
    box-sizing: border-box;
    transition: all 0.2s ease;
}
.dc-input-with-icon input:focus {
    outline: none;
    border-color: #8b5cf6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
}
.dc-input-help {
    font-size: 12px;
    color: #64748b;
    margin: 0;
}
.dc-btn-check {
    width: 100%;
    padding: 18px;
    border: none;
    border-radius: 16px;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
}
.dc-btn-purple {
    background: #a78bfa;
    color: #4c1d95;
}
.dc-btn-purple:hover {
    background: #8b5cf6;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(139, 92, 246, 0.3);
}
.dc-btn-purple:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}
.spin {
    animation: dc-spin 1s linear infinite;
}
@keyframes dc-spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.dc-btn-outline {
    background: transparent;
    border: 1px solid #e2e8f0;
    color: #4b5563;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.dc-btn-outline:hover {
    background: #f9fafb;
    border-color: #d1d5db;
}
</style>
