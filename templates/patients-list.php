<div class="dc-admin-wrap">
    <?php
    global $wpdb;
    $table_name = $wpdb->prefix . 'dc_patients';
    
    // Simple search logic
    $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
    $query = "SELECT * FROM $table_name";
    if (!empty($search)) {
        $query .= $wpdb->prepare(" WHERE full_name LIKE %s OR phone LIKE %s", '%' . $wpdb->esc_like($search) . '%', '%' . $wpdb->esc_like($search) . '%');
    }
    $query .= " ORDER BY created_at DESC";
    
    $patients = $wpdb->get_results($query);
    $total_patients = count($patients);
    ?>

    <header class="dc-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; color: #0f172a;"><?php _e('Patients', 'doctor-chamber'); ?> 
                <span style="font-size: 14px; font-weight: 500; color: #64748b; background: #f1f5f9; padding: 4px 12px; border-radius: 20px; margin-left: 10px; vertical-align: middle;">
                    <?php printf(_n('%d Patient', '%d Patients', $total_patients, 'doctor-chamber'), $total_patients); ?>
                </span>
            </h1>
            <p style="margin-top: 5px;"><?php _e('Manage your patient records and history', 'doctor-chamber'); ?></p>
        </div>
        <button class="dc-btn dc-btn-primary" id="dc-add-patient-top" style="padding: 12px 24px; border-radius: 12px; font-weight: 700;">
            <span class="dashicons dashicons-plus"></span> <?php _e('Add New Patient', 'doctor-chamber'); ?>
        </button>
    </header>

    <div class="dc-card" style="border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; border-radius: 16px;">
        <div class="dc-card-content" style="padding: 20px; background: #fff; border-bottom: 1px solid #f1f5f9;">
            <form method="get" action="" style="max-width: 500px; position: relative;">
                <input type="hidden" name="page" value="dc-patients">
                <span class="dashicons dashicons-search" style="position: absolute; left: 16px; top: 14px; color: #94a3b8; font-size: 18px;"></span>
                <input type="text" name="s" value="<?php echo esc_attr($search); ?>" placeholder="<?php _e('Search by name or phone number...', 'doctor-chamber'); ?>" style="width: 100%; padding: 12px 16px 12px 45px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: 14px;">
            </form>
        </div>

        <?php if ($total_patients > 0) : ?>
            <div class="dc-table-responsive">
                <table class="dc-table">
                    <thead>
                        <tr>
                            <th style="width: 35%;"><?php _e('Patient Information', 'doctor-chamber'); ?></th>
                            <th style="width: 15%;"><?php _e('Phone Number', 'doctor-chamber'); ?></th>
                            <th style="width: 15%;"><?php _e('Age / Gender', 'doctor-chamber'); ?></th>
                            <th style="width: 10%;"><?php _e('Blood Group', 'doctor-chamber'); ?></th>
                            <th style="width: 15%;"><?php _e('Joined Date', 'doctor-chamber'); ?></th>
                            <th style="width: 10%; text-align: right;"><?php _e('Actions', 'doctor-chamber'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($patients as $patient) : ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #1e293b; font-size: 15px;"><?php echo esc_html($patient->full_name); ?></div>
                                    <?php if ($patient->address) : ?>
                                        <div style="font-size: 12px; color: #64748b; margin-top: 4px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" title="<?php echo esc_attr($patient->address); ?>">
                                            <span class="dashicons dashicons-location" style="font-size: 14px; width: 14px; height: 14px; margin-right: 2px;"></span> <?php echo esc_html($patient->address); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span style="font-weight: 500; color: #334155;"><?php echo esc_html($patient->phone); ?></span>
                                </td>
                                <td>
                                    <div style="font-weight: 500;"><?php echo esc_html($patient->age); ?> Years</div>
                                    <div style="font-size: 12px; color: #64748b; text-transform: capitalize;"><?php echo esc_html($patient->gender); ?></div>
                                </td>
                                <td>
                                    <?php if ($patient->blood_group) : ?>
                                        <span class="dc-badge dc-badge-blood"><?php echo esc_html($patient->blood_group); ?></span>
                                    <?php else : ?>
                                        <span style="color: #cbd5e1;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td style="color: #64748b; font-size: 13px;">
                                    <?php echo date('M j, Y', strtotime($patient->created_at)); ?>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                        <button class="dc-btn-icon dc-view-patient" data-id="<?php echo $patient->id; ?>" title="<?php _e('View History', 'doctor-chamber'); ?>"><span class="dashicons dashicons-visibility"></span></button>
                                        <button class="dc-btn-icon dc-edit-patient" data-id="<?php echo $patient->id; ?>" title="<?php _e('Edit Patient', 'doctor-chamber'); ?>"><span class="dashicons dashicons-edit"></span></button>
                                        <button class="dc-btn-icon dc-delete-patient delete" data-id="<?php echo $patient->id; ?>" title="<?php _e('Delete', 'doctor-chamber'); ?>"><span class="dashicons dashicons-trash"></span></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="dc-card-content" style="padding: 100px 20px; text-align: center;">
                <div class="dc-empty-state">
                    <div style="background: #f1f5f9; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <span class="dashicons dashicons-id-alt" style="font-size: 40px; width: 40px; height: 40px; color: #94a3b8;"></span>
                    </div>
                    <h3 style="font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">No patients found</h3>
                    <p style="color: #64748b; max-width: 300px; margin: 0 auto 30px;">
                        <?php echo !empty($search) ? __('No results match your search criteria.', 'doctor-chamber') : __('Start by adding your first patient to the system.', 'doctor-chamber'); ?>
                    </p>
                    <button class="dc-btn dc-btn-primary" id="dc-add-patient-btn" style="padding: 10px 25px; border-radius: 10px;">
                        <span class="dashicons dashicons-plus"></span> <?php _e('Add Your First Patient', 'doctor-chamber'); ?>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include DC_PLUGIN_DIR . 'templates/modals/add-patient.php';
include DC_PLUGIN_DIR . 'templates/modals/patient-prescriptions.php';
?>
