<?php
if (!defined('ABSPATH')) exit;
?>
<div class="dc-modal-overlay" id="dc-add-to-queue-modal">
    <div class="dc-modal">
        <div class="dc-modal-header">
            <div>
                <h2><?php _e('Add Patient to Queue', 'doctor-chamber'); ?></h2>
                <div class="dc-modal-sub"><?php _e('Manually add a patient to the selected session.', 'doctor-chamber'); ?></div>
            </div>
            <button class="dc-close-modal">&times;</button>
        </div>
        <div class="dc-modal-body">
            <div class="dc-tabs" style="display: flex; gap: 10px; margin-bottom: 20px; background: #f8fafc; padding: 5px; border-radius: 12px; border: 1px solid #e2e8f0;">
                <button type="button" class="dc-tab-btn active" data-tab="new" style="flex: 1; padding: 10px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;"><?php _e('New Patient', 'doctor-chamber'); ?></button>
                <button type="button" class="dc-tab-btn" data-tab="existing" style="flex: 1; padding: 10px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;"><?php _e('Existing Patient', 'doctor-chamber'); ?></button>
            </div>

            <form id="dc-add-to-queue-form">
                <input type="hidden" name="session_id" id="dc-queue-session-id">
                <input type="hidden" name="is_new" id="dc-queue-is-new" value="1">
                <input type="hidden" name="patient_id" id="dc-queue-patient-id">

                <!-- New Patient Fields -->
                <div id="dc-queue-new-fields">
                    <div class="dc-form-group">
                        <label><?php _e('Patient Name', 'doctor-chamber'); ?></label>
                        <input type="text" name="patient_name" placeholder="Full Name">
                    </div>
                    <div class="dc-form-group">
                        <label><?php _e('Phone Number', 'doctor-chamber'); ?></label>
                        <input type="text" name="patient_phone" placeholder="01XXXXXXXXX">
                    </div>
                </div>

                <!-- Existing Patient Fields -->
                <div id="dc-queue-existing-fields" style="display:none;">
                    <div class="dc-form-group">
                        <label><?php _e('Search Patient', 'doctor-chamber'); ?></label>
                        <div style="position: relative;">
                            <input type="text" id="dc-queue-patient-search" placeholder="Type name or phone..." autocomplete="off">
                            <div id="dc-queue-search-results" class="dc-search-results"></div>
                        </div>
                        <div id="dc-queue-selected-name" style="margin-top: 10px; padding: 10px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; display: none;">
                            Selected: <strong></strong>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="dc-modal-footer">
            <button class="dc-btn dc-btn-outline dc-close-modal" style="flex: 1; justify-content: center;"><?php _e('Cancel', 'doctor-chamber'); ?></button>
            <button type="submit" form="dc-add-to-queue-form" class="dc-btn dc-btn-primary" style="flex: 1; justify-content: center;">
                <?php _e('Add to Queue', 'doctor-chamber'); ?>
            </button>
        </div>
    </div>
</div>

<style>
.dc-tab-btn { background: none; color: #64748b; }
.dc-tab-btn.active { background: #fff; color: #10b981; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
.dc-search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-top: none;
    border-radius: 0 0 12px 12px;
    z-index: 100;
    display: none;
    max-height: 200px;
    overflow-y: auto;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}
.dc-search-item {
    padding: 10px 15px;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
}
.dc-search-item:hover { background: #f8fafc; }
</style>
