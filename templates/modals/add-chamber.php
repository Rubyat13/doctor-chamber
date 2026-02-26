<div class="dc-modal-overlay" id="dc-chamber-modal">
    <div class="dc-modal" style="max-width: 650px;">
        <div class="dc-modal-header">
            <div>
                <h2 id="dc-chamber-modal-title"><?php _e('Add New Chamber', 'doctor-chamber'); ?></h2>
                <div class="dc-modal-sub"><?php _e('Set up a clinic location and assign staff.', 'doctor-chamber'); ?></div>
            </div>
            <button class="dc-close-modal">&times;</button>
        </div>
        <div class="dc-modal-body">
            <form id="dc-chamber-form">
                <input type="hidden" name="chamber_id" id="dc-chamber-id-input">
                
                <div class="dc-tabs" style="margin-bottom: 20px;">
                    <button type="button" class="dc-tab active" data-tab="chamber-info"><?php _e('Chamber Info', 'doctor-chamber'); ?></button>
                    <button type="button" class="dc-tab" data-tab="staff-assignment"><?php _e('Staff & Accounts', 'doctor-chamber'); ?></button>
                </div>

                <div class="dc-tab-content active" id="chamber-info">
                    <div class="dc-form-group full">
                        <label><?php _e('Chamber Name', 'doctor-chamber'); ?> *</label>
                        <input type="text" name="chamber_name" placeholder="e.g. Dhaka Medical Center" required>
                    </div>
                    <div class="dc-form-group full">
                        <label><?php _e('Address', 'doctor-chamber'); ?></label>
                        <textarea name="chamber_address" rows="3" placeholder="Enter physical address..."></textarea>
                    </div>
                    <div class="dc-form-row">
                        <div class="dc-form-group">
                            <label><?php _e('Phone Number', 'doctor-chamber'); ?></label>
                            <input type="text" name="chamber_phone" placeholder="01XXXXXXXXX">
                        </div>
                        <div class="dc-form-group">
                            <label><?php _e('Status', 'doctor-chamber'); ?></label>
                            <select name="chamber_status">
                                <option value="active"><?php _e('Active', 'doctor-chamber'); ?></option>
                                <option value="inactive"><?php _e('Inactive', 'doctor-chamber'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="dc-tab-content" id="staff-assignment" style="display: none;">
                    <div style="margin-bottom: 20px;">
                        <h4 style="margin: 0 0 10px; font-size: 14px; color: #1f2937;"><?php _e('Create Staff Account', 'doctor-chamber'); ?></h4>
                        <div class="dc-form-row">
                            <div class="dc-form-group">
                                <label><?php _e('Staff Name', 'doctor-chamber'); ?></label>
                                <input type="text" id="new-staff-name" placeholder="Full name">
                            </div>
                            <div class="dc-form-group">
                                <label><?php _e('Staff Role', 'doctor-chamber'); ?></label>
                                <select id="new-staff-role">
                                    <option value="receptionist"><?php _e('Receptionist', 'doctor-chamber'); ?></option>
                                    <option value="assistant"><?php _e('Doctor Assistant', 'doctor-chamber'); ?></option>
                                    <option value="manager"><?php _e('Chamber Manager', 'doctor-chamber'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="dc-form-row">
                            <div class="dc-form-group">
                                <label><?php _e('Email / Username', 'doctor-chamber'); ?></label>
                                <input type="email" id="new-staff-email" placeholder="email@example.com">
                            </div>
                            <div class="dc-form-group">
                                <label><?php _e('Password', 'doctor-chamber'); ?></label>
                                <input type="password" id="new-staff-password" placeholder="Min 8 chars">
                            </div>
                        </div>
                        <button type="button" class="dc-btn dc-btn-outline" id="dc-add-staff-entry" style="width: 100%;">
                            <span class="dashicons dashicons-plus"></span> <?php _e('Add Staff & Create Account', 'doctor-chamber'); ?>
                        </button>
                    </div>

                    <div id="dc-staff-list-preview">
                        <h4 style="margin: 20px 0 10px; font-size: 14px; color: #1f2937;"><?php _e('Assigned Staff', 'doctor-chamber'); ?></h4>
                        <div class="dc-empty-state" style="padding: 20px; background: #f8fafc; border-radius: 12px; border: 1px dashed #e2e8f0;">
                            <p style="margin: 0; font-size: 12px;"><?php _e('No staff assigned yet.', 'doctor-chamber'); ?></p>
                        </div>
                        <ul id="dc-staff-items" style="list-style: none; padding: 0; margin: 0;">
                            <!-- Staff items will be appended here -->
                        </ul>
                    </div>
                </div>
            </form>
        </div>
        <div class="dc-modal-footer">
            <button class="dc-btn dc-btn-outline dc-close-modal"><?php _e('Cancel', 'doctor-chamber'); ?></button>
            <button type="submit" form="dc-chamber-form" class="dc-btn dc-btn-primary" id="dc-save-chamber-btn"><?php _e('Save Chamber', 'doctor-chamber'); ?></button>
        </div>
    </div>
</div>

<style>
    .dc-tabs { display: flex; gap: 10px; border-bottom: 2px solid #f1f5f9; padding-bottom: 0; }
    .dc-tab { background: none; border: none; padding: 10px 15px; cursor: pointer; color: #64748b; font-weight: 600; font-size: 14px; position: relative; border-bottom: 2px solid transparent; margin-bottom: -2px; }
    .dc-tab.active { color: #10b981; border-bottom: 2px solid #10b981; }
    .dc-staff-item { background: #f8fafc; padding: 10px 15px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; border: 1px solid #e2e8f0; }
    .dc-staff-item .name { font-weight: 600; color: #1f2937; }
    .dc-staff-item .role { font-size: 12px; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 6px; }
</style>
