/* ============================================================
   InBill - Attendance Management JavaScript
============================================================ */

const state = {
    attendanceRecords: [],
    employees: [],
    filter: '',
    dateFilter: new Date().toISOString().split('T')[0],
    statusFilter: '',
    page: 1,
    pageSize: 10,
    editingAttendanceId: null
};

const THEME_KEY = 'inbill-theme';

const elements = {
    search: document.getElementById('attendanceSearch'),
    tableBody: document.getElementById('attendanceTableBody'),
    modal: document.getElementById('attendanceModal'),
    form: document.getElementById('attendanceForm'),
    modalTitle: document.getElementById('attendanceModalTitle'),
    openBtn: document.getElementById('openMarkAttendanceModal'),
    closeBtn: document.getElementById('closeAttendanceModal'),
    cancelBtn: document.getElementById('cancelAttendanceModal'),
    refreshBtn: document.getElementById('refreshAttendance'),
    exportBtn: document.getElementById('exportAttendance'),
    toastContainer: document.getElementById('toastContainer'),
    themeBtn: document.getElementById('themeBtn'),
    notificationBtn: document.getElementById('notificationBtn'),
    notificationPanel: document.getElementById('attendanceNotificationPanel'),
    dateFilter: document.getElementById('dateFilter'),
    statusFilter: document.getElementById('statusFilter'),
    resetFilters: document.getElementById('resetFilters'),
    employeeSelect: document.getElementById('employeeSelect'),
    attendanceDate: document.getElementById('attendanceDate'),
    checkIn: document.getElementById('checkIn'),
    checkOut: document.getElementById('checkOut'),
    attendanceStatus: document.getElementById('attendanceStatus'),
    rowsPerPage: document.getElementById('rowsPerPage'),
    prevPage: document.getElementById('prevPage'),
    nextPage: document.getElementById('nextPage'),
    pageButtons: document.getElementById('pageButtons'),
    recordsCount: document.querySelector('.records-count')
};

function init() {
    bindEvents();
    initializeTheme();
    initializeNotifications();
    loadAttendance();
    loadEmployees();
}

function bindEvents() {
    // Modal buttons
    elements.openBtn?.addEventListener('click', () => openModal());
    elements.closeBtn?.addEventListener('click', closeModal);
    elements.cancelBtn?.addEventListener('click', closeModal);
    
    // Refresh button
    elements.refreshBtn?.addEventListener('click', () => loadAttendance(true));
    
    // Export button
    elements.exportBtn?.addEventListener('click', exportToCSV);
    
    // Search
    elements.search?.addEventListener('input', (event) => {
        state.filter = event.target.value.toLowerCase();
        state.page = 1;
        renderAttendance();
    });
    
    // Date filter
    elements.dateFilter?.addEventListener('change', (event) => {
        state.dateFilter = event.target.value;
        state.page = 1;
        renderAttendance();
    });
    
    // Status filter
    elements.statusFilter?.addEventListener('change', (event) => {
        state.statusFilter = event.target.value;
        state.page = 1;
        renderAttendance();
    });
    
    // Reset filters
    elements.resetFilters?.addEventListener('click', () => {
        elements.search.value = '';
        elements.dateFilter.value = new Date().toISOString().split('T')[0];
        elements.statusFilter.value = '';
        state.filter = '';
        state.dateFilter = new Date().toISOString().split('T')[0];
        state.statusFilter = '';
        state.page = 1;
        renderAttendance();
    });
    
    // Pagination
    elements.rowsPerPage?.addEventListener('change', (e) => {
        state.pageSize = Number(e.target.value) || 10;
        state.page = 1;
        renderAttendance();
    });
    
    elements.prevPage?.addEventListener('click', () => {
        if (state.page > 1) { state.page--; renderAttendance(); }
    });
    
    elements.nextPage?.addEventListener('click', () => {
        state.page++; renderAttendance();
    });
    
    // Form submission
    elements.form?.addEventListener('submit', handleFormSubmit);
    
    // Table actions
    document.addEventListener('click', (event) => {
        const editButton = event.target.closest('.edit-attendance');
        if (editButton) {
            const attendanceId = editButton.dataset.id;
            const record = state.attendanceRecords.find(item => String(item.attendance_id) === String(attendanceId));
            if (record) openModal(record);
            return;
        }
        
        const deleteButton = event.target.closest('.delete-attendance');
        if (deleteButton) {
            const attendanceId = deleteButton.dataset.id;
            deleteAttendance(attendanceId);
            return;
        }
    });
}

function initializeTheme() {
    if (!elements.themeBtn) return;
    
    const savedTheme = localStorage.getItem(THEME_KEY);
    applyTheme(savedTheme === 'dark');
    
    elements.themeBtn.addEventListener('click', () => {
        applyTheme(document.body.classList.toggle('dark-mode'));
        localStorage.setItem(THEME_KEY, document.body.classList.contains('dark-mode') ? 'dark' : 'light');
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
    
    const present = state.attendanceRecords.filter(r => r.status === 'Present').length;
    const absent = state.attendanceRecords.filter(r => r.status === 'Absent').length;
    
    body.innerHTML = `
        <div class="ib-notification-item">
            <strong>Attendance updated</strong>
            <span>${present} employees present today</span>
        </div>
        <div class="ib-notification-item">
            <strong>Absences recorded</strong>
            <span>${absent} employees absent today</span>
        </div>
    `;
}

async function loadEmployees() {
    try {
        const response = await fetch('../../backend/employees/get_employees.php');
        const result = await response.json();
        if (response.ok && result.success) {
            state.employees = result.data || [];
            populateEmployeeSelect();
        }
    } catch (error) {
        console.error('Error loading employees:', error);
    }
}

function populateEmployeeSelect() {
    if (!elements.employeeSelect) return;
    
    const currentValue = elements.employeeSelect.value;
    elements.employeeSelect.innerHTML = '<option value="">Select Employee</option>';
    
    state.employees.forEach(emp => {
        const option = document.createElement('option');
        option.value = emp.employee_id;
        option.textContent = `${emp.full_name} (#${emp.employee_id})`;
        elements.employeeSelect.appendChild(option);
    });
    
    if (currentValue) {
        elements.employeeSelect.value = currentValue;
    }
}

async function loadAttendance(showToast = false) {
    const previousTableHtml = elements.tableBody ? elements.tableBody.innerHTML : '';
    try {
        if (elements.tableBody) {
            elements.tableBody.innerHTML = '<tr><td colspan="9"><div class="ib-empty-state"><span class="material-icons">sync</span><h3>Loading attendance...</h3></div></td></tr>';
        }
        
        const response = await fetch('../../backend/attendance/get_attendance.php');
        const result = await response.json();
        
        if (!response.ok || !result.success) throw new Error(result.message || 'Unable to load attendance.');
        
        state.attendanceRecords = result.data || [];
        renderAttendance();
        
        if (showToast) showToastMessage('Attendance refreshed', 'success');
    } catch (error) {
        if (elements.tableBody && previousTableHtml.trim()) {
            elements.tableBody.innerHTML = previousTableHtml;
        } else if (elements.tableBody) {
            elements.tableBody.innerHTML = '<tr><td colspan="9"><div class="ib-empty-state"><span class="material-icons">error_outline</span><h3>Unable to load attendance</h3><p>' + error.message + '</p></div></td></tr>';
        }
        console.error('Error:', error);
    }
}

function renderAttendance() {
    if (!elements.tableBody) return;
    
    // Filter records
    let filtered = state.attendanceRecords.filter(record => {
        const matchesSearch = !state.filter || 
            record.full_name.toLowerCase().includes(state.filter) ||
            String(record.employee_id).includes(state.filter);
        
        const matchesDate = !state.dateFilter || 
            record.attendance_date === state.dateFilter;
        
        const matchesStatus = !state.statusFilter || 
            record.status === state.statusFilter;
        
        return matchesSearch && matchesDate && matchesStatus;
    });
    
    // Pagination
    const totalPages = Math.max(1, Math.ceil(filtered.length / state.pageSize));
    if (state.page > totalPages) state.page = totalPages;
    
    const start = (state.page - 1) * state.pageSize;
    const paginated = filtered.slice(start, start + state.pageSize);
    
    // Update records count
    if (elements.recordsCount) {
        elements.recordsCount.innerHTML = `Showing <strong>${paginated.length}</strong> of <strong>${filtered.length}</strong> records`;
    }
    
    // Render rows
    if (paginated.length === 0) {
        elements.tableBody.innerHTML = '<tr><td colspan="9"><div class="ib-empty-state"><i class="fa fa-clipboard fa-3x"></i><h3>No records found</h3><p>No attendance records match your filters.</p></div></td></tr>';
        renderPagination(totalPages);
        return;
    }
    
    elements.tableBody.innerHTML = paginated.map(record => {
        const duration = calculateDuration(record.check_in, record.check_out);
        return `
            <tr>
                <td>${record.attendance_id}</td>
                <td>${record.employee_id}</td>
                <td>
                    <strong>${htmlEscape(record.full_name)}</strong>
                    <div class="muted">${htmlEscape(record.role || '-')}</div>
                </td>
                <td>${htmlEscape(record.attendance_date)}</td>
                <td>${record.check_in ? htmlEscape(record.check_in) : '<span class="muted">-</span>'}</td>
                <td>${record.check_out ? htmlEscape(record.check_out) : '<span class="muted">-</span>'}</td>
                <td><span class="ib-status-badge ${record.status.toLowerCase().replace(/\s+/g, ' ')}">${htmlEscape(record.status)}</span></td>
                <td>${duration}</td>
                <td>
                    <div class="ib-action-group">
                        <button type="button" class="ib-icon-btn edit-attendance" data-id="${record.attendance_id}" title="Edit"><i class="fa fa-edit"></i></button>
                        <button type="button" class="ib-icon-btn delete-attendance" data-id="${record.attendance_id}" title="Delete"><i class="fa fa-trash"></i></button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
    
    renderPagination(totalPages);
}

function renderPagination(totalPages) {
    if (!elements.pageButtons) return;
    
    const maxButtons = 5;
    const startPage = Math.max(1, state.page - Math.floor(maxButtons / 2));
    const endPage = Math.min(totalPages, startPage + maxButtons - 1);
    
    let html = '';
    for (let i = startPage; i <= endPage; i++) {
        html += `<button class="page-btn ${i === state.page ? 'active' : ''}" onclick="goToPage(${i})">${i}</button>`;
    }
    
    elements.pageButtons.innerHTML = html;
    
    if (elements.prevPage) elements.prevPage.disabled = state.page === 1;
    if (elements.nextPage) elements.nextPage.disabled = state.page === totalPages;
}

function goToPage(pageNum) {
    state.page = pageNum;
    renderAttendance();
}

function calculateDuration(checkIn, checkOut) {
    if (!checkIn || !checkOut) return '-';
    
    try {
        const [inHr, inMin] = checkIn.split(':').map(Number);
        const [outHr, outMin] = checkOut.split(':').map(Number);
        
        const inTime = inHr * 60 + inMin;
        const outTime = outHr * 60 + outMin;
        const diffMinutes = outTime - inTime;
        
        if (diffMinutes < 0) return '-';
        
        const hours = Math.floor(diffMinutes / 60);
        const mins = diffMinutes % 60;
        
        return hours > 0 ? `${hours}h ${mins}m` : `${mins}m`;
    } catch (e) {
        return '-';
    }
}

function openModal(record = null) {
    if (!elements.modal) return;
    
    // Reset form
    elements.form?.reset();
    state.editingAttendanceId = null;
    
    if (record) {
        // Edit mode
        state.editingAttendanceId = record.attendance_id;
        elements.modalTitle.textContent = 'Edit Attendance';
        elements.employeeSelect.value = record.employee_id;
        elements.attendanceDate.value = record.attendance_date;
        elements.checkIn.value = record.check_in || '';
        elements.checkOut.value = record.check_out || '';
        elements.attendanceStatus.value = record.status;
        elements.employeeSelect.disabled = true;
        elements.attendanceDate.disabled = true;
    } else {
        // Add mode
        elements.modalTitle.textContent = 'Mark Attendance';
        elements.attendanceDate.value = new Date().toISOString().split('T')[0];
        elements.employeeSelect.disabled = false;
        elements.attendanceDate.disabled = false;
    }
    
    elements.modal.classList.add('active');
}

function closeModal() {
    if (elements.modal) elements.modal.classList.remove('active');
    state.editingAttendanceId = null;
}

async function handleFormSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(elements.form);
    const data = Object.fromEntries(formData);
    
    // Validation
    if (!data.employee_id || !data.attendance_date || !data.status) {
        showToastMessage('Please fill all required fields', 'error');
        return;
    }
    
    try {
        const endpoint = state.editingAttendanceId 
            ? '../../backend/attendance/edit_attendance.php'
            : '../../backend/attendance/mark_attendance.php';
        
        if (state.editingAttendanceId) {
            data.attendance_id = state.editingAttendanceId;
        }
        
        const response = await fetch(endpoint, {
            method: 'POST',
            body: new FormData(elements.form)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToastMessage(result.message || 'Attendance saved successfully', 'success');
            closeModal();
            loadAttendance();
        } else {
            showToastMessage(result.message || 'Unable to save attendance', 'error');
        }
    } catch (error) {
        showToastMessage('Error saving attendance', 'error');
        console.error('Error:', error);
    }
}

async function deleteAttendance(attendanceId) {
    if (!confirm('Are you sure you want to delete this attendance record?')) return;
    
    try {
        const formData = new FormData();
        formData.append('attendance_id', attendanceId);
        
        const response = await fetch('../../backend/attendance/delete_attendance.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToastMessage('Attendance deleted successfully', 'success');
            loadAttendance();
        } else {
            showToastMessage(result.message || 'Unable to delete attendance', 'error');
        }
    } catch (error) {
        showToastMessage('Error deleting attendance', 'error');
        console.error('Error:', error);
    }
}

function exportToCSV() {
    if (state.attendanceRecords.length === 0) {
        showToastMessage('No records to export', 'warning');
        return;
    }
    
    const headers = ['ID', 'Employee ID', 'Name', 'Role', 'Date', 'Check In', 'Check Out', 'Status'];
    const rows = state.attendanceRecords.map(record => [
        record.attendance_id,
        record.employee_id,
        record.full_name,
        record.role,
        record.attendance_date,
        record.check_in || '',
        record.check_out || '',
        record.status
    ]);
    
    const csvContent = [
        headers.join(','),
        ...rows.map(row => row.map(cell => `"${String(cell).replace(/"/g, '""')}"`).join(','))
    ].join('\n');
    
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `attendance-${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    window.URL.revokeObjectURL(url);
    
    showToastMessage('Attendance exported successfully', 'success');
}

function showToastMessage(message, type = 'info') {
    if (!elements.toastContainer) return;
    
    const toast = document.createElement('div');
    toast.className = `ib-toast ${type}`;
    toast.innerHTML = `
        <i class="fa ${getToastIcon(type)}"></i>
        <span>${htmlEscape(message)}</span>
    `;
    
    elements.toastContainer.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease forwards';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function getToastIcon(type) {
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-times-circle',
        warning: 'fa-exclamation-circle',
        info: 'fa-info-circle'
    };
    return icons[type] || icons.info;
}

function htmlEscape(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', init);