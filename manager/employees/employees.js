const state = {
    employees: [],
    filter: ''
};

// pagination & filters
state.page = 1;
state.pageSize = 10;
state.filters = {
    role: '',
    department: '',
    status: ''
};

const THEME_KEY = 'inbill-theme';

const elements = {
    search: document.getElementById('employeeSearch'),
    tableBody: document.getElementById('employeesTableBody'),
    modal: document.getElementById('employeeModal'),
    form: document.getElementById('employeeForm'),
    modalTitle: document.getElementById('employeeModalTitle'),
    openBtn: document.getElementById('openAddEmployeeModal'),
    closeBtn: document.getElementById('closeEmployeeModal'),
    cancelBtn: document.getElementById('cancelEmployeeModal'),
    refreshBtn: document.getElementById('refreshEmployees'),
    toastContainer: document.getElementById('toastContainer'),
    themeBtn: document.getElementById('themeBtn'),
    notificationBtn: document.getElementById('notificationBtn'),
    notificationPanel: document.getElementById('employeeNotificationPanel')
};

// pagination controls and filters (populated on init)
elements.rowsPerPage = document.getElementById('rowsPerPage');
elements.prevPage = document.getElementById('prevPage');
elements.nextPage = document.getElementById('nextPage');
elements.pageButtons = document.getElementById('pageButtons');
elements.recordsCount = document.querySelector('.records-count');
elements.roleFilter = document.getElementById('roleFilter');
elements.departmentFilter = document.getElementById('departmentFilter');
elements.statusFilter = document.getElementById('statusFilter');
elements.resetFilters = document.getElementById('resetFilters');

function init() {
    bindEvents();
    initializeTheme();
    initializeNotifications();
    loadEmployees();
}

function bindEvents() {
    elements.openBtn?.addEventListener('click', () => openModal());
    elements.closeBtn?.addEventListener('click', closeModal);
    elements.cancelBtn?.addEventListener('click', closeModal);
    elements.refreshBtn?.addEventListener('click', () => loadEmployees(true));
    elements.search?.addEventListener('input', (event) => {
        state.filter = event.target.value.toLowerCase();
        state.page = 1;
        renderEmployees();
    });
    elements.rowsPerPage?.addEventListener('change', (e) => {
        state.pageSize = Number(e.target.value) || 10;
        state.page = 1;
        renderEmployees();
    });
    elements.prevPage?.addEventListener('click', () => {
        if (state.page > 1) { state.page--; renderEmployees(); }
    });
    elements.nextPage?.addEventListener('click', () => {
        state.page++; renderEmployees();
    });
    elements.roleFilter?.addEventListener('change', (e) => { state.filters.role = e.target.value; state.page = 1; renderEmployees(); });
    elements.departmentFilter?.addEventListener('change', (e) => { state.filters.department = e.target.value; state.page = 1; renderEmployees(); });
    elements.statusFilter?.addEventListener('change', (e) => { state.filters.status = e.target.value; state.page = 1; renderEmployees(); });
    elements.resetFilters?.addEventListener('click', () => { elements.search.value = ''; state.filter = ''; elements.roleFilter.value = ''; elements.departmentFilter.value = ''; elements.statusFilter.value = ''; state.filters = {role:'',department:'',status:''}; state.page = 1; renderEmployees(); });
    elements.form?.addEventListener('submit', handleFormSubmit);
    document.addEventListener('click', (event) => {
        const editButton = event.target.closest('.edit-employee');
        if (editButton) {
            const employeeId = editButton.dataset.id;
            const employee = state.employees.find(item => String(item.employee_id) === String(employeeId));
            if (employee) openModal(employee);
            return;
        }

        const viewButton = event.target.closest('.view-employee');
        if (viewButton) {
            const employeeId = viewButton.dataset.id;
            const employee = state.employees.find(item => String(item.employee_id) === String(employeeId));
            if (employee) {
                // quick view modal
                openModal(employee);
            }
            return;
        }

        const deleteButton = event.target.closest('.delete-employee');
        if (deleteButton) {
            const employeeId = deleteButton.dataset.id;
            deleteEmployee(employeeId);
            return;
        }

        const attendanceButton = event.target.closest('.attendance-employee');
        if (attendanceButton) {
            const employeeId = attendanceButton.dataset.id;
            // navigate to manager/attendance with employee filter (preserve existing behavior)
            window.location.href = `../attendance/attendance.php?employee_id=${employeeId}`;
            return;
        }

        const resetPassButton = event.target.closest('.resetpass-employee');
        if (resetPassButton) {
            const employeeId = resetPassButton.dataset.id;
            if (!confirm('Reset password for this employee?')) return;
            try {
                const formData = new FormData();
                formData.append('employee_id', employeeId);
                fetch('../../backend/employees/reset_password.php', { method: 'POST', body: formData })
                    .then(r => r.json())
                    .then(res => showToastMessage(res.message || 'Password reset', res.success ? 'success' : 'error'))
                    .catch(() => showToastMessage('Unable to reset password', 'error'));
            } catch (e) {
                showToastMessage('Unable to reset password', 'error');
            }
            return;
        }
    });
}

function generateDummyEmployees(n = 10) {
    const first = ['Amit','Ravi','Suresh','Priya','Anjali','Karan','Meera','Prathap','Raj','Nisha'];
    const last = ['Sharma','Kumar','Patel','Singh','Iyer','Baskaran','Reddy','Das','Nair','Khan'];
    const roles = ['Cashier','Manager','Supervisor','Stock Clerk','Accountant','HR'];
    const depts = ['Sales','Inventory','Accounts','HR','Support'];
    const status = ['Active','Inactive','On Leave','Probation'];
    const arr = [];
    for (let i = 0; i < n; i++) {
        const full = `${first[i % first.length]} ${last[i % last.length]}`;
        arr.push({
            employee_id: 1000 + i,
            full_name: full,
            email: `${full.replace(/\s+/g,'').toLowerCase()}@example.com`,
            phone: `98${Math.floor(10000000 + Math.random()*90000000)}`,
            department: depts[i % depts.length],
            role: roles[i % roles.length],
            salary: (20000 + i*1500).toFixed(2),
            joining_date: `202${1 + (i%3)}-0${(i%9)+1}-0${(i%9)+1}`,
            status: status[i % status.length],
            address: 'No. 12, Sample Road, City'
        });
    }
    return arr;
}

function initializeTheme() {
    if (!elements.themeBtn) return;

    const savedTheme = localStorage.getItem(THEME_KEY);
    applyTheme(savedTheme === 'dark');

    elements.themeBtn.addEventListener('click', () => {
        applyTheme(document.body.classList.toggle('dark-mode'));
        localStorage.setItem(THEME_KEY, document.body.classList.contains('dark-mode') ? 'dark' : 'light');
    });

    elements.themeBtn.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            elements.themeBtn.click();
        }
    });
}

function applyTheme(isDark) {
    document.body.classList.toggle('dark-mode', isDark);
    if (!elements.themeBtn) return;
    elements.themeBtn.textContent = isDark ? 'light_mode' : 'dark_mode';
    elements.themeBtn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
}

function initializeNotifications() {
    if (!elements.notificationBtn || !elements.notificationPanel) return;

    elements.notificationBtn.addEventListener('click', (event) => {
        event.stopPropagation();
        elements.notificationPanel.classList.toggle('show');
        renderNotifications();
    });

    elements.notificationBtn.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            elements.notificationBtn.click();
        }
    });

    document.addEventListener('click', (event) => {
        const clickedInsidePanel = elements.notificationPanel.contains(event.target);
        const clickedButton = elements.notificationBtn.contains(event.target);
        if (!clickedInsidePanel && !clickedButton) {
            elements.notificationPanel.classList.remove('show');
        }
    });
}

function renderNotifications() {
    if (!elements.notificationPanel) return;

    const body = elements.notificationPanel.querySelector('.ib-notification-panel-body');
    if (!body) return;

    body.innerHTML = `
        <div class="ib-notification-item">
            <strong>Employee updates</strong>
            <span>Any new staff changes are synced instantly.</span>
        </div>
        <div class="ib-notification-item">
            <strong>Attendance reminder</strong>
            <span>Keep attendance records current for payroll review.</span>
        </div>
    `;
}

async function loadEmployees(showToast = false) {
    const previousTableHtml = elements.tableBody ? elements.tableBody.innerHTML : '';
    try {
        if (elements.tableBody) {
            elements.tableBody.innerHTML = '<tr><td colspan="11"><div class="ib-empty-state"><span class="material-icons">sync</span><h3>Loading employees...</h3></div></td></tr>';
        }
        const response = await fetch('../../backend/employees/get_employees.php');
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || 'Unable to load employees.');
        state.employees = result.data || [];
        // if backend has no employees, populate with dummy records so UI never appears empty
        if (!state.employees.length) {
            state.employees = generateDummyEmployees(10);
        }
        populateFilters();
        renderEmployees();
        if (showToast) showToastMessage('Employees refreshed', 'success');
    } catch (error) {
        if (elements.tableBody && previousTableHtml.trim()) {
            elements.tableBody.innerHTML = previousTableHtml;
        } else if (elements.tableBody) {
            elements.tableBody.innerHTML = '<tr><td colspan="11"><div class="ib-empty-state"><span class="material-icons">error_outline</span><h3>Unable to load employees</h3><p>' + error.message + '</p></div></td></tr>';
        }
    }
}

function populateFilters() {
    if (!elements.roleFilter || !elements.departmentFilter) return;
    const roles = new Set();
    const depts = new Set();
    state.employees.forEach(e => { if (e.role) roles.add(e.role); if (e.department) depts.add(e.department); });
    elements.roleFilter.innerHTML = '<option value="">All Roles</option>' + Array.from(roles).map(r => `<option value="${escapeHtml(r)}">${escapeHtml(r)}</option>`).join('');
    elements.departmentFilter.innerHTML = '<option value="">All Departments</option>' + Array.from(depts).map(d => `<option value="${escapeHtml(d)}">${escapeHtml(d)}</option>`).join('');
}

function renderEmployees() {
    // Apply search and filter criteria
    const filtered = state.employees.filter((employee) => {
        const haystack = `${employee.full_name || ''} ${employee.role || ''} ${employee.phone || ''} ${employee.email || ''} ${employee.department || ''}`.toLowerCase();
        if (!haystack.includes(state.filter)) return false;
        if (state.filters.role && String(employee.role) !== String(state.filters.role)) return false;
        if (state.filters.department && String(employee.department) !== String(state.filters.department)) return false;
        if (state.filters.status && String(employee.status) !== String(state.filters.status)) return false;
        return true;
    });

    // Pagination
    const total = filtered.length;
    const pageSize = state.pageSize || 10;
    const pageCount = Math.max(1, Math.ceil(total / pageSize));
    if (state.page > pageCount) state.page = pageCount;
    if (state.page < 1) state.page = 1;
    const start = (state.page - 1) * pageSize;
    const end = start + pageSize;
    const pageItems = filtered.slice(start, end);

    if (!pageItems.length) {
        elements.tableBody.innerHTML = '<tr><td colspan="11"><div class="ib-empty-state"><span class="material-icons">people_outline</span><h3>No matching employees</h3><p>Try a different name or role.</p></div></td></tr>';
        renderPagination(pageCount);
        if (elements.recordsCount) elements.recordsCount.innerHTML = `Showing <strong>0</strong> records`;
        return;
    }

    elements.tableBody.innerHTML = pageItems.map((employee) => `
        <tr>
            <td>${escapeHtml(employee.employee_id || '')}</td>
            <td>
                <div class="ib-employee-cell">
                    <div class="ib-avatar">${escapeHtml((employee.full_name || 'E').charAt(0))}</div>
                </div>
            </td>
            <td>
                <strong>${escapeHtml(employee.full_name || 'Employee')}</strong>
                <div class="muted">#${escapeHtml(employee.employee_id || '')}</div>
            </td>
            <td>${escapeHtml(employee.email || '-')}</td>
            <td>${escapeHtml(employee.phone || '-')}</td>
            <td>${escapeHtml(employee.department || '-')}</td>
            <td>${escapeHtml(employee.role || '-')}</td>
            <td>${escapeHtml(employee.joining_date || '-')}</td>
            <td>₹${Number(employee.salary || 0).toFixed(2)}</td>
            <td><span class="ib-status-badge ${escapeHtml((employee.status || 'Active').toLowerCase())}">${escapeHtml(employee.status || 'Active')}</span></td>
            <td>
                <div class="ib-action-group">
                    <button type="button" class="ib-icon-btn view-employee" data-id="${employee.employee_id}" title="View"><i class="fa fa-eye"></i></button>
                    <button type="button" class="ib-icon-btn edit-employee" data-id="${employee.employee_id}" title="Edit"><i class="fa fa-edit"></i></button>
                    <button type="button" class="ib-icon-btn attendance-employee" data-id="${employee.employee_id}" title="Attendance"><i class="fa fa-calendar-check"></i></button>
                    <button type="button" class="ib-icon-btn resetpass-employee" data-id="${employee.employee_id}" title="Reset Password"><i class="fa fa-key"></i></button>
                    <button type="button" class="ib-icon-btn delete-employee" data-id="${employee.employee_id}" title="Delete"><i class="fa fa-trash"></i></button>
                </div>
            </td>
        </tr>
    `).join('');

    // update record count and pagination
    if (elements.recordsCount) elements.recordsCount.innerHTML = `Showing <strong>${total}</strong> records`;
    renderPagination(pageCount);
}

function renderPagination(pageCount) {
    if (!elements.pageButtons) return;
    elements.pageButtons.innerHTML = '';
    const maxButtons = 7;
    let start = Math.max(1, state.page - Math.floor(maxButtons/2));
    let end = Math.min(pageCount, start + maxButtons - 1);
    if (end - start < maxButtons - 1) start = Math.max(1, end - maxButtons + 1);
    for (let p = start; p <= end; p++) {
        const btn = document.createElement('button');
        btn.className = 'page-btn' + (p === state.page ? ' active' : '');
        btn.textContent = p;
        btn.addEventListener('click', () => { state.page = p; renderEmployees(); });
        elements.pageButtons.appendChild(btn);
    }
    // enable/disable prev/next
    if (elements.prevPage) elements.prevPage.disabled = (state.page <= 1);
    if (elements.nextPage) elements.nextPage.disabled = (state.page >= pageCount);
}

function openModal(employee = null) {
    elements.form.reset();
    document.getElementById('employeeId').value = '';
    elements.modalTitle.textContent = employee ? 'Edit Employee' : 'Add Employee';
    if (employee) {
        document.getElementById('employeeId').value = employee.employee_id || '';
        document.getElementById('full_name').value = employee.full_name || '';
        document.getElementById('role').value = employee.role || '';
        document.getElementById('phone').value = employee.phone || '';
        document.getElementById('email').value = employee.email || '';
        document.getElementById('joining_date').value = employee.joining_date || '';
        document.getElementById('salary').value = employee.salary || '';
        document.getElementById('status').value = employee.status || 'Active';
        document.getElementById('address').value = employee.address || '';
        // populate username if available from backend; leave password blank for security
        if (document.getElementById('username')) {
            document.getElementById('username').value = employee.username || '';
        }
        if (document.getElementById('password')) {
            document.getElementById('password').value = '';
        }
    }
    elements.modal.classList.add('active');
}

function closeModal() {
    elements.modal.classList.remove('active');
    elements.form.reset();
}

async function handleFormSubmit(event) {
    event.preventDefault();
    const formData = new FormData(elements.form);
    const endpoint = formData.get('employee_id') ? '../../backend/employees/edit_employee.php' : '../../backend/employees/add_employee.php';

    try {
        const response = await fetch(endpoint, {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || 'Unable to save employee.');
        showToastMessage(result.message || 'Employee saved', 'success');
        closeModal();
        loadEmployees();
    } catch (error) {
        showToastMessage(error.message, 'error');
    }
}

async function deleteEmployee(employeeId) {
    if (!confirm('Delete this employee?')) return;

    try {
        const formData = new FormData();
        formData.append('employee_id', employeeId);
        const response = await fetch('../../backend/employees/delete_employee.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || 'Unable to delete employee.');
        showToastMessage(result.message || 'Employee deleted', 'success');
        loadEmployees();
    } catch (error) {
        showToastMessage(error.message, 'error');
    }
}

function showToastMessage(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `ib-toast ${type}`;
    toast.textContent = message;
    elements.toastContainer.appendChild(toast);
    setTimeout(() => toast.remove(), 3200);
}

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
