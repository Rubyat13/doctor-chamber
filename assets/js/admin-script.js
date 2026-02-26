jQuery(document).ready(function ($) {
    // Modal Logic
    function openModal(modalId) {
        $(modalId).css('display', 'flex');
    }

    function closeModal() {
        $('.dc-modal-overlay').hide();
    }

    // Patient Management
    $('#dc-add-patient-btn, #dc-add-patient-top').on('click', function (e) {
        e.preventDefault();
        $('#dc-patient-form')[0].reset();
        $('#dc-patient-id').val('');
        $('#dc-patient-modal-title').text('Add New Patient');
        openModal('#dc-patient-modal');
    });

    $(document).on('click', '.dc-edit-patient', function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        $('#dc-patient-form')[0].reset();
        $('#dc-patient-id').val(id);
        $('#dc-patient-modal-title').text('Edit Patient');

        $.get(dc_ajax.ajax_url, {
            action: 'dc_get_patient',
            id: id,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                const p = response.data;
                $('input[name="full_name"]').val(p.full_name);
                $('input[name="phone"]').val(p.phone);
                $('input[name="age"]').val(p.age);
                $('select[name="gender"]').val(p.gender);
                $('select[name="blood_group"]').val(p.blood_group);
                $('textarea[name="address"]').val(p.address);
                openModal('#dc-patient-modal');
            } else {
                alert(response.data.message);
            }
        });
    });

    $(document).on('click', '.dc-delete-patient', function (e) {
        e.preventDefault();
        if (!confirm('Are you sure you want to delete this patient? This action cannot be undone.')) {
            return;
        }

        const id = $(this).data('id');
        const $row = $(this).closest('tr');

        $.post(dc_ajax.ajax_url, {
            action: 'dc_delete_patient',
            id: id,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                $row.fadeOut(300, function () { $(this).remove(); });
            } else {
                alert(response.data.message);
            }
        });
    });

    $('#dc-patient-form').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const id = $('#dc-patient-id').val();
        const action = id ? 'dc_update_patient' : 'dc_add_patient';
        const $submitBtn = $(this).find('button[type="submit"]');

        $submitBtn.prop('disabled', true).text(id ? 'Updating...' : 'Adding...');

        $.post(dc_ajax.ajax_url, formData + '&action=' + action + '&nonce=' + dc_ajax.nonce, function (response) {
            if (response.success) {
                alert(response.data.message);
                closeModal();
                location.reload();
            } else {
                alert(response.data.message);
                $submitBtn.prop('disabled', false).text(id ? 'Update Patient' : 'Add Patient');
            }
        });
    });

    // Session Management
    let now = new Date();
    let currentQueueDate = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');

    function loadSessions(date) {
        $.get(dc_ajax.ajax_url, {
            action: 'dc_get_sessions',
            date: date,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                const sessions = response.data;
                const $container = $('#dc-sessions-list-container');
                const $headerDate = $('.dc-section-header p');
                const $dateDisplay = $('.dc-btn-icon').parent().find('div');

                $headerDate.text(new Date(date).toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' }));
                $dateDisplay.html('<span class="dashicons dashicons-calendar-alt"></span> ' + (date === new Date().toISOString().split('T')[0] ? 'Today' : date));

                if (sessions.length > 0) {
                    let html = '<div class="dc-sessions-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; padding: 20px;">';
                    sessions.forEach(s => {
                        html += `
                            <div class="dc-session-card dc-card" data-id="${s.id}" style="cursor:pointer; border: 1px solid #e2e8f0;">
                                <div class="dc-card-content" style="padding: 15px;">
                                    <div style="font-weight: 700; color: #1e293b; margin-bottom: 5px;">${s.chamber_name}</div>
                                    <div style="font-size: 13px; color: #64748b;">
                                        <span class="dashicons dashicons-clock" style="font-size: 14px; width: 14px; height: 14px;"></span> 
                                        ${s.start_time} - ${s.end_time}
                                    </div>
                                    <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                                        <div style="display: flex; gap: 8px; align-items: center;">
                                            <span class="dc-badge ${s.status === 'scheduled' ? 'waiting' : 'complete'}" style="text-transform: capitalize;">${s.status}</span>
                                            <span style="font-size: 11px; color: #94a3b8;">Max: ${s.max_patients || 0}</span>
                                        </div>
                                        <button class="dc-btn-icon dc-delete-session" data-id="${s.id}" title="Delete Session" style="color: #ef4444; padding: 2px;">
                                            <span class="dashicons dashicons-trash" style="font-size: 16px; width: 16px; height: 16px;"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    $container.html(html);
                } else {
                    $container.html(`
                        <div class="dc-card-content" style="padding: 40px; text-align: center;">
                            <div class="dc-empty-state">
                                <div class="icon" style="margin-bottom: 15px;">
                                    <span class="dashicons dashicons-calendar-alt" style="font-size: 48px; width: 48px; height: 48px; color: #9ca3af;"></span>
                                </div>
                                <h3 style="font-size: 18px; font-weight: 700;">No sessions for this date</h3>
                                <p style="color: #6b7280; margin-bottom: 25px;">Create a session to start managing your queue</p>
                                <button class="dc-btn dc-btn-primary" id="dc-create-session-empty" style="padding: 10px 24px;">
                                    <span class="dashicons dashicons-plus"></span> Create Session
                                </button>
                            </div>
                        </div>
                    `);
                }
            }
        });
    }

    function loadSessionPatients(sessionId) {
        $.get(dc_ajax.ajax_url, {
            action: 'dc_get_session_patients',
            session_id: sessionId,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                const patients = response.data;
                const $container = $('#dc-queue-list-container');

                // Update Stats
                const completed = patients.filter(p => p.status === 'completed').length;
                const waiting = patients.filter(p => p.status === 'waiting').length;
                $('.dc-stat-card:contains("Completed") .value').text(completed);
                $('.dc-stat-card:contains("Waiting") .value').text(waiting);

                const current = patients.find(p => p.status === 'ongoing')?.serial_number || '—';
                $('.dc-stat-card:contains("Current") .value').text(current);

                if (patients.length > 0) {
                    let html = `
                        <div class="dc-table-responsive" style="padding: 10px;">
                            <table class="dc-table" id="dc-queue-table">
                                <thead>
                                    <tr>
                                        <th>Serial</th>
                                        <th>Patient</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Payment</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    patients.forEach(p => {
                        html += `
                            <tr data-id="${p.id}" data-patient-id="${p.patient_id}" data-name="${p.full_name}">
                                <td><input type="number" class="dc-queue-serial-edit" value="${p.serial_number}" style="width: 60px; padding: 4px; border-radius: 6px; border: 1px solid #e2e8f0;"></td>
                                <td style="font-weight: 600;">${p.full_name}</td>
                                <td style="color: #64748b;">${p.phone}</td>
                                <td><span class="dc-badge ${p.status}">${p.status}</span></td>
                                <td>
                                    ${p.transaction_id ?
                                '<span class="dc-badge complete" style="background:#dcfce7; color:#166534; border:none;"><span class="dashicons dashicons-yes-alt" style="font-size:14px; width:14px; height:14px;"></span> Paid</span>' :
                                '<button class="dc-btn dc-btn-primary dc-collect-fee-btn" style="padding: 2px 8px; font-size: 11px; background:#3b82f6; border:none;">Collect Fee</button>'
                            }
                                </td>
                                <td>
                                    <button class="dc-btn-icon dc-start-patient" title="Start Consultation"><span class="dashicons dashicons-controls-play"></span></button>
                                    <button class="dc-btn-icon dc-complete-patient" title="Mark Completed"><span class="dashicons dashicons-yes-alt"></span></button>
                                    <button class="dc-btn-icon dc-delete-appointment" title="Remove from Queue" style="color: #ef4444;"><span class="dashicons dashicons-trash"></span></button>
                                </td>
                            </tr>
                        `;
                    });
                    html += '</tbody></table></div>';
                    $container.html(html);
                } else {
                    $container.html(`
                        <div class="dc-card-content" style="padding: 60px; text-align: center;">
                            <div class="dc-empty-state">
                                <div class="icon" style="margin-bottom: 20px;">
                                   <span class="dashicons dashicons-groups" style="font-size: 48px; width: 48px; height: 48px; color: #9ca3af;"></span>
                                </div>
                                <h3 style="font-size: 20px; font-weight: 700;">No patients booked yet</h3>
                                <p style="color: #6b7280;">Patients will appear here once they book an appointment.</p>
                            </div>
                        </div>
                    `);
                }
            }
        });
    }

    $(document).on('click', '.dc-session-card', function () {
        $('.dc-session-card').css('border-color', '#e2e8f0').css('background', '#fff');
        $(this).css('border-color', '#10b981').css('background', '#f0fdf4');
        const sessionId = $(this).data('id');
        $(this).attr('id', 'dc-active-session'); // Temporarily mark to find it again
        loadSessionPatients(sessionId);
    });

    $(document).on('click', '#dc-show-visitor-btn', function (e) {
        e.preventDefault();
        const activeSessionId = $('.dc-session-card[style*="background: rgb(240, 253, 244)"]').data('id');
        if (!activeSessionId) {
            alert('Please select a session card first.');
            return;
        }
        const url = dc_ajax.home_url + '?dc_visitor_queue=1&session_id=' + activeSessionId;
        window.open(url, '_blank', 'width=1200,height=800,menubar=no,status=no,titlebar=no');
    });

    $(document).on('click', '.dc-start-patient', function () {
        const id = $(this).closest('tr').data('id');
        updateAppointmentStatus(id, 'ongoing');
    });

    $(document).on('click', '.dc-complete-patient', function () {
        const id = $(this).closest('tr').data('id');
        updateAppointmentStatus(id, 'completed');
    });

    function updateAppointmentStatus(id, status) {
        $.post(dc_ajax.ajax_url, {
            action: 'dc_update_appointment_status',
            id: id,
            status: status,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                const activeSessionId = $('.dc-session-card[style*="background: rgb(240, 253, 244)"]').data('id');
                if (activeSessionId) loadSessionPatients(activeSessionId);

                // Refresh Master Table automatically
                if (typeof loadAllAppointments === 'function') {
                    loadAllAppointments();
                }
            } else {
                alert(response.data.message || 'Failed to update status');
            }
        });
    }

    if ($('#dc-queue-page-marker').length) {
        loadSessions(currentQueueDate);
    }

    $(document).on('click', '.dc-btn-icon:has(.dashicons-arrow-left-alt2)', function () {
        let d = new Date(currentQueueDate);
        d.setDate(d.getDate() - 1);
        currentQueueDate = d.toISOString().split('T')[0];
        loadSessions(currentQueueDate);
    });

    $(document).on('click', '.dc-btn-icon:has(.dashicons-arrow-right-alt2)', function () {
        let d = new Date(currentQueueDate);
        d.setDate(d.getDate() + 1);
        currentQueueDate = d.toISOString().split('T')[0];
        loadSessions(currentQueueDate);
    });

    $('#dc-new-session-top, #dc-create-session-empty').on('click', function (e) {
        e.preventDefault();
        $('#dc-session-form')[0].reset();

        // Initialize Flatpickr if not already or refresh it
        const fp = flatpickr("#dc-session-dates", {
            mode: "multiple",
            dateFormat: "Y-m-d",
            defaultDate: currentQueueDate,
            minDate: "today"
        });

        openModal('#dc-session-modal');
    });

    $('#dc-session-form').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const $btn = $('#dc-session-modal button[type="submit"]');

        $btn.prop('disabled', true).text('Creating...');

        $.post(dc_ajax.ajax_url, formData + '&action=dc_save_session&nonce=' + dc_ajax.nonce, function (response) {
            if (response.success) {
                alert(response.data.message);
                closeModal();
                loadSessions(currentQueueDate);
            } else {
                alert(response.data.message);
            }
            $btn.prop('disabled', false).text('Create');
        });
    });

    $(document).on('click', '.dc-delete-session', function (e) {
        e.stopPropagation(); // Prevent triggering the session card click
        const id = $(this).data('id');
        if (!confirm('Are you sure you want to delete this session? All associated appointments will also be removed.')) {
            return;
        }

        $.post(dc_ajax.ajax_url, {
            action: 'dc_delete_session',
            id: id,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                loadSessions(currentQueueDate);
                $('#dc-queue-list-container').html(`
                    <div class="dc-card-content" style="padding: 60px; text-align: center;">
                        <div class="dc-empty-state">
                            <div class="icon" style="margin-bottom: 20px;">
                               <span class="dashicons dashicons-calendar" style="font-size: 48px; width: 48px; height: 48px; color: #9ca3af;"></span>
                            </div>
                            <h3 style="font-size: 20px; font-weight: 700;">Select a Session</h3>
                            <p style="color: #6b7280;">Tap on a session above to start managing your queue</p>
                        </div>
                    </div>
                `);
            } else {
                alert(response.data.message || 'Failed to delete session');
            }
        });
    });

    // Add Patient to Queue
    $('#dc-add-patient-btn, .dc-btn-outline:contains("Add Existing")').on('click', function (e) {
        e.preventDefault();
        const activeSessionId = $('.dc-session-card[style*="background: rgb(240, 253, 244)"]').data('id');
        if (!activeSessionId) {
            alert('Please select a session card first.');
            return;
        }

        $('#dc-queue-session-id').val(activeSessionId);
        $('#dc-add-to-queue-form')[0].reset();
        $('#dc-queue-selected-name').hide();

        const isExisting = $(this).text().includes('Existing');
        $('.dc-tab-btn').removeClass('active');
        $(`.dc-tab-btn[data-tab="${isExisting ? 'existing' : 'new'}"]`).addClass('active');
        $('#dc-queue-is-new').val(isExisting ? '0' : '1');
        $('#dc-queue-new-fields').toggle(!isExisting);
        $('#dc-queue-existing-fields').toggle(isExisting);

        openModal('#dc-add-to-queue-modal');
    });

    $('.dc-tab-btn').on('click', function () {
        $('.dc-tab-btn').removeClass('active');
        $(this).addClass('active');
        const tab = $(this).data('tab');
        $('#dc-queue-is-new').val(tab === 'new' ? '1' : '0');
        $('#dc-queue-new-fields').toggle(tab === 'new');
        $('#dc-queue-existing-fields').toggle(tab === 'existing');
    });

    $('#dc-queue-patient-search').on('keyup', function () {
        const query = $(this).val();
        if (query.length < 2) {
            $('#dc-queue-search-results').hide();
            return;
        }

        $.get(dc_ajax.ajax_url, {
            action: 'dc_search_patients',
            query: query,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success && response.data.length > 0) {
                let html = '';
                response.data.forEach(p => {
                    html += `<div class="dc-search-item" data-id="${p.id}" data-name="${p.full_name}">${p.full_name} (${p.phone})</div>`;
                });
                $('#dc-queue-search-results').html(html).show();
            } else {
                $('#dc-queue-search-results').hide();
            }
        });
    });

    $(document).on('click', '.dc-search-item', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        $('#dc-queue-patient-id').val(id);
        $('#dc-queue-selected-name').show().find('strong').text(name);
        $('#dc-queue-search-results').hide();
        $('#dc-queue-patient-search').val('');
    });

    $('#dc-add-to-queue-form').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const $btn = $(this).closest('.dc-modal').find('button[type="submit"]');

        $btn.prop('disabled', true).text('Adding...');

        $.post(dc_ajax.ajax_url, formData + '&action=dc_add_to_queue&nonce=' + dc_ajax.nonce, function (response) {
            if (response.success) {
                closeModal();
                const activeSessionId = $('#dc-queue-session-id').val();
                loadSessionPatients(activeSessionId);
            } else {
                alert(response.data.message || 'Failed to add to queue');
            }
            $btn.prop('disabled', false).text('Add to Queue');
        });
    });

    $(document).on('click', '.dc-delete-appointment', function () {
        if (!confirm('Remove this patient from queue?')) return;
        const id = $(this).closest('tr').data('id');
        $.post(dc_ajax.ajax_url, {
            action: 'dc_delete_appointment',
            id: id,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                const activeSessionId = $('.dc-session-card[style*="background: rgb(240, 253, 244)"]').data('id');
                loadSessionPatients(activeSessionId);
            }
        });
    });

    // Fee Collection logic
    $(document).on('click', '.dc-collect-fee-btn', function () {
        const tr = $(this).closest('tr');
        const appointmentId = tr.data('id');
        const patientId = tr.data('patient-id');
        const patientName = tr.data('name');

        $('#dc-fee-appointment-id').val(appointmentId);
        $('#dc-fee-patient-id').val(patientId);
        $('#dc-fee-patient-name').val(patientName);

        openModal('#dc-collect-fee-modal');
    });

    $('#dc-collect-fee-form').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const $btn = $(this).find('button[type="submit"]');

        $btn.prop('disabled', true).text('Saving...');

        $.post(dc_ajax.ajax_url, formData + '&action=dc_collect_consulting_fee&nonce=' + dc_ajax.nonce, function (response) {
            if (response.success) {
                closeModal();
                const activeSessionId = $('.dc-session-card[style*="background: rgb(240, 253, 244)"]').data('id');
                if (activeSessionId) loadSessionPatients(activeSessionId);
            } else {
                alert(response.data.message || 'Failed to collect fee');
            }
            $btn.prop('disabled', false).text('Save Payment');
        });
    });

    $(document).on('change', '.dc-queue-serial-edit', function () {
        const id = $(this).closest('tr').data('id');
        const serial = $(this).val();
        $.post(dc_ajax.ajax_url, {
            action: 'dc_update_appointment_serial',
            id: id,
            serial: serial,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                const activeSessionId = $('.dc-session-card[style*="background: rgb(240, 253, 244)"]').data('id');
                loadSessionPatients(activeSessionId);
            }
        });
    });

    // Chamber Management
    $('#dc-add-chamber-btn, #dc-add-chamber-card-btn').on('click', function (e) {
        e.preventDefault();
        $('#dc-chamber-id-input').val('');
        $('#dc-chamber-form')[0].reset();
        $('#dc-chamber-modal-title').text('Add New Chamber');
        $('#dc-staff-items').empty();
        openModal('#dc-chamber-modal');
    });

    $(document).on('click', '.dc-edit-chamber', function (e) {
        e.preventDefault();
        const chamber = $(this).data('chamber');
        $('#dc-chamber-id-input').val(chamber.id);
        $('input[name="chamber_name"]').val(chamber.name);
        $('textarea[name="chamber_address"]').val(chamber.address);
        $('input[name="chamber_phone"]').val(chamber.phone);
        $('#dc-chamber-modal-title').text('Edit Chamber');
        openModal('#dc-chamber-modal');

        $.get(dc_ajax.ajax_url, {
            action: 'dc_get_chamber_staff',
            chamber_id: chamber.id,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success && response.data.length > 0) {
                $('#staff-assignment .dc-empty-state').hide();
                $('#dc-staff-items').empty();
                response.data.forEach(staff => {
                    const staffHtml = `
                        <li class="dc-staff-item">
                            <input type="hidden" name="existing_staff[]" value="${staff.id}">
                            <div>
                                <div class="name">${staff.full_name}</div>
                                <div class="role">${staff.role}</div>
                            </div>
                        </li>
                    `;
                    $('#dc-staff-items').append(staffHtml);
                });
            }
        });
    });

    $('#dc-chamber-form').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        $.post(dc_ajax.ajax_url, formData + '&action=dc_save_chamber&nonce=' + dc_ajax.nonce, function (response) {
            if (response.success) {
                alert(response.data.message);
                location.reload();
            } else {
                alert(response.data.message);
            }
        });
    });

    // Staff Assignments Tooling
    $(document).on('click', '.dc-tabs button', function () {
        const tabId = $(this).data('tab');
        $(this).siblings().removeClass('active');
        $(this).addClass('active');
        $('.dc-tab-content').hide();
        $('#' + tabId).show();
    });

    $('#dc-add-staff-entry').on('click', function () {
        const name = $('#new-staff-name').val();
        const role = $('#new-staff-role').val();
        const email = $('#new-staff-email').val();
        const password = $('#new-staff-password').val();

        if (!name || !email) {
            alert('Please enter at least name and email.');
            return;
        }

        const staffHtml = `
            <li class="dc-staff-item">
                <input type="hidden" name="staff[]" value='${JSON.stringify({ name, role, email, password })}'>
                <div>
                    <div class="name">${name}</div>
                    <div class="role">${role}</div>
                </div>
                <button type="button" class="dc-remove-staff" style="background:none; border:none; color:#ef4444; cursor:pointer;">&times;</button>
            </li>
        `;
        $('#dc-staff-items').append(staffHtml);
        $('#staff-assignment .dc-empty-state').hide();
        $('#new-staff-name, #new-staff-email, #new-staff-password').val('');
    });

    $(document).on('click', '.dc-remove-staff', function () {
        $(this).closest('li').remove();
        if ($('#dc-staff-items li').length === 0) {
            $('#staff-assignment .dc-empty-state').show();
        }
    });

    // Prescription Management
    $('#dc-create-prescription-btn').on('click', function (e) {
        e.preventDefault();
        $('#dc-prescription-form')[0].reset();
        $('#dc-selected-patient-id').val('');
        $('#dc-is-new-patient').val('0');
        $('#dc-new-patient-fields').hide();
        $('#dc-existing-patient-search').show();
        $('#dc-toggle-new-patient').html('<span class="dashicons dashicons-plus" style="font-size: 14px; width: 14px; height: 14px;"></span> New Patient?');
        $('#dc-medicines-container .dc-medicine-row:not(:first)').remove();
        openModal('#dc-prescription-modal');
    });

    $('#dc-toggle-new-patient').on('click', function () {
        const isNew = $('#dc-is-new-patient').val() === '1';
        if (isNew) {
            $('#dc-is-new-patient').val('0');
            $('#dc-new-patient-fields').hide();
            $('#dc-existing-patient-search').show();
            $(this).html('<span class="dashicons dashicons-plus" style="font-size: 14px; width: 14px; height: 14px;"></span> New Patient?');
        } else {
            $('#dc-is-new-patient').val('1');
            $('#dc-new-patient-fields').show();
            $('#dc-existing-patient-search').hide();
            $(this).html('<span class="dashicons dashicons-search" style="font-size: 14px; width: 14px; height: 14px;"></span> Existing Patient?');
        }
    });

    let medicineCount = 1;
    $('#dc-add-medicine-row').on('click', function () {
        const row = `
            <div class="dc-medicine-row" style="display: grid; grid-template-columns: 2fr 1fr 1fr 40px; gap: 15px; margin-bottom: 12px;">
                <input type="text" name="medicines[${medicineCount}][name]" placeholder="e.g. Napa Extend" style="border-radius: 8px; border-color: #d1d5db;">
                <input type="text" name="medicines[${medicineCount}][dosage]" placeholder="e.g. 1+0+1" style="border-radius: 8px; border-color: #d1d5db;">
                <input type="text" name="medicines[${medicineCount}][duration]" placeholder="e.g. 7 Days" style="border-radius: 8px; border-color: #d1d5db;">
                <button type="button" class="dc-remove-medicine" style="color: #94a3b8;"><span class="dashicons dashicons-trash"></span></button>
            </div>
        `;
        $('#dc-medicines-container').append(row);
        medicineCount++;
    });

    $(document).on('click', '.dc-remove-medicine', function () {
        if ($('#dc-medicines-container .dc-medicine-row').length > 1) {
            $(this).closest('.dc-medicine-row').remove();
        } else {
            $(this).closest('.dc-medicine-row').find('input').val('');
        }
    });

    let searchTimeout;
    $('#dc-patient-search').on('input', function () {
        const term = $(this).val();
        clearTimeout(searchTimeout);
        if (term.length < 2) {
            $('#dc-patient-results').hide();
            return;
        }

        searchTimeout = setTimeout(() => {
            $.get(dc_ajax.ajax_url, {
                action: 'dc_search_patients_for_prescription',
                term: term,
                nonce: dc_ajax.nonce
            }, function (response) {
                if (response.success && response.data.length > 0) {
                    let html = '';
                    response.data.forEach(patient => {
                        html += `<div class="dc-patient-result-item" data-id="${patient.id}" data-name="${patient.full_name}" data-phone="${patient.phone}">
                            <div class="name">${patient.full_name}</div>
                            <div class="phone">${patient.phone}</div>
                        </div>`;
                    });
                    $('#dc-patient-results').html(html).show();
                } else {
                    $('#dc-patient-results').html('<div style="padding:15px; font-size:13px; color:#64748b; text-align:center;">No patients found</div>').show();
                }
            });
        }, 300);
    });

    $(document).on('click', '.dc-patient-result-item', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const phone = $(this).data('phone');
        $('#dc-patient-search').val(name + ' (' + phone + ')');
        $('#dc-selected-patient-id').val(id);
        $('#dc-patient-results').hide();
    });

    $('#dc-prescription-form').on('submit', function (e) {
        e.preventDefault();
        const isNew = $('#dc-is-new-patient').val() === '1';
        if (!isNew && !$('#dc-selected-patient-id').val()) {
            alert('Please select a patient from the list or add a new one.');
            return;
        }
        const formData = $(this).serialize();
        const $submitBtn = $(this).closest('.dc-modal').find('button[type="submit"]');
        $submitBtn.prop('disabled', true).text('Saving...');
        $.post(dc_ajax.ajax_url, formData + '&action=dc_save_prescription&nonce=' + dc_ajax.nonce, function (response) {
            if (response.success) {
                alert(response.data.message);
                location.reload();
            } else {
                alert(response.data.message);
                $submitBtn.prop('disabled', false).html('<span class="dashicons dashicons-printer" style="margin-right: 5px;"></span> Save & Finalize');
            }
        });
    });

    // Prescription List Actions
    $('#dc-create-prescription-btn-empty').on('click', function (e) {
        e.preventDefault();
        $('#dc-create-prescription-btn').trigger('click');
    });

    $('#dc-prescription-search-input').on('keyup', function () {
        const value = $(this).val().toLowerCase();
        $("#dc-prescriptions-table tbody tr").filter(function () {
            $(this).toggle($(this).find('td:nth-child(2)').text().toLowerCase().indexOf(value) > -1)
        });
    });

    $(document).on('click', '.dc-delete-prescription', function (e) {
        e.preventDefault();
        if (!confirm('Are you sure you want to delete this prescription? This cannot be undone.')) {
            return;
        }

        const id = $(this).data('id');
        const $row = $(this).closest('tr');

        $.post(dc_ajax.ajax_url, {
            action: 'dc_delete_prescription',
            id: id,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                $row.fadeOut(300, function () { $(this).remove(); });
            } else {
                alert(response.data.message);
            }
        });
    });

    $(document).on('click', '.dc-view-prescription', function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        const url = dc_ajax.ajax_url + '?action=dc_print_prescription&id=' + id + '&nonce=' + dc_ajax.nonce;
        window.open(url, '_blank');
    });

    // Finance Management
    if ($('#dc-finance-start-date').length) {
        flatpickr('#dc-finance-start-date', { dateFormat: "Y-m-d" });
        flatpickr('#dc-finance-end-date', { dateFormat: "Y-m-d" });
    }

    $('#dc-export-csv-btn').on('click', function () {
        const startDate = $('#dc-finance-start-date').val();
        const endDate = $('#dc-finance-end-date').val();
        const search = $('#dc-finance-search').val();
        const url = `${dc_ajax.ajax_url}?action=dc_export_transactions&nonce=${dc_ajax.nonce}&start_date=${startDate}&end_date=${endDate}&search=${search}`;
        window.location.href = url;
    });

    $('#dc-add-transaction-btn, #dc-add-transaction-finance, #dc-add-transaction-link').on('click', function (e) {
        e.preventDefault();
        openModal('#dc-transaction-modal');
    });

    $('#dc-transaction-form').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const $btn = $(this).find('button[type="submit"]');

        $btn.prop('disabled', true).text('Saving...');

        $.post(dc_ajax.ajax_url, formData + '&action=dc_save_manual_transaction&nonce=' + dc_ajax.nonce, function (response) {
            if (response.success) {
                alert(response.data.message);
                location.reload();
            } else {
                alert(response.data.message || 'Failed to save transaction');
                $btn.prop('disabled', false).text('Add Transaction');
            }
        });
    });

    $(document).on('click', '.dc-payment-method', function () {
        $('.dc-payment-method').removeClass('active');
        $(this).addClass('active');
        $('#dc-transaction-method').val($(this).data('value'));
    });

    // Patient search for transactions
    let patientSearchTimeout;
    $('#dc-transaction-patient-search').on('input', function () {
        clearTimeout(patientSearchTimeout);
        const term = $(this).val();
        const $results = $('#dc-patient-search-results');

        if (term.length < 2) {
            $results.hide();
            $('#dc-transaction-patient-id').val('');
            return;
        }

        patientSearchTimeout = setTimeout(() => {
            $.get(dc_ajax.ajax_url, {
                action: 'dc_search_patients',
                term: term,
                nonce: dc_ajax.nonce
            }, function (response) {
                if (response.success && response.data.length > 0) {
                    let html = '';
                    response.data.forEach(p => {
                        html += `
                            <div class="dc-search-item" data-id="${p.id}" data-name="${p.full_name}" style="padding: 10px; cursor: pointer; border-bottom: 1px solid #f1f5f9; hover: background: #f8fafc;">
                                <div style="font-weight: 600; color: #1e293b;">${p.full_name}</div>
                                <div style="font-size: 12px; color: #64748b;">${p.phone}</div>
                            </div>
                        `;
                    });
                    $results.html(html).show();
                } else {
                    $results.html('<div style="padding: 10px; color: #64748b; font-size: 13px;">No patients found</div>').show();
                }
            });
        }, 300);
    });

    $(document).on('click', '.dc-search-item', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        $('#dc-transaction-patient-id').val(id);
        $('#dc-transaction-patient-search').val(name);
        $('#dc-patient-search-results').hide();
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.dc-form-group').length) {
            $('#dc-patient-search-results').hide();
        }
    });

    $(document).on('click', '.dc-type-toggle button', function () {
        $('.dc-type-toggle button').removeClass('active');
        $(this).addClass('active');
        $('#dc-transaction-type').val($(this).data('type'));
    });

    // Common UI Logic
    $('.dc-close-modal, .dc-modal-overlay').on('click', function (e) {
        if (e.target === this || $(e.target).hasClass('dc-close-modal')) {
            closeModal();
        }
    });

    // Patient History View
    $(document).on('click', '.dc-view-patient', function (e) {
        e.preventDefault();
        const patientId = $(this).data('id');
        const patientName = $(this).closest('tr').find('div:first').text();

        $('#dc-history-patient-name').text(patientName);
        $('#dc-prescription-history-list').html(`
            <div style="padding: 40px; text-align: center; color: #64748b;">
                <span class="dashicons dashicons-update spin" style="font-size: 30px; width: 30px; height: 30px; margin-bottom: 10px; display: inline-block;"></span>
                <p>Loading prescription history...</p>
            </div>
        `);
        openModal('#dc-patient-prescriptions-modal');

        $.get(dc_ajax.ajax_url, {
            action: 'dc_get_patient_prescriptions',
            patient_id: patientId,
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                if (response.data.length === 0) {
                    $('#dc-prescription-history-list').html(`
                        <div style="padding: 60px; text-align: center;">
                            <div style="background: #f1f5f9; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                                <span class="dashicons dashicons-id-alt" style="font-size: 30px; width: 30px; height: 30px; color: #94a3b8;"></span>
                            </div>
                            <h3 style="margin-bottom: 5px;">No History Found</h3>
                            <p style="color: #64748b;">This patient has no recorded prescriptions yet.</p>
                        </div>
                    `);
                } else {
                    let html = '';
                    response.data.forEach(p => {
                        html += `
                            <div class="dc-history-item">
                                <div class="dc-history-info">
                                    <div class="dc-history-date">${p.formatted_date}</div>
                                    <div class="dc-history-diagnosis">${p.diagnosis || 'No diagnosis recorded'}</div>
                                    <div class="dc-history-meta">
                                        <span><span class="dashicons dashicons-admin-home"></span> ${p.chamber_name || 'Direct Clinic'}</span>
                                        <span><span class="dashicons dashicons-visibility"></span> ${p.medicines ? p.medicines.length : 0} Medicines</span>
                                    </div>
                                </div>
                                <div class="dc-history-actions">
                                    <button class="dc-btn dc-btn-outline dc-print-history-btn" data-id="${p.id}" style="padding: 6px 12px; font-size: 13px;">
                                        <span class="dashicons dashicons-printer" style="font-size: 16px; margin-right: 4px;"></span> Print
                                    </button>
                                </div>
                            </div>
                        `;
                    });
                    $('#dc-prescription-history-list').html(html);
                }
            } else {
                $('#dc-prescription-history-list').html(`<div style="padding:20px; color:#ef4444; text-align:center;">${response.data.message || 'Failed to load history'}</div>`);
            }
        });
    });

    // Master Appointment Table Logic
    function loadAllAppointments() {
        const $body = $('#dc-master-queue-body');
        if (!$body.length) return;

        $.get(dc_ajax.ajax_url, {
            action: 'dc_get_all_appointments',
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                window.dc_all_appointments = response.data; // Store for searching
                renderMasterTable(response.data);
            } else {
                $body.html(`<tr><td colspan="8" style="text-align:center; padding:30px; color:#ef4444;">Failed to load appointments</td></tr>`);
            }
        });
    }

    function renderMasterTable(appointments) {
        const $body = $('#dc-master-queue-body');
        if (appointments.length === 0) {
            $body.html('<tr><td colspan="8" style="padding: 60px; text-align: center; color: #94a3b8;"><p>No bookings found yet.</p></td></tr>');
            return;
        }

        let html = '';
        appointments.forEach(a => {
            const paymentBadge = a.payment_status === 'Paid' ?
                '<span class="dc-badge complete" style="background:#dcfce7; color:#166534; border:none; padding: 4px 10px;">Paid</span>' :
                '<span class="dc-badge waiting" style="background:#fee2e2; color:#991b1b; border:none; padding: 4px 10px;">Unpaid</span>';

            const isVisited = (a.status === 'visited' || a.status === 'completed');
            const statusBadge = isVisited ?
                '<span class="dc-badge complete" style="padding: 4px 12px; display: inline-flex; align-items: center; gap: 5px;"><span class="dashicons dashicons-yes-alt" style="font-size: 16px; width: 16px; height: 16px;"></span> Visited</span>' :
                '<span class="dc-badge waiting" style="padding: 4px 10px;">Upcoming</span>';

            html += `
                <tr data-id="${a.id}">
                    <td style="font-weight: 700; color: #64748b;">#${a.serial_number}</td>
                    <td>
                        <div style="font-weight: 700; color: #1e293b;">${a.patient_name}</div>
                        <div style="font-size: 12px; color: #64748b;">${a.patient_phone}</div>
                    </td>
                    <td><span class="dc-badge" style="background:#f1f5f9; color:#475569; border:none;">${a.chamber_name}</span></td>
                    <td>
                        <div style="font-size: 13px;">${a.booking_time}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">${a.formatted_date} (${a.day_name})</div>
                        <div style="font-size: 12px; color: #64748b;">Slot: ${a.formatted_time}</div>
                    </td>
                    <td style="text-align: center;">${paymentBadge}</td>
                    <td style="text-align: center;">${statusBadge}</td>
                    <td style="text-align: right;">
                        <div style="display: flex; gap: 5px; justify-content: flex-end;">
                            <button class="dc-btn dc-edit-master-btn" data-id="${a.id}" title="Edit" style="padding: 5px; min-width: 32px; background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b;">
                                <span class="dashicons dashicons-edit" style="font-size: 16px;"></span>
                            </button>
                            ${!isVisited ? `
                            <button class="dc-btn dc-mark-visited-btn" data-id="${a.id}" title="Mark Visited" style="padding: 5px; min-width: 32px; background: #f8fafc; border: 1px solid #e2e8f0; color: #10b981;">
                                <span class="dashicons dashicons-yes-alt" style="font-size: 16px;"></span>
                            </button>
                            ` : ''}
                            <button class="dc-btn dc-delete-appointment" data-id="${a.id}" title="Delete" style="padding: 5px; min-width: 32px; background: #fef2f2; border: 1px solid #fee2e2; color: #ef4444;">
                                <span class="dashicons dashicons-trash" style="font-size: 16px;"></span>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });
        $body.html(html);
    }

    // Search Master Table
    $('#dc-master-search').on('input', function () {
        if (!window.dc_all_appointments) return;
        const term = $(this).val().toLowerCase();
        const filtered = window.dc_all_appointments.filter(a =>
            a.patient_name.toLowerCase().includes(term) ||
            a.patient_phone.includes(term) ||
            a.chamber_name.toLowerCase().includes(term)
        );
        renderMasterTable(filtered);
    });

    // Refresh Master Table
    $('#dc-refresh-master-btn').on('click', function () {
        const $btn = $(this);
        $btn.addClass('disabled').html('<span class="dashicons dashicons-update spin"></span> Refreshing...');
        loadAllAppointments();
        setTimeout(() => {
            $btn.removeClass('disabled').html('<span class="dashicons dashicons-update"></span> Refresh');
        }, 1000);
    });

    // Mark as Visited from Master Table
    $(document).on('click', '.dc-mark-visited-btn', function () {
        const id = $(this).data('id');
        const $btn = $(this);

        $btn.prop('disabled', true).html('<span class="dashicons dashicons-update spin"></span>');

        $.post(dc_ajax.ajax_url, {
            action: 'dc_update_appointment_status',
            id: id,
            status: 'visited',
            nonce: dc_ajax.nonce
        }, function (response) {
            if (response.success) {
                loadAllAppointments();
                if (typeof loadSessionPatients === 'function' && window.dc_current_session_id) {
                    loadSessionPatients(window.dc_current_session_id);
                }
            } else {
                alert(response.data.message);
                $btn.prop('disabled', false).html('<span class="dashicons dashicons-yes-alt"></span>');
            }
        });
    });

    // Edit from Master Table (Reuse existing patient edit or appointment edit if exists)
    $(document).on('click', '.dc-edit-master-btn', function () {
        // Find patient ID associated with this appointment
        // We'll need to modify the AJAX response to include patient_id or use another lookup
        const id = $(this).data('id');
        const appt = window.dc_all_appointments.find(a => a.id == id);
        if (appt && appt.patient_id) {
            $('.dc-edit-patient[data-id="' + appt.patient_id + '"]').first().trigger('click');
        } else {
            alert('Edit feature for this item will be detailed soon.');
        }
    });

    // Initial load if on queue page
    if ($('#dc-queue-page-marker').length) {
        loadAllAppointments();
    }
});
