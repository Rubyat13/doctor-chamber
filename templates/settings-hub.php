<?php
/**
 * Settings Hub Template (Tabs: Shortcodes, Template, Feature Request, Support)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$settings = isset($prescription_settings) ? $prescription_settings : get_option('dc_prescription_settings', []);
?>
<div class="dc-admin-wrap">
    <header class="dc-header">
        <h1><?php _e( 'Settings & Tools', 'doctor-chamber' ); ?></h1>
        <p><?php _e( 'Configure your prescription templates, view shortcodes, and get support.', 'doctor-chamber' ); ?></p>
    </header>

    <div class="dc-card">
        <div class="dc-tabs-wrap">
            <div class="dc-tabs">
                <button class="active" data-tab="dc-tab-shortcodes">
                    <span class="dashicons dashicons-editor-code"></span> <?php _e( 'Shortcodes', 'doctor-chamber' ); ?>
                </button>
                <button data-tab="dc-tab-template">
                    <span class="dashicons dashicons-welcome-write-blog"></span> <?php _e( 'Prescription Template', 'doctor-chamber' ); ?>
                </button>
                <button data-tab="dc-tab-feature">
                    <span class="dashicons dashicons-lightbulb"></span> <?php _e( 'Feature Request', 'doctor-chamber' ); ?>
                </button>
                <button data-tab="dc-tab-help">
                    <span class="dashicons dashicons-sos"></span> <?php _e( 'Help & Support', 'doctor-chamber' ); ?>
                </button>
            </div>

            <!-- Tab 1: Shortcodes -->
            <div class="dc-tab-content active" id="dc-tab-shortcodes">
                <div style="padding: 30px;">
                    <h2 style="margin-top: 0;"><?php _e( 'Frontend Shortcodes', 'doctor-chamber' ); ?></h2>
                    <p style="color: #64748b; margin-bottom: 30px;"><?php _e( 'Easily integrate these features into any page using the shortcodes below.', 'doctor-chamber' ); ?></p>

                    <div class="dc-shortcode-list">
                        <div class="dc-shortcode-item">
                            <div class="dc-shortcode-header">
                                <code class="dc-code">[doctor_booking]</code>
                                <button class="dc-copy-code" data-code="[doctor_booking]"><span class="dashicons dashicons-admin-page"></span> Copy</button>
                            </div>
                            <div class="dc-shortcode-desc">
                                <strong><?php _e( 'Online Booking Form', 'doctor-chamber' ); ?></strong>
                                <p><?php _e( 'A complete booking interface for patients to select chambers and sessions.', 'doctor-chamber' ); ?></p>
                            </div>
                        </div>

                        <div class="dc-shortcode-item">
                            <div class="dc-shortcode-header">
                                <code class="dc-code">[doctor_booking_status]</code>
                                <button class="dc-copy-code" data-code="[doctor_booking_status]"><span class="dashicons dashicons-admin-page"></span> Copy</button>
                            </div>
                            <div class="dc-shortcode-desc">
                                <strong><?php _e( 'Tracking Status', 'doctor-chamber' ); ?></strong>
                                <p><?php _e( 'Allows patients to check their serial and queue status via phone number.', 'doctor-chamber' ); ?></p>
                            </div>
                        </div>

                        <div class="dc-shortcode-item">
                            <div class="dc-shortcode-header">
                                <code class="dc-code">[visitor_queue]</code>
                                <button class="dc-copy-code" data-code="[visitor_queue]"><span class="dashicons dashicons-admin-page"></span> Copy</button>
                            </div>
                            <div class="dc-shortcode-desc">
                                <strong><?php _e( 'Public Queue Board', 'doctor-chamber' ); ?></strong>
                                <p><?php _e( 'Displays the live "Now Seeing" status for your waiting room display.', 'doctor-chamber' ); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Prescription Template -->
            <div class="dc-tab-content" id="dc-tab-template" style="display: none;">
                <div style="padding: 30px;">
                    <h2 style="margin-top: 0;"><?php _e( 'Prescription Design', 'doctor-chamber' ); ?></h2>
                    <p style="color: #64748b; margin-bottom: 25px;"><?php _e( 'Configure the information that appears on your printed prescriptions.', 'doctor-chamber' ); ?></p>

                    <form method="post" action="">
                        <?php wp_nonce_field('dc_save_template', 'dc_template_nonce'); ?>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                            <!-- Column 1: Doctor Info -->
                            <div>
                                <h3 class="dc-section-title"><span class="dashicons dashicons-id"></span> <?php _e('Doctor Header (Left)', 'doctor-chamber'); ?></h3>
                                <div class="dc-form-group">
                                    <label><?php _e('Doctor Full Name', 'doctor-chamber'); ?></label>
                                    <input type="text" name="doctor_name" value="<?php echo esc_attr($settings['doctor_name']); ?>">
                                </div>
                                <div class="dc-form-group">
                                    <label><?php _e('Degrees & Qualifications', 'doctor-chamber'); ?></label>
                                    <textarea name="credentials" rows="4"><?php echo esc_textarea($settings['credentials']); ?></textarea>
                                </div>
                            </div>

                            <!-- Column 2: Specialization -->
                            <div>
                                <h3 class="dc-section-title"><span class="dashicons dashicons-awards"></span> <?php _e('Specialization (Right)', 'doctor-chamber'); ?></h3>
                                <div class="dc-form-group">
                                    <label><?php _e('Specialization Summary', 'doctor-chamber'); ?></label>
                                    <textarea name="specialization" rows="2"><?php echo esc_textarea($settings['specialization']); ?></textarea>
                                </div>
                                <div class="dc-form-group">
                                    <label><?php _e('General Timing Info', 'doctor-chamber'); ?></label>
                                    <input type="text" name="timing_info" value="<?php echo esc_attr($settings['timing_info']); ?>">
                                </div>
                            </div>
                            
                            <!-- Full Width: Footer -->
                            <div style="grid-column: span 2; margin-top: 10px;">
                                <h3 class="dc-section-title"><span class="dashicons dashicons-admin-home"></span> <?php _e('Chamber & Contact (Footer)', 'doctor-chamber'); ?></h3>
                                <div class="dc-form-row">
                                    <div class="dc-form-group" style="flex: 2;">
                                        <label><?php _e('Chamber Name', 'doctor-chamber'); ?></label>
                                        <input type="text" name="chamber_name" value="<?php echo esc_attr($settings['chamber_name']); ?>">
                                    </div>
                                    <div class="dc-form-group" style="flex: 1;">
                                        <label><?php _e('Watermark Text', 'doctor-chamber'); ?></label>
                                        <input type="text" name="watermark_text" value="<?php echo esc_attr($settings['watermark_text']); ?>">
                                    </div>
                                </div>
                                <div class="dc-form-group">
                                    <label><?php _e('Address / Extra Info', 'doctor-chamber'); ?></label>
                                    <textarea name="chamber_info" rows="2"><?php echo esc_textarea($settings['chamber_info']); ?></textarea>
                                </div>
                                <div class="dc-form-group">
                                    <label><?php _e('Contact Phone Numbers', 'doctor-chamber'); ?></label>
                                    <input type="text" name="contact_numbers" value="<?php echo esc_attr($settings['contact_numbers']); ?>">
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 20px; text-align: right;">
                            <button type="submit" name="dc_save_template_settings" class="dc-btn dc-btn-primary" style="padding: 12px 30px; font-size: 15px;">
                                <span class="dashicons dashicons-saved"></span> <?php _e('Save Changes', 'doctor-chamber'); ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tab 3: Feature Request -->
            <div class="dc-tab-content" id="dc-tab-feature" style="display: none;">
                <div style="padding: 40px; text-align: center;">
                    <div class="dc-tab-icon-wrap" style="background: #f0fdf4; color: #10b981;">
                        <span class="dashicons dashicons-lightbulb" style="font-size: 35px; width: 35px; height: 35px;"></span>
                    </div>
                    <h2><?php _e( 'Suggest a New Feature', 'doctor-chamber' ); ?></h2>
                    <p style="color: #64748b; margin-bottom: 30px;"><?php _e( 'We are constantly improving! Tell us what you would like to see next.', 'doctor-chamber' ); ?></p>
                    
                    <div style="max-width: 500px; margin: 0 auto; text-align: left;">
                        <div class="dc-form-group">
                            <label><?php _e( 'Feature Name', 'doctor-chamber' ); ?></label>
                            <input type="text" placeholder="e.g. Multi-doctor support">
                        </div>
                        <div class="dc-form-group">
                            <label><?php _e( 'Detailed Description', 'doctor-chamber' ); ?></label>
                            <textarea rows="4" placeholder="How would this help you?"></textarea>
                        </div>
                        <button class="dc-btn dc-btn-primary" style="width: 100%; justify-content: center; padding: 15px; font-size: 15px;"><?php _e( 'Send Request', 'doctor-chamber' ); ?></button>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Help & Support -->
            <div class="dc-tab-content" id="dc-tab-help" style="display: none;">
                <div style="padding: 40px; text-align: center;">
                    <div class="dc-tab-icon-wrap" style="background: #eff6ff; color: #3b82f6;">
                        <span class="dashicons dashicons-sos" style="font-size: 35px; width: 35px; height: 35px;"></span>
                    </div>
                    <h2><?php _e( 'Support Hub', 'doctor-chamber' ); ?></h2>
                    <p style="color: #64748b; margin-bottom: 20px;"><?php _e( 'Get professional help with your Doctor Chamber installation.', 'doctor-chamber' ); ?></p>
                    
                    <div style="display: flex; gap: 20px; justify-content: center; margin-top: 30px;">
                        <a href="https://example.com/docs" target="_blank" class="dc-support-card">
                            <span class="dashicons dashicons-book"></span>
                            <h3><?php _e( 'Official Docs', 'doctor-chamber' ); ?></h3>
                            <p><?php _e( 'Step-by-step installation and usage guides.', 'doctor-chamber' ); ?></p>
                        </a>
                        <a href="mailto:support@example.com" class="dc-support-card">
                            <span class="dashicons dashicons-email"></span>
                            <h3><?php _e( 'Premium Support', 'doctor-chamber' ); ?></h3>
                            <p><?php _e( 'Direct email support for license holders.', 'doctor-chamber' ); ?></p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dc-tabs {
    display: flex;
    background: #f8fafc;
    padding: 10px 10px 0;
    border-bottom: 1px solid #e2e8f0;
}
.dc-tabs button {
    background: none;
    border: none;
    padding: 14px 25px;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.2s;
}
.dc-tabs button:hover { color: #1e293b; background: #f1f5f9; }
.dc-tabs button.active { color: #10b981; border-bottom-color: #10b981; }

.dc-section-title {
    margin: 0 0 15px 0;
    font-size: 15px;
    font-weight: 700;
    color: #1e3a8a;
    border-bottom: 2px solid #f1f5f9;
    padding-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.dc-form-row { display: flex; gap: 20px; }
.dc-form-group { margin-bottom: 15px; }
.dc-form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #475569; }
.dc-form-group input, .dc-form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);
}

.dc-shortcode-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; margin-bottom: 15px; }
.dc-shortcode-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
.dc-code { background: #1e293b; color: #38bdf8; padding: 6px 15px; border-radius: 8px; font-family: monospace; }
.dc-copy-code { background: #fff; border: 1px solid #e2e8f0; padding: 6px 12px; border-radius: 8px; font-size: 12px; cursor: pointer; }

.dc-tab-icon-wrap { width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
.dc-support-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; flex: 1; text-decoration: none; color: #1e293b; transition: all 0.2s; }
.dc-support-card:hover { transform: translateY(-3px); border-color: #3b82f6; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
.dc-support-card h3 { margin: 15px 0 8px; }
</style>

<script>
jQuery(document).ready(function($) {
    $('.dc-tabs button').on('click', function() {
        const tabId = $(this).data('tab');
        $('.dc-tabs button').removeClass('active');
        $(this).addClass('active');
        $('.dc-tab-content').hide();
        $('#' + tabId).fadeIn();
    });

    $('.dc-copy-code').on('click', function() {
        const code = $(this).data('code');
        const $btn = $(this);
        navigator.clipboard.writeText(code).then(() => {
            const original = $btn.html();
            $btn.html('<span class="dashicons dashicons-yes"></span> Copied!');
            setTimeout(() => $btn.html(original), 2000);
        });
    });
});
</script>
