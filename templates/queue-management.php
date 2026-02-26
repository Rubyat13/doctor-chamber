<div class="dc-admin-wrap" id="dc-queue-page-marker">
    <header class="dc-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <h1 style="margin: 0;">Queue Management</h1>
            <div style="display: flex; align-items: center; background: #f3f4f6; border-radius: 8px; padding: 4px;">
                <button class="dc-btn-icon"><span class="dashicons dashicons-arrow-left-alt2"></span></button>
                <div style="padding: 0 15px; font-weight: 600; color: #10b981; display: flex; align-items: center; gap: 8px;">
                    <span class="dashicons dashicons-calendar-alt"></span> Today
                </div>
                <button class="dc-btn-icon"><span class="dashicons dashicons-arrow-right-alt2"></span></button>
            </div>
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="dc-btn dc-btn-primary" id="dc-show-visitor-btn" style="background: #3b82f6; color: #fff; border: none;">
                <span class="dashicons dashicons-external"></span> Show to Visitor
            </button>
            <button class="dc-btn" id="dc-add-patient-btn" style="background: #a7f3d0; color: #065f46; border: none;">
                <span class="dashicons dashicons-plus"></span> New Patient
            </button>
            <button class="dc-btn dc-btn-outline">
                <span class="dashicons dashicons-plus-alt"></span> Add Existing
            </button>
        </div>
    </header>

    <div class="dc-section-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 15px;">
        <div>
            <h2 style="font-size: 20px; margin: 0;">Sessions</h2>
            <p style="color: #6b7280; margin: 5px 0 0;"><?php echo date('l, F d, Y'); ?></p>
        </div>
        <button class="dc-btn dc-btn-primary" id="dc-new-session-top">
            <span class="dashicons dashicons-plus"></span> New Session
        </button>
    </div>

    <!-- Sessions List (Empty State from Image 5) -->
    <div class="dc-card" id="dc-sessions-list-container" style="border: 1px dashed #d1d5db; background: #fff;">
        <div class="dc-card-content" style="padding: 40px; text-align: center;">
            <div class="dc-empty-state">
                <div class="icon" style="margin-bottom: 15px;">
                    <span class="dashicons dashicons-calendar-alt" style="font-size: 48px; width: 48px; height: 48px; color: #9ca3af;"></span>
                </div>
                <h3 style="font-size: 18px; font-weight: 700;">No sessions for today</h3>
                <p style="color: #6b7280; margin-bottom: 25px;">Create a session to start managing your queue</p>
                <button class="dc-btn dc-btn-primary" id="dc-create-session-empty" style="padding: 10px 24px;">
                    <span class="dashicons dashicons-plus"></span> Create Session
                </button>
            </div>
        </div>
    </div>

    <!-- Queue Summary Cards (from Image 5) -->
    <div class="dc-stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-top: 30px;">
        <div class="dc-stat-card" style="align-items: center; padding: 20px;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="background: #ecfdf5; color: #10b981; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <span class="dashicons dashicons-yes-alt"></span>
                </div>
                <div>
                    <div class="value" style="font-size: 24px;">0</div>
                    <div class="subtext">Completed</div>
                </div>
            </div>
        </div>
        <div class="dc-stat-card" style="align-items: center; padding: 20px;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="background: #fffbeb; color: #f59e0b; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <span class="dashicons dashicons-clock"></span>
                </div>
                <div>
                    <div class="value" style="font-size: 24px;">0</div>
                    <div class="subtext">Waiting</div>
                </div>
            </div>
        </div>
        <div class="dc-stat-card" style="align-items: center; padding: 20px;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="background: #eff6ff; color: #3b82f6; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <span class="dashicons dashicons-controls-play"></span>
                </div>
                <div>
                    <div class="value" style="font-size: 24px;">—</div>
                    <div class="subtext">Current</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Session Detail (Empty State from Image 5) -->
    <div class="dc-card" id="dc-queue-list-container" style="border: 1px dashed #d1d5db; background: #fff; margin-top: 20px;">
        <div class="dc-card-content" style="padding: 60px; text-align: center;">
            <div class="dc-empty-state">
                <div class="icon" style="margin-bottom: 20px;">
                   <span class="dashicons dashicons-calendar" style="font-size: 48px; width: 48px; height: 48px; color: #9ca3af;"></span>
                </div>
                <h3 style="font-size: 20px; font-weight: 700;">Select a Session</h3>
                <p style="color: #6b7280;">Tap on a session above to start managing your queue</p>
            </div>
        </div>
    </div>

    <!-- Master Appointment Table -->
    <div style="margin-top: 40px; margin-bottom: 30px;">
        <div class="dc-section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h2 style="font-size: 22px; margin: 0; display: flex; align-items: center; gap: 10px;">
                    <span class="dashicons dashicons-list-view" style="font-size: 24px; width: 24px; height: 24px; color: #10b981;"></span>
                    All Bookings History
                </h2>
                <p style="color: #64748b; margin: 4px 0 0;">Overview of all appointments across all chambers and sessions.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <input type="text" id="dc-master-search" placeholder="Search by name or phone..." style="padding: 10px 15px; border: 1px solid #e2e8f0; border-radius: 10px; width: 250px;">
                <button class="dc-btn" id="dc-refresh-master-btn" style="background: #f1f5f9; color: #475569;">
                    <span class="dashicons dashicons-update"></span> Refresh
                </button>
            </div>
        </div>

        <div class="dc-card" style="overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
            <table class="dc-table" id="dc-master-queue-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Patient Name</th>
                        <th>Chamber</th>
                        <th>Booking Time</th>
                        <th>Schedule</th>
                        <th style="text-align: center;">Payment</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody id="dc-master-queue-body">
                    <tr>
                        <td colspan="8" style="padding: 60px; text-align: center; color: #94a3b8;">
                            <span class="dashicons dashicons-update spin" style="font-size: 30px; width: 30px; height: 30px; margin-bottom: 10px; display: inline-block;"></span>
                            <p>Loading all appointments...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include DC_PLUGIN_DIR . 'templates/modals/create-session.php';
include DC_PLUGIN_DIR . 'templates/modals/add-to-queue.php';
include DC_PLUGIN_DIR . 'templates/modals/collect-fee.php';
?>

<style>
.dc-btn-icon {
    background: none;
    border: none;
    padding: 5px;
    cursor: pointer;
    color: #9ca3af;
}
.dc-btn-icon:hover {
    color: #1f2937;
}
</style>
