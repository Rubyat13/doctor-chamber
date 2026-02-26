<!-- Add Patient Modal (Image 2) -->
<div id="dc-patient-modal" class="dc-modal-overlay">
    <div class="dc-modal">
        <div class="dc-modal-header">
            <div>
                <h2 id="dc-patient-modal-title">Add New Patient</h2>
                <div class="dc-modal-sub">Enter the patient's details. Name, phone, age and gender are required.</div>
            </div>
            <button class="dc-close-modal">&times;</button>
        </div>
        <form id="dc-patient-form">
            <input type="hidden" name="id" id="dc-patient-id">
            <div class="dc-modal-body">
                <div class="dc-form-row">
                    <div class="dc-form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" placeholder="Patient's full name" required>
                    </div>
                    <div class="dc-form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" placeholder="01XXXXXXXXX" required>
                    </div>
                </div>
                <div class="dc-form-row">
                    <div class="dc-form-group">
                        <label>Age *</label>
                        <input type="number" name="age" placeholder="Age in years" required>
                    </div>
                    <div class="dc-form-group">
                        <label>Gender *</label>
                        <select name="gender" required>
                            <option value="">Select gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="dc-form-group">
                    <label>Blood Group</label>
                    <select name="blood_group">
                        <option value="">Select blood group</option>
                        <option value="A+">A+</option>
                        <option value="B+">B+</option>
                        <option value="O+">O+</option>
                        <option value="AB+">AB+</option>
                    </select>
                </div>
                <div class="dc-form-group full">
                    <label>Address</label>
                    <textarea name="address" rows="3" placeholder="Patient's address (optional)"></textarea>
                </div>
            </div>
            <div class="dc-modal-footer">
                <button type="button" class="dc-btn dc-btn-outline dc-close-modal">Cancel</button>
                <button type="submit" class="dc-btn dc-btn-primary">Add Patient</button>
            </div>
        </form>
    </div>
</div>
