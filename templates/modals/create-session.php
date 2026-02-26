<div class="dc-modal-overlay" id="dc-session-modal">
    <div class="dc-modal">
        <div class="dc-modal-header">
            <div>
                <h2><?php _e('Create Queue Session', 'doctor-chamber'); ?></h2>
                <div class="dc-modal-sub"><?php _e('Create a session from your schedule or add custom timing.', 'doctor-chamber'); ?></div>
            </div>
            <button class="dc-close-modal">&times;</button>
        </div>
        <div class="dc-modal-body">
            <form id="dc-session-form">
                <div class="dc-form-row">
                    <div class="dc-form-group">
                        <label><?php _e('Select Dates', 'doctor-chamber'); ?></label>
                        <input type="text" id="dc-session-dates" name="session_dates" placeholder="Pick multiple dates" required>
                    </div>
                    <div class="dc-form-group">
                        <label><?php _e('Chamber', 'doctor-chamber'); ?></label>
                        <select name="chamber_id" required>
                            <option value=""><?php _e('Select chamber', 'doctor-chamber'); ?></option>
                            <?php
                            global $wpdb;
                            $chambers = $wpdb->get_results("SELECT id, name FROM {$wpdb->prefix}dc_chambers ORDER BY name ASC");
                            if ($chambers) {
                                foreach ($chambers as $chamber) {
                                    echo '<option value="' . esc_attr($chamber->id) . '">' . esc_html($chamber->name) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="dc-form-row">
                    <div class="dc-form-group">
                        <label><?php _e('Start Time', 'doctor-chamber'); ?></label>
                        <div style="position: relative;">
                            <input type="time" name="start_time" value="09:00" required>
                        </div>
                    </div>
                    <div class="dc-form-group">
                        <label><?php _e('End Time', 'doctor-chamber'); ?></label>
                        <div style="position: relative;">
                            <input type="time" name="end_time" value="14:00" required>
                        </div>
                    </div>
                </div>

                <div class="dc-form-row">
                    <div class="dc-form-group">
                        <label><?php _e('Max Patients', 'doctor-chamber'); ?></label>
                        <input type="number" name="max_patients" value="30" required>
                    </div>
                    <div class="dc-form-group">
                        <label><?php _e('Avg Minutes/Patient', 'doctor-chamber'); ?></label>
                        <input type="number" name="avg_time" value="5" required>
                    </div>
                </div>
            </form>
        </div>
        <div class="dc-modal-footer">
            <button class="dc-btn dc-btn-outline dc-close-modal" style="flex: 1; justify-content: center;"><?php _e('Back', 'doctor-chamber'); ?></button>
            <button type="submit" form="dc-session-form" class="dc-btn dc-btn-primary" style="flex: 1; justify-content: center; background: #99cfbe; color: #fff; border: none;">
                <?php _e('Create', 'doctor-chamber'); ?>
            </button>
        </div>
    </div>
</div>
