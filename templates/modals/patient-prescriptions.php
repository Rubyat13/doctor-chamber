<!-- Patient Prescription History Modal -->
<div id="dc-patient-prescriptions-modal" class="dc-modal-overlay">
    <div class="dc-modal" style="width: 800px; max-width: 95%;">
        <div class="dc-modal-header">
            <div>
                <h2>Prescription History</h2>
                <div class="dc-modal-sub" id="dc-history-patient-name">Patient Name</div>
            </div>
            <button class="dc-close-modal">&times;</button>
        </div>
        <div class="dc-modal-body" style="padding: 0;">
            <div id="dc-prescription-history-list" style="max-height: 500px; overflow-y: auto;">
                <!-- History items will be loaded here -->
                <div style="padding: 40px; text-align: center; color: #64748b;">
                    <span class="dashicons dashicons-update spin" style="font-size: 30px; width: 30px; height: 30px; margin-bottom: 10px; display: inline-block;"></span>
                    <p>Loading prescription history...</p>
                </div>
            </div>
        </div>
        <div class="dc-modal-footer">
            <button type="button" class="dc-btn dc-btn-outline dc-close-modal">Close</button>
        </div>
    </div>
</div>

<style>
.dc-history-item {
    padding: 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    transition: background 0.2s;
}
.dc-history-item:hover {
    background: #f8fafc;
}
.dc-history-item:last-child {
    border-bottom: none;
}
.dc-history-info {
    flex: 1;
}
.dc-history-date {
    font-weight: 700;
    color: #1e293b;
    font-size: 15px;
    margin-bottom: 4px;
}
.dc-history-diagnosis {
    color: #64748b;
    font-size: 13px;
    margin-bottom: 8px;
}
.dc-history-meta {
    display: flex;
    gap: 15px;
    font-size: 12px;
    color: #94a3b8;
}
.dc-history-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}
.dc-history-actions {
    display: flex;
    gap: 10px;
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.spin {
    animation: spin 1s linear infinite;
}
</style>
