<div class="dc-modal-overlay" id="dc-collect-fee-modal">
    <div class="dc-modal-content" style="max-width: 480px; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); border: none;">
        <div class="dc-modal-header" style="background: #eff6ff; border-radius: 20px 20px 0 0; padding: 25px; border-bottom: 2px solid #dbeafe;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="background: #3b82f6; color: #fff; width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.5);">
                    <span class="dashicons dashicons-money-alt" style="font-size: 24px; width: 24px; height: 24px;"></span>
                </div>
                <div>
                    <h2 id="dc-fee-modal-title" style="margin: 0; font-size: 1.25rem; font-weight: 800; color: #1e3a8a;">Collect Consulting Fee</h2>
                    <p style="margin: 3px 0 0; font-size: 0.875rem; color: #60a5fa; font-weight: 500;">Secure payment registration</p>
                </div>
            </div>
            <button class="dc-modal-close" onclick="closeModal()" style="font-size: 28px; color: #3b82f6; opacity: 0.6;">&times;</button>
        </div>
        
        <form id="dc-collect-fee-form" style="padding: 0;">
            <div class="dc-modal-body" style="padding: 25px;">
                <input type="hidden" name="patient_id" id="dc-fee-patient-id">
                <input type="hidden" name="appointment_id" id="dc-fee-appointment-id">
                
                <div class="dc-form-group" style="margin-bottom: 20px;">
                    <label style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700; display: block; margin-bottom: 8px;">Patient Name</label>
                    <div style="position: relative;">
                        <input type="text" id="dc-fee-patient-name" readonly style="background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 15px; width: 100%; color: #1e293b; font-weight: 600; cursor: default;">
                        <span class="dashicons dashicons-admin-users" style="position: absolute; right: 15px; top: 12px; color: #cbd5e1;"></span>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="dc-form-group">
                        <label style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700; display: block; margin-bottom: 8px;">Amount (BDT)</label>
                        <div style="position: relative;">
                            <input type="number" name="amount" value="500" step="0.01" required 
                                style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 15px; width: 100%; font-size: 1.1rem; font-weight: 700; color: #0f172a; transition: border-color 0.2s;">
                            <span style="position: absolute; left: 15px; top: 13px; color: #94a3b8; font-weight: 600; display:none;">৳</span>
                        </div>
                    </div>

                    <div class="dc-form-group">
                        <label style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700; display: block; margin-bottom: 8px;">Payment Method</label>
                        <select name="method" style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 15px; width: 100%; height: auto; appearance: none; background: #fff url('data:image/svg+xml;charset=utf-8,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22/></svg>') no-repeat right 12px center; background-size: 20px; font-weight: 600;">
                            <option value="Cash">💵 Cash</option>
                            <option value="bKash">📱 bKash</option>
                            <option value="Nagad">📱 Nagad</option>
                            <option value="Card">💳 Card</option>
                        </select>
                    </div>
                </div>

                <div class="dc-form-group">
                    <label style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700; display: block; margin-bottom: 8px;">Notes (Optional)</label>
                    <textarea name="description" placeholder="e.g. Regular checkup fee collected" 
                        style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 15px; width: 100%; min-height: 80px; transition: border-color 0.2s;"></textarea>
                </div>
            </div>

            <div class="dc-modal-footer" style="padding: 20px 25px; background: #f8fafc; border-radius: 0 0 20px 20px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: flex-end; gap: 12px;">
                <button type="button" class="dc-btn" onclick="closeModal()" 
                    style="background: transparent; border: none; color: #64748b; font-weight: 600; padding: 10px 20px;">Cancel</button>
                <button type="submit" class="dc-btn dc-btn-primary" 
                    style="background: #3b82f6; border: none; padding: 12px 28px; border-radius: 12px; font-weight: 700; box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3); transition: transform 0.2s, box-shadow 0.2s;">
                    Save Payment
                </button>
            </div>
        </form>
    </div>
</div>

<style>
#dc-collect-fee-form input:focus, 
#dc-collect-fee-form select:focus, 
#dc-collect-fee-form textarea:focus {
    border-color: #3b82f6 !important;
    outline: none;
    background-color: #fff !important;
}

#dc-collect-fee-form .dc-btn-primary:active {
    transform: translateY(1px);
    box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
}
</style>
