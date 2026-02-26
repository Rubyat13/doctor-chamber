<div class="dc-admin-wrap">
    <header class="dc-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1><?php _e('Chamber Management', 'doctor-chamber'); ?></h1>
            <p><?php _e('Manage your multiple clinics/chambers and staff', 'doctor-chamber'); ?></p>
        </div>
        <button class="dc-btn dc-btn-primary" id="dc-add-chamber-btn">
            <span class="dashicons dashicons-plus"></span> <?php _e('Add New Chamber', 'doctor-chamber'); ?>
        </button>
    </header>

    <div class="dc-stats-grid" id="dc-chambers-list">
        <?php
        global $wpdb;
        $chambers = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}dc_chambers ORDER BY created_at DESC");
        
        if ($chambers) :
            foreach ($chambers as $chamber) :
                // Fetch staff count for this chamber
                $staff_count = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->prefix}dc_chamber_staff WHERE chamber_id = %d",
                    $chamber->id
                ));
                ?>
                <div class="dc-stat-card" data-id="<?php echo esc_attr($chamber->id); ?>">
                    <div class="dc-stat-content">
                        <h3><?php echo esc_html($chamber->name); ?></h3>
                        <div class="subtext" style="margin-top: 5px;">
                            <span class="dashicons dashicons-location" style="font-size: 14px; width: 14px; height: 14px; vertical-align: middle;"></span>
                            <?php echo esc_html($chamber->address); ?>
                        </div>
                        <div class="dc-status-pill blue" style="margin-top: 10px;">
                            <?php echo sprintf(_n('%d Staff', '%d Staff', $staff_count, 'doctor-chamber'), $staff_count); ?>
                        </div>
                    </div>
                    <div class="dc-stat-icon">
                        <button class="dc-edit-chamber" data-chamber='<?php echo json_encode($chamber); ?>' style="background: none; border: none; cursor: pointer; color: #64748b;">
                            <span class="dashicons dashicons-edit"></span>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Empty State / Add New Card -->
        <div class="dc-stat-card gray dc-add-chamber-card" style="border: 2px dashed #d1d5db; background: transparent; justify-content: center; align-items: center; min-height: 140px; cursor: pointer;" id="dc-add-chamber-card-btn">
            <div style="text-align: center; color: #9ca3af;">
                <span class="dashicons dashicons-plus" style="font-size: 32px; width: 32px; height: 32px; height: auto;"></span>
                <div style="font-weight: 600; margin-top: 10px;"><?php _e('Add New Chamber', 'doctor-chamber'); ?></div>
            </div>
        </div>
    </div>
</div>

<?php include DC_PLUGIN_DIR . 'templates/modals/add-chamber.php'; ?>
