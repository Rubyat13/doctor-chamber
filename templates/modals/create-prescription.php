<div class="dc-modal-overlay" id="dc-prescription-modal">
    <div class="dc-modal" style="max-width: 850px; width: 95%;">
        <div class="dc-modal-header" style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
            <div>
                <h2 style="color: #0f172a;"><?php _e('Create Prescription', 'doctor-chamber'); ?></h2>
                <div class="dc-modal-sub"><?php _e('Patient details, diagnosis and medications', 'doctor-chamber'); ?></div>
            </div>
            <button class="dc-close-modal" style="color: #64748b;">&times;</button>
        </div>
        <div class="dc-modal-body" style="padding: 30px;">
            <form id="dc-prescription-form">
                <!-- Patient & Chamber Selection -->
                <div class="dc-form-row">
                    <!-- Left: Patient Selection -->
                    <div class="dc-form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <label style="margin: 0; font-weight: 700; color: #334155;"><?php _e('Patient Details', 'doctor-chamber'); ?> <span style="color: #ef4444;">*</span></label>
                            <button type="button" id="dc-toggle-new-patient" class="dc-btn" style="padding: 4px 8px; font-size: 11px; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; border-radius: 6px;">
                                <span class="dashicons dashicons-plus" style="font-size: 14px; width: 14px; height: 14px;"></span> <?php _e('New?', 'doctor-chamber'); ?>
                            </button>
                        </div>
                        
                        <div id="dc-existing-patient-search" style="position: relative;">
                            <span class="dashicons dashicons-search" style="position: absolute; left: 12px; top: 12px; color: #94a3b8; font-size: 18px;"></span>
                            <input type="text" id="dc-patient-search" placeholder="<?php _e('Search by name or number...', 'doctor-chamber'); ?>" autocomplete="off" style="padding-left: 40px; height: 45px; border-radius: 10px;">
                            <input type="hidden" name="patient_id" id="dc-selected-patient-id">
                            <div id="dc-patient-results" class="dc-autocomplete-results"></div>
                        </div>

                        <div id="dc-new-patient-fields" style="display: none; background: #fff; padding: 15px; border-radius: 12px; border: 1px solid var(--primary-color); box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.1);">
                            <input type="hidden" name="is_new_patient" id="dc-is-new-patient" value="0">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div class="dc-form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 12px; font-weight: 600;"><?php _e('Full Name', 'doctor-chamber'); ?> <span style="color: #ef4444;">*</span></label>
                                    <input type="text" name="new_patient_name" placeholder="Name" style="height: 38px;">
                                </div>
                                <div class="dc-form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 12px; font-weight: 600;"><?php _e('Phone', 'doctor-chamber'); ?> <span style="color: #ef4444;">*</span></label>
                                    <input type="text" name="new_patient_phone" placeholder="Phone" style="height: 38px;">
                                </div>
                                <div class="dc-form-group" style="margin-bottom: 0;">
                                    <label style="font-size: 12px; font-weight: 600;"><?php _e('Age', 'doctor-chamber'); ?></label>
                                    <input type="number" name="new_patient_age" placeholder="Age" style="height: 38px;">
                                </div>
                                <div class="dc-form-group" style="margin-bottom: 0;">
                                    <label style="font-size: 12px; font-weight: 600;"><?php _e('Gender', 'doctor-chamber'); ?></label>
                                    <select name="new_patient_gender" style="height: 38px;">
                                        <option value="male"><?php _e('Male', 'doctor-chamber'); ?></option>
                                        <option value="female"><?php _e('Female', 'doctor-chamber'); ?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Chamber Selection -->
                    <div class="dc-form-group">
                        <label style="font-weight: 700; color: #334155; margin-bottom: 10px;"><?php _e('Select Chamber', 'doctor-chamber'); ?></label>
                        <select name="chamber_id" style="height: 45px; border-radius: 10px; background: #f8fafc;">
                            <option value=""><?php _e('Hospital/Clinic Location', 'doctor-chamber'); ?></option>
                            <?php
                            global $wpdb;
                            $chambers = $wpdb->get_results("SELECT id, name FROM {$wpdb->prefix}dc_chambers");
                            foreach ($chambers as $chamber) {
                                echo '<option value="' . $chamber->id . '">' . esc_html($chamber->name) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Diagnosis -->
                <div class="dc-form-group full" style="margin-top: 10px;">
                    <label style="font-weight: 700; color: #334155;"><?php _e('Diagnosis & Problems', 'doctor-chamber'); ?></label>
                    <textarea name="diagnosis" rows="2" placeholder="<?php _e('Enter patient diagnosis or symptoms...', 'doctor-chamber'); ?>" style="border-radius: 10px; background: #f8fafc; padding: 15px;"></textarea>
                </div>

                <!-- Medicines -->
                <div style="margin-top: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;"><?php _e('Prescription / Medicines', 'doctor-chamber'); ?></h3>
                        <button type="button" class="dc-btn dc-btn-outline" id="dc-add-medicine-row" style="padding: 6px 15px; font-size: 13px; border-radius: 8px; border-color: var(--primary-color); color: var(--primary-color);">
                            <span class="dashicons dashicons-plus" style="font-size: 16px; margin-top: 3px;"></span> <?php _e('Add More', 'doctor-chamber'); ?>
                        </button>
                    </div>

                    <div id="dc-medicines-container" style="background: #f8fafc; padding: 20px; border-radius: 16px; border: 1px solid #e2e8f0;">
                        <!-- Headers -->
                        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 40px; gap: 15px; margin-bottom: 10px; padding: 0 5px;">
                            <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;"><?php _e('Medicine Name', 'doctor-chamber'); ?></span>
                            <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;"><?php _e('Dosage', 'doctor-chamber'); ?></span>
                            <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;"><?php _e('Duration', 'doctor-chamber'); ?></span>
                            <span></span>
                        </div>

                        <div class="dc-medicine-row" style="display: grid; grid-template-columns: 2fr 1fr 1fr 40px; gap: 15px; margin-bottom: 12px;">
                            <input type="text" name="medicines[0][name]" placeholder="e.g. Napa Extend" style="border-radius: 8px; border-color: #d1d5db;">
                            <input type="text" name="medicines[0][dosage]" placeholder="e.g. 1+0+1" style="border-radius: 8px; border-color: #d1d5db;">
                            <input type="text" name="medicines[0][duration]" placeholder="e.g. 7 Days" style="border-radius: 8px; border-color: #d1d5db;">
                            <button type="button" class="dc-remove-medicine" style="color: #94a3b8;"><span class="dashicons dashicons-trash"></span></button>
                        </div>
                    </div>
                </div>

                <div class="dc-form-group full" style="margin-top: 25px;">
                    <label style="font-weight: 700; color: #334155;"><?php _e('Special Instructions / Notes', 'doctor-chamber'); ?></label>
                    <textarea name="notes" rows="2" placeholder="<?php _e('Extra advice, follow-up date, etc.', 'doctor-chamber'); ?>" style="border-radius: 10px; background: #f8fafc; padding: 15px;"></textarea>
                </div>
            </form>
        </div>
        <div class="dc-modal-footer" style="background: #f8fafc; padding: 20px 30px;">
            <button class="dc-btn dc-btn-outline dc-close-modal" style="border-radius: 10px; padding: 10px 20px;"><?php _e('Cancel', 'doctor-chamber'); ?></button>
            <button type="submit" form="dc-prescription-form" class="dc-btn dc-btn-primary" style="background: #0f172a; border: none; border-radius: 10px; padding: 10px 25px; font-weight: 600;">
                <span class="dashicons dashicons-printer" style="margin-right: 5px;"></span> <?php _e('Save & Finalize', 'doctor-chamber'); ?>
            </button>
        </div>
    </div>
</div>

<style>
.dc-autocomplete-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    z-index: 100;
    max-height: 200px;
    overflow-y: auto;
    display: none;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}
.dc-patient-result-item {
    padding: 10px 15px;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
}
.dc-patient-result-item:hover { background: #f8fafc; }
.dc-patient-result-item .name { font-weight: 600; font-size: 14px; }
.dc-patient-result-item .phone { font-size: 11px; color: #64748b; }
</style>
