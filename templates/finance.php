<div class="dc-admin-wrap finance-page-v2">
    <header class="dc-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h1 style="font-size: 20px; font-weight: 700; color: #1f2937; margin: 0;"><?php _e('Financial Tracking', 'doctor-chamber'); ?></h1>
            <p style="color: #64748b; font-size: 13px; margin: 4px 0 0;"><?php _e('Track your chamber earnings, dues, and expenses', 'doctor-chamber'); ?></p>
        </div>
        <div style="display: flex; gap: 12px;">
            <button class="dc-btn dc-btn-primary" id="dc-add-transaction-btn" style="background: #10b981; border: none; border-radius: 10px; padding: 10px 20px;">
                <span class="dashicons dashicons-plus" style="font-size: 18px; margin-right: 5px;"></span> <?php _e('Add Transaction', 'doctor-chamber'); ?>
            </button>
        </div>
    </header>

    <!-- Filters Card -->
    <div class="dc-card" style="border-radius: 16px; margin-bottom: 30px; border-color: #f1f5f9;">
        <form method="GET" action="" style="margin: 0;">
            <input type="hidden" name="page" value="dc-finance">
            <div class="dc-card-content" style="padding: 20px; display: flex; gap: 20px; align-items: flex-end;">
                <div style="flex: 1;">
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 8px;"><?php _e('Start Date', 'doctor-chamber'); ?></label>
                    <input type="date" name="start_date" id="dc-finance-start-date" value="<?php echo esc_attr($start_date); ?>" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 12px;">
                </div>
                <div style="flex: 1;">
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 8px;"><?php _e('End Date', 'doctor-chamber'); ?></label>
                    <input type="date" name="end_date" id="dc-finance-end-date" value="<?php echo esc_attr($end_date); ?>" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 12px;">
                </div>
                <div style="flex: 1.5;">
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 8px;"><?php _e('Search Patient', 'doctor-chamber'); ?></label>
                    <input type="text" name="search" id="dc-finance-search" value="<?php echo esc_attr($search); ?>" placeholder="<?php _e('Name or Mobile...', 'doctor-chamber'); ?>" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 12px;">
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="dc-btn dc-btn-primary" style="background: #3b82f6; border: none; padding: 10px 25px; border-radius: 12px; font-weight: 600;">
                        <?php _e('Filter', 'doctor-chamber'); ?>
                    </button>
                    <button type="button" id="dc-export-csv-btn" class="dc-btn dc-btn-outline" style="background: #fff; border-radius: 12px; padding: 10px 20px; font-weight: 600;">
                        <span class="dashicons dashicons-download" style="font-size: 18px; margin-right: 5px;"></span> <?php _e('Export CSV', 'doctor-chamber'); ?>
                    </button>
                    <a href="<?php echo admin_url('admin.php?page=dc-finance'); ?>" class="dc-btn" style="background: #f1f5f9; color: #64748b; text-decoration: none; padding: 10px 20px; border-radius: 12px; font-weight: 600;">
                        <?php _e('All Time', 'doctor-chamber'); ?>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="dc-stats-grid-v2" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div class="dc-stat-card-v2" style="background: #ecfdf5; border: 1px solid #d1fae5; border-radius: 20px; padding: 25px; display: flex; align-items: center; gap: 15px;">
            <div class="icon-box" style="background: #d1fae5; color: #10b981; width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <span class="dashicons dashicons-chart-line"></span>
            </div>
            <div>
                <div class="value" style="font-size: 24px; font-weight: 800; color: #1f2937;">৳<?php echo number_format($summary['today_income']); ?></div>
                <div class="label" style="font-size: 13px; color: #64748b; font-weight: 500;"><?php _e("Today's Income", "doctor-chamber"); ?></div>
            </div>
        </div>
        <div class="dc-stat-card-v2" style="background: #f0f9ff; border: 1px solid #e0f2fe; border-radius: 20px; padding: 25px; display: flex; align-items: center; gap: 15px;">
            <div class="icon-box" style="background: #e0f2fe; color: #0ea5e9; width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <span class="dashicons dashicons-money-alt"></span>
            </div>
            <div>
                <div class="value" style="font-size: 24px; font-weight: 800; color: #1f2937;">৳<?php echo number_format($summary['cash']); ?></div>
                <div class="label" style="font-size: 13px; color: #64748b; font-weight: 500;"><?php _e("Cash", "doctor-chamber"); ?></div>
            </div>
        </div>
        <div class="dc-stat-card-v2" style="background: #fff7ed; border: 1px solid #ffedd5; border-radius: 20px; padding: 25px; display: flex; align-items: center; gap: 15px;">
            <div class="icon-box" style="background: #ffedd5; color: #f59e0b; width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <span class="dashicons dashicons-smartphone"></span>
            </div>
            <div>
                <div class="value" style="font-size: 24px; font-weight: 800; color: #1f2937;">৳<?php echo number_format($summary['digital']); ?></div>
                <div class="label" style="font-size: 13px; color: #64748b; font-weight: 500;"><?php _e("Digital Payment", "doctor-chamber"); ?></div>
            </div>
        </div>
        <div class="dc-stat-card-v2" style="background: #fefce8; border: 1px solid #fef9c3; border-radius: 20px; padding: 25px; display: flex; align-items: center; gap: 15px;">
            <div class="icon-box" style="background: #fef9c3; color: #eab308; width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <span class="dashicons dashicons-clock"></span>
            </div>
            <div>
                <div class="value" style="font-size: 24px; font-weight: 800; color: #1f2937;">৳<?php echo number_format($summary['net_profit']); ?></div>
                <div class="label" style="font-size: 13px; color: #64748b; font-weight: 500;"><?php _e("Net Profit", "doctor-chamber"); ?></div>
            </div>
        </div>
    </div>

    <!-- Period Overview Card -->
    <div class="dc-card" style="border-radius: 20px; margin-bottom: 30px; border-color: #f1f5f9; padding: 30px;">
        <h2 style="font-size: 20px; font-weight: 700; color: #1f2937; margin: 0 0 5px;"><?php _e('Period Overview', 'doctor-chamber'); ?></h2>
        <p style="color: #64748b; font-size: 13px; margin: 0 0 30px;">
            <?php 
            if ($start_date && $end_date) {
                echo date('M j, Y', strtotime($start_date)) . ' - ' . date('M j, Y', strtotime($end_date));
            } else if ($start_date) {
                echo __('From ', 'doctor-chamber') . date('M j, Y', strtotime($start_date));
            } else if ($end_date) {
                echo __('Until ', 'doctor-chamber') . date('M j, Y', strtotime($end_date));
            } else {
                _e('All Time', 'doctor-chamber');
            }
            ?>
        </p>
        
        <div class="period-stats" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
            <div style="background: #f0fdf4; border-radius: 16px; padding: 30px; text-align: center;">
                <div style="font-size: 28px; font-weight: 800; color: #10b981; margin-bottom: 5px;">৳<?php echo number_format($summary['total_income']); ?></div>
                <div style="font-size: 13px; color: #64748b; font-weight: 500;"><?php _e('Total Income', 'doctor-chamber'); ?></div>
            </div>
            <div style="background: #fef2f2; border-radius: 16px; padding: 30px; text-align: center;">
                <div style="font-size: 28px; font-weight: 800; color: #ef4444; margin-bottom: 5px;">৳<?php echo number_format($summary['total_expense']); ?></div>
                <div style="font-size: 13px; color: #64748b; font-weight: 500;"><?php _e('Total Expense', 'doctor-chamber'); ?></div>
            </div>
            <div style="background: #f0f9ff; border-radius: 16px; padding: 30px; text-align: center;">
                <div style="font-size: 28px; font-weight: 800; color: #3b82f6; margin-bottom: 5px;">৳<?php echo number_format($summary['net_profit']); ?></div>
                <div style="font-size: 13px; color: #64748b; font-weight: 500;"><?php _e('Net Profit', 'doctor-chamber'); ?></div>
            </div>
        </div>
    </div>

    <!-- Transactions List -->
    <div class="dc-card" style="border-radius: 20px; border-color: #f1f5f9; padding: 30px;">
        <h2 style="font-size: 20px; font-weight: 700; color: #1f2937; margin: 0 0 5px;"><?php printf(__('Transactions (%d)', 'doctor-chamber'), count($transactions)); ?></h2>
        <p style="color: #64748b; font-size: 13px; margin: 0 0 40px;">All transactions in selected period</p>
        
        <?php if (empty($transactions)): ?>
            <div class="dc-empty-state" style="padding: 60px 0; text-align: center;">
                <div style="background: #f8fafc; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <span class="dashicons dashicons-wallet" style="font-size: 40px; width: 40px; height: 40px; color: #94a3b8;"></span>
                </div>
                <h3 style="font-size: 16px; font-weight: 600; color: #64748b; margin-bottom: 8px;">No transactions found</h3>
                <a href="#" id="dc-add-transaction-link" style="color: #10b981; font-weight: 600; text-decoration: none; font-size: 14px;">Add your first transaction</a>
            </div>
        <?php else: ?>
            <div class="dc-table-responsive">
                <table class="dc-table" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                    <thead>
                        <tr style="text-align: left; background: #f8fafc;">
                            <th style="padding: 15px; border-bottom: 2px solid #f1f5f9; font-weight: 700; color: #64748b; font-size: 12px; text-transform: uppercase;"><?php _e('Date', 'doctor-chamber'); ?></th>
                            <th style="padding: 15px; border-bottom: 2px solid #f1f5f9; font-weight: 700; color: #64748b; font-size: 12px; text-transform: uppercase;"><?php _e('Type', 'doctor-chamber'); ?></th>
                            <th style="padding: 15px; border-bottom: 2px solid #f1f5f9; font-weight: 700; color: #64748b; font-size: 12px; text-transform: uppercase;"><?php _e('Category', 'doctor-chamber'); ?></th>
                            <th style="padding: 15px; border-bottom: 2px solid #f1f5f9; font-weight: 700; color: #64748b; font-size: 12px; text-transform: uppercase;"><?php _e('Patient/Details', 'doctor-chamber'); ?></th>
                            <th style="padding: 15px; border-bottom: 2px solid #f1f5f9; font-weight: 700; color: #64748b; font-size: 12px; text-transform: uppercase;"><?php _e('Amount', 'doctor-chamber'); ?></th>
                            <th style="padding: 15px; border-bottom: 2px solid #f1f5f9; font-weight: 700; color: #64748b; font-size: 12px; text-transform: uppercase;"><?php _e('Payment', 'doctor-chamber'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td style="padding: 15px; border-bottom: 1px solid #f1f5f9;"><?php echo date('M d, Y', strtotime($t->transaction_date)); ?></td>
                                <td style="padding: 15px; border-bottom: 1px solid #f1f5f9;">
                                    <span class="dc-badge <?php echo $t->type; ?>" style="<?php echo $t->type === 'income' ? 'background:#dcfce7;color:#166534;' : 'background:#fee2e2;color:#991b1b;'; ?>">
                                        <?php echo ucfirst($t->type); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: #1e293b;"><?php echo $t->category; ?></td>
                                <td style="padding: 15px; border-bottom: 1px solid #f1f5f9; color: #64748b;">
                                    <?php 
                                    if ($t->patient_name) {
                                        echo '<strong>' . $t->patient_name . '</strong>';
                                    } else {
                                        echo $t->description ?: '—';
                                    }
                                    ?>
                                </td>
                                <td style="padding: 15px; border-bottom: 1px solid #f1f5f9; font-weight: 700; color: <?php echo $t->type === 'income' ? '#10b981' : '#ef4444'; ?>;">
                                    <?php echo $t->type === 'income' ? '+' : '-'; ?> ৳<?php echo number_format($t->amount); ?>
                                </td>
                                <td style="padding: 15px; border-bottom: 1px solid #f1f5f9; color: #64748b;"><?php echo $t->payment_method; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include DC_PLUGIN_DIR . 'templates/modals/add-transaction.php';
?>
