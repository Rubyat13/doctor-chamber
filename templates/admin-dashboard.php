<div class="dc-admin-wrap">
    <header class="dc-header">
        <h1>Welcome, Dr!</h1>
        <p><?php echo date('F d, Y (l)'); ?></p>
    </header>

    <!-- Stats Cards -->
    <div class="dc-stats-grid">
        <div class="dc-stat-card green">
            <div class="dc-stat-content">
                <h3>Today's Appointments</h3>
                <div class="value"><?php echo $stats['total_appointments']; ?></div>
                <div class="subtext"><?php printf(__('%d patients waiting', 'doctor-chamber'), $stats['waiting_patients']); ?></div>
            </div>
            <div class="dc-stat-icon">
                <span class="dashicons dashicons-groups"></span>
            </div>
        </div>

        <div class="dc-stat-card gray">
            <div class="dc-stat-content">
                <h3>Current Token</h3>
                <div class="value"><?php echo $stats['current_token']; ?></div>
                <div class="subtext"><?php echo $stats['total_appointments'] > 0 ? __('Processing queue', 'doctor-chamber') : __('Queue is empty', 'doctor-chamber'); ?></div>
            </div>
            <div class="dc-stat-icon">
                <span class="dashicons dashicons-clock"></span>
            </div>
        </div>

        <div class="dc-stat-card yellow">
            <div class="dc-stat-content">
                <h3>Today's Revenue</h3>
                <div class="value">৳<?php echo number_format($stats['revenue']); ?></div>
                <div class="subtext">Income</div>
            </div>
            <div class="dc-stat-icon">
                <span class="dashicons dashicons-money-alt"></span>
            </div>
        </div>

        <div class="dc-stat-card gray">
            <div class="dc-stat-content">
                <h3>Today's Expense</h3>
                <div class="value">৳<?php echo number_format($stats['expense']); ?></div>
                <div class="subtext">Expense</div>
            </div>
            <div class="dc-stat-icon">
                <span class="dashicons dashicons-chart-area"></span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dc-main-grid">
        <div class="dc-col-left">
            <!-- Quick Actions -->
            <div class="dc-card">
                <div class="dc-card-header">
                    <h2>Quick Actions</h2>
                </div>
                <div class="dc-card-content">
                    <div class="dc-quick-actions">
                        <a href="#" class="dc-btn-action primary" id="dc-add-patient-btn">
                            <span class="dashicons dashicons-plus-alt"></span>
                            <span class="title">New Patient</span>
                            <span class="desc">Add Patient</span>
                        </a>
                        <a href="#" class="dc-btn-action" id="dc-add-transaction-btn">
                            <span class="dashicons dashicons-cart"></span>
                            <span class="title">Add Transaction</span>
                            <span class="desc">Income / Expense</span>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=dc-patients'); ?>" class="dc-btn-action">
                            <span class="dashicons dashicons-search"></span>
                            <span class="title">Patients</span>
                            <span class="desc">Search</span>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=dc-queue'); ?>" class="dc-btn-action">
                            <span class="dashicons dashicons-clock"></span>
                            <span class="title">Queue Management</span>
                            <span class="desc">Today</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Support Tickets -->
            <div class="dc-card">
                <div class="dc-card-header">
                    <h2>Support Tickets</h2>
                    <a href="#" class="dc-btn-outline">View &rarr;</a>
                </div>
                <div class="dc-card-content">
                    <div class="dc-empty-state">
                        <div class="icon"><span class="dashicons dashicons-admin-comments"></span></div>
                        <p>No tickets yet</p>
                        <a href="#" class="dc-btn-primary">Create a ticket</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="dc-col-right">
            <!-- Today's Sessions -->
            <div class="dc-card">
                <div class="dc-card-header">
                    <h2>Today's Sessions</h2>
                    <a href="<?php echo admin_url('admin.php?page=dc-chambers'); ?>" class="dc-btn-outline">View &rarr;</a>
                </div>
                <div class="dc-card-content">
                    <?php if (empty($today_sessions)): ?>
                        <div class="dc-empty-state">
                            <div class="icon"><span class="dashicons dashicons-calendar-alt"></span></div>
                            <p>No sessions today</p>
                            <a href="<?php echo admin_url('admin.php?page=dc-chambers'); ?>" class="dc-btn-primary">Create session</a>
                        </div>
                    <?php else: ?>
                        <div class="dc-session-list" style="display: flex; flex-direction: column; gap: 12px;">
                            <?php foreach ($today_sessions as $s): ?>
                                <div class="dc-session-item" style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8fafc; border-radius: 12px; border: 1px solid #f1f5f9;">
                                    <div>
                                        <div style="font-weight: 700; color: #1e293b;"><?php echo $s->chamber_name; ?></div>
                                        <div style="font-size: 12px; color: #64748b;"><?php echo date('h:i A', strtotime($s->start_time)) . ' - ' . date('h:i A', strtotime($s->end_time)); ?></div>
                                    </div>
                                    <span class="dc-badge" style="background: #dcfce7; color: #166534; text-transform: capitalize;"><?php echo $s->status; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Summary -->
            <div class="dc-card">
                <div class="dc-card-header">
                    <h2>Summary</h2>
                    <a href="<?php echo admin_url('admin.php?page=dc-finance'); ?>" class="dc-btn-outline">Finance &rarr;</a>
                </div>
                <div class="dc-card-content">
                    <div class="dc-summary-list">
                        <div class="dc-summary-item">
                            <div class="info">
                                <span class="dashicons dashicons-groups"></span>
                                <span class="label">Total Patients</span>
                            </div>
                            <span class="count"><?php echo $stats['total_patients']; ?></span>
                        </div>
                        <div class="dc-summary-item">
                            <div class="info">
                                <span class="dashicons dashicons-calendar-alt"></span>
                                <span class="label">Today's Sessions</span>
                            </div>
                            <span class="count"><?php echo $stats['sessions_count']; ?></span>
                        </div>
                        <div class="dc-summary-item">
                            <div class="info">
                                <span class="dashicons dashicons-clock"></span>
                                <span class="label">Waiting</span>
                            </div>
                            <span class="count"><?php echo $stats['waiting_patients']; ?></span>
                        </div>
                        <div class="dc-summary-item" style="background: <?php echo $stats['net_profit'] >= 0 ? '#ecfdf5' : '#fef2f2'; ?>;">
                            <div class="info">
                                <span class="dashicons dashicons-money"></span>
                                <span class="label">Today's Net</span>
                            </div>
                            <span class="count" style="color: <?php echo $stats['net_profit'] >= 0 ? '#10b981' : '#ef4444'; ?>;">৳<?php echo number_format($stats['net_profit']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include DC_PLUGIN_DIR . 'templates/modals/add-patient.php';
include DC_PLUGIN_DIR . 'templates/modals/add-transaction.php';
?>
