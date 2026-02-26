<div class="dc-admin-wrap">
    <?php
    global $wpdb;
    $prescriptions = $wpdb->get_results("
        SELECT p.*, pat.full_name, pat.phone, c.name as chamber_name 
        FROM {$wpdb->prefix}dc_prescriptions p
        JOIN {$wpdb->prefix}dc_patients pat ON p.patient_id = pat.id
        LEFT JOIN {$wpdb->prefix}dc_chambers c ON p.chamber_id = c.id
        ORDER BY p.created_at DESC
    ");
    $total_count = count($prescriptions);
    ?>

    <header class="dc-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; color: #0f172a;"><?php _e('Prescriptions', 'doctor-chamber'); ?> 
                <span style="font-size: 14px; font-weight: 500; color: #64748b; background: #f1f5f9; padding: 4px 12px; border-radius: 20px; margin-left: 10px; vertical-align: middle;">
                    <?php printf(_n('%d Record', '%d Records', $total_count, 'doctor-chamber'), $total_count); ?>
                </span>
            </h1>
            <p style="margin-top: 5px;"><?php _e('View and manage patient diagnosis and prescriptions', 'doctor-chamber'); ?></p>
        </div>
        <button class="dc-btn dc-btn-primary" id="dc-create-prescription-btn" style="padding: 12px 24px; border-radius: 12px; font-weight: 700;">
            <span class="dashicons dashicons-plus"></span> <?php _e('Create Prescription', 'doctor-chamber'); ?>
        </button>
    </header>

    <div class="dc-card" style="border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; border-radius: 16px;">
        <div class="dc-card-content" style="padding: 20px; background: #fff; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
             <div style="position: relative; max-width: 400px; width: 100%;">
                <span class="dashicons dashicons-search" style="position: absolute; left: 16px; top: 12px; color: #94a3b8; font-size: 18px;"></span>
                <input type="text" id="dc-prescription-search-input" placeholder="<?php _e('Search by patient name...', 'doctor-chamber'); ?>" style="width: 100%; padding: 10px 16px 10px 45px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: 14px;">
            </div>
        </div>

        <div class="dc-table-responsive">
            <table class="dc-table" id="dc-prescriptions-table">
                <thead>
                    <tr>
                        <th style="width: 20%;"><?php _e('Date & Time', 'doctor-chamber'); ?></th>
                        <th style="width: 30%;"><?php _e('Patient Information', 'doctor-chamber'); ?></th>
                        <th style="width: 25%;"><?php _e('Diagnosis / Problem', 'doctor-chamber'); ?></th>
                        <th style="width: 15%;"><?php _e('Chamber', 'doctor-chamber'); ?></th>
                        <th style="width: 10%; text-align: right;"><?php _e('Actions', 'doctor-chamber'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($prescriptions) : ?>
                        <?php foreach ($prescriptions as $prescription) : ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: #1e293b;"><?php echo date('M d, Y', strtotime($prescription->created_at)); ?></div>
                                    <div style="font-size: 11px; color: #64748b;"><?php echo date('h:i A', strtotime($prescription->created_at)); ?></div>
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: #1e293b; font-size: 15px;"><?php echo esc_html($prescription->full_name); ?></div>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                        <span class="dashicons dashicons-phone" style="font-size: 14px; width: 14px; height: 14px;"></span> <?php echo esc_html($prescription->phone); ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 13px; color: #334155; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="<?php echo esc_attr($prescription->diagnosis); ?>">
                                        <?php echo !empty($prescription->diagnosis) ? esc_html($prescription->diagnosis) : '<span style="color:#cbd5e1;">-</span>'; ?>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-size: 12px; background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 6px; font-weight: 600;">
                                        <?php echo !empty($prescription->chamber_name) ? esc_html($prescription->chamber_name) : __('N/A', 'doctor-chamber'); ?>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                        <button class="dc-btn-icon dc-view-prescription" data-id="<?php echo $prescription->id; ?>" title="<?php _e('View & Print', 'doctor-chamber'); ?>">
                                            <span class="dashicons dashicons-printer"></span>
                                        </button>
                                        <button class="dc-btn-icon delete dc-delete-prescription" data-id="<?php echo $prescription->id; ?>" title="<?php _e('Delete', 'doctor-chamber'); ?>">
                                            <span class="dashicons dashicons-trash"></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 80px 20px;">
                                <div class="dc-empty-state">
                                    <div style="background: #f1f5f9; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                        <span class="dashicons dashicons-edit" style="font-size: 40px; width: 40px; height: 40px; color: #94a3b8;"></span>
                                    </div>
                                    <h3 style="font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">No prescriptions found</h3>
                                    <p style="color: #64748b; max-width: 300px; margin: 0 auto 30px;">Start by creating your first prescription for a patient.</p>
                                    <button class="dc-btn dc-btn-primary" id="dc-create-prescription-btn-empty" style="padding: 10px 25px; border-radius: 10px;">
                                        <span class="dashicons dashicons-plus"></span> <?php _e('Create Your First Prescription', 'doctor-chamber'); ?>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include DC_PLUGIN_DIR . 'templates/modals/create-prescription.php'; ?>
