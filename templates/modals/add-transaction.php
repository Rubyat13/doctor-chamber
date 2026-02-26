<!-- Add Transaction Modal (Image 9) -->
<div id="dc-transaction-modal" class="dc-modal-overlay">
    <div class="dc-modal">
        <div class="dc-modal-header">
            <div>
                <h2>Add Transaction</h2>
                <div class="dc-modal-sub">Record income or expense</div>
            </div>
            <button class="dc-close-modal">&times;</button>
        </div>
        <form id="dc-transaction-form">
            <div class="dc-modal-body">
                <div class="dc-type-toggle">
                    <button type="button" class="active" data-type="income">
                        <span class="dashicons dashicons-arrow-up-alt"></span> Income
                    </button>
                    <button type="button" data-type="expense">
                        <span class="dashicons dashicons-arrow-down-alt"></span> Expense
                    </button>
                </div>
                <input type="hidden" name="type" id="dc-transaction-type" value="income">

                <div class="dc-form-group">
                    <label>Amount (৳)</label>
                    <input type="number" name="amount" value="0" step="0.01" required>
                </div>

                <div class="dc-form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="">Select category</option>
                        <option value="Consultation Fee">Consultation Fee</option>
                        <option value="Procedure">Procedure/Surgery</option>
                        <option value="Medicine">Medicine Sales</option>
                        <option value="Rent">Office Rent</option>
                        <option value="Utility">Utility Bills</option>
                        <option value="Salary">Staff Salary</option>
                        <option value="Equipment">Medical Equipment</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="dc-form-group">
                    <label>Payment Method</label>
                    <input type="hidden" name="method" id="dc-transaction-method" value="Cash">
                    <div class="dc-payment-methods">
                        <div class="dc-payment-method active" data-value="Cash"><span class="dashicons dashicons-money"></span> Cash</div>
                        <div class="dc-payment-method" data-value="bKash">bkash</div>
                        <div class="dc-payment-method" data-value="Nagad">Nagad</div>
                        <div class="dc-payment-method" data-value="Card">Card</div>
                        <div class="dc-payment-method" data-value="Due">Due</div>
                    </div>
                </div>

                <div class="dc-form-group" style="position: relative;">
                    <label>Patient (Optional)</label>
                    <input type="hidden" name="patient_id" id="dc-transaction-patient-id">
                    <input type="text" name="patient_name_search" id="dc-transaction-patient-search" placeholder="Search by name or phone..." autocomplete="off">
                    <div id="dc-patient-search-results" class="dc-search-results" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); z-index: 100; max-height: 200px; overflow-y: auto;"></div>
                </div>

                <div class="dc-form-group">
                    <label>Date</label>
                    <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="dc-form-group">
                    <label>Description (Optional)</label>
                    <textarea name="description" rows="2" placeholder="Add a note..."></textarea>
                </div>
            </div>
            <div class="dc-modal-footer">
                <button type="button" class="dc-btn dc-btn-outline dc-close-modal">Cancel</button>
                <button type="submit" class="dc-btn dc-btn-primary">Add Transaction</button>
            </div>
        </form>
    </div>
</div>
