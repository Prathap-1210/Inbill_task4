/* ============================================================
   InBill - Reports & Analytics JavaScript
============================================================ */

const state = {
    reportType: 'sales',
    startDate: new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0],
    endDate: new Date().toISOString().split('T')[0],
    charts: {
        sales: null,
        payment: null,
        attendance: null,
        employee: null
    }
};

const THEME_KEY = 'inbill-theme';

const elements = {
    reportTypeSelect: document.getElementById('reportTypeSelect'),
    startDate: document.getElementById('startDate'),
    endDate: document.getElementById('endDate'),
    applyFilters: document.getElementById('applyFilters'),
    refreshReport: document.getElementById('refreshReport'),
    exportReport: document.getElementById('exportReport'),
    printReport: document.getElementById('printReport'),
    themeBtn: document.getElementById('themeBtn'),
    notificationBtn: document.getElementById('notificationBtn'),
    notificationPanel: document.getElementById('notificationPanel'),
    toastContainer: document.getElementById('toastContainer'),
    
    // Sales
    totalBills: document.getElementById('totalBills'),
    totalRevenue: document.getElementById('totalRevenue'),
    averageBill: document.getElementById('averageBill'),
    dailyAverage: document.getElementById('dailyAverage'),
    salesChart: document.getElementById('salesChart'),
    paymentChart: document.getElementById('paymentChart'),
    salesTableBody: document.getElementById('salesTableBody'),
    salesReport: document.getElementById('salesReport'),
    
    // Inventory
    totalProducts: document.getElementById('totalProducts'),
    lowStockProducts: document.getElementById('lowStockProducts'),
    outOfStockProducts: document.getElementById('outOfStockProducts'),
    healthyStock: document.getElementById('healthyStock'),
    inventoryTableBody: document.getElementById('inventoryTableBody'),
    inventoryReport: document.getElementById('inventoryReport'),
    
    // Attendance
    presentCount: document.getElementById('presentCount'),
    absentCount: document.getElementById('absentCount'),
    leaveCount: document.getElementById('leaveCount'),
    attendanceRate: document.getElementById('attendanceRate'),
    attendanceChart: document.getElementById('attendanceChart'),
    attendanceTableBody: document.getElementById('attendanceTableBody'),
    attendanceReport: document.getElementById('attendanceReport'),
    
    // Employees
    totalEmployees: document.getElementById('totalEmployees'),
    activeEmployees: document.getElementById('activeEmployees'),
    inactiveEmployees: document.getElementById('inactiveEmployees'),
    newEmployees: document.getElementById('newEmployees'),
    employeeChart: document.getElementById('employeeChart'),
    employeeTableBody: document.getElementById('employeeTableBody'),
    employeeReport: document.getElementById('employeeReport')
};

function init() {
    bindEvents();
    initializeTheme();
    initializeNotifications();
    loadReportData();
}

function bindEvents() {
    elements.reportTypeSelect?.addEventListener('change', (e) => {
        switchReport(e.target.value);
    });
    
    elements.applyFilters?.addEventListener('click', loadReportData);
    elements.refreshReport?.addEventListener('click', () => loadReportData(true));
    elements.exportReport?.addEventListener('click', exportReport);
    elements.printReport?.addEventListener('click', printReport);
    
    elements.themeBtn?.addEventListener('click', () => {
        const isDark = document.body.classList.toggle('dark-mode');
        applyTheme(isDark);
        localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
    });
    
    elements.notificationBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        elements.notificationPanel.classList.toggle('show');
    });
    
    document.addEventListener('click', (e) => {
        if (!elements.notificationPanel.contains(e.target) && !elements.notificationBtn.contains(e.target)) {
            elements.notificationPanel.classList.remove('show');
        }
    });
}

function initializeTheme() {
    const savedTheme = localStorage.getItem(THEME_KEY);
    const isDark = savedTheme === 'dark';
    applyTheme(isDark);
}

function applyTheme(isDark) {
    document.body.classList.toggle('dark-mode', isDark);
    if (elements.themeBtn) {
        elements.themeBtn.textContent = isDark ? 'light_mode' : 'dark_mode';
    }
}

function initializeNotifications() {
    if (!elements.notificationPanel) return;
    
    const body = elements.notificationPanel.querySelector('.ib-notification-panel-body');
    if (body) {
        body.innerHTML = `
            <div class="ib-notification-item">
                <strong>Reports Updated</strong>
                <span>Analytics refreshed every hour</span>
            </div>
            <div class="ib-notification-item">
                <strong>Export Available</strong>
                <span>Download reports as PDF or CSV</span>
            </div>
        `;
    }
}

function switchReport(reportType) {
    state.reportType = reportType;
    
    // Hide all reports
    document.querySelectorAll('.ib-report-section').forEach(el => {
        el.classList.remove('active');
    });
    
    // Show selected report
    const selectedReport = document.getElementById(reportType + 'Report');
    if (selectedReport) {
        selectedReport.classList.add('active');
    }
    
    loadReportData();
}

async function loadReportData(showToast = false) {
    state.startDate = elements.startDate.value;
    state.endDate = elements.endDate.value;
    
    try {
        switch(state.reportType) {
            case 'sales':
                await loadSalesReport();
                break;
            case 'inventory':
                await loadInventoryReport();
                break;
            case 'attendance':
                await loadAttendanceReport();
                break;
            case 'employees':
                await loadEmployeeReport();
                break;
        }
        
        if (showToast) {
            showToastMessage('Report refreshed successfully', 'success');
        }
    } catch (error) {
        showToastMessage('Error loading report: ' + error.message, 'error');
        console.error('Error:', error);
    }
}

async function loadSalesReport() {
    try {
        const response = await fetch('../../backend/billing/bill_statistics.php');
        const result = await response.json();
        
        if (!result.success) throw new Error(result.message || 'Failed to load sales data');
        
        const data = result.data;
        
        // Update stats
        elements.totalBills.textContent = data.today.bills || 0;
        elements.totalRevenue.textContent = '₹' + formatNumber(data.today.sales || 0);
        elements.averageBill.textContent = '₹' + formatNumber(data.average_bill || 0);
        
        // Calculate daily average
        const days = getDaysBetween(state.startDate, state.endDate);
        const dailyAvg = days > 0 ? (data.today.sales || 0) / days : 0;
        elements.dailyAverage.textContent = '₹' + formatNumber(dailyAvg);
        
        // Render charts
        renderSalesChart(data);
        renderPaymentChart(data.payment_summary);
        renderSalesTable(data);
        
    } catch (error) {
        console.error('Sales report error:', error);
        showToastMessage('Could not load sales data', 'error');
    }
}

async function loadInventoryReport() {
    try {
        const response = await fetch('../../backend/inventory/get_products.php');
        const result = await response.json();
        
        if (!result.success) throw new Error(result.message || 'Failed to load inventory data');
        
        const products = result.data || [];
        
        // Calculate stats
        let lowStock = 0, outOfStock = 0, healthy = 0;
        const lowStockProducts = [];
        
        products.forEach(product => {
            const stock = parseInt(product.stock) || 0;
            const minimum = parseInt(product.minimum_stock) || 0;
            
            if (stock === 0) {
                outOfStock++;
            } else if (stock < minimum) {
                lowStock++;
                lowStockProducts.push(product);
            } else {
                healthy++;
            }
        });
        
        // Update stats
        elements.totalProducts.textContent = products.length;
        elements.lowStockProducts.textContent = lowStock;
        elements.outOfStockProducts.textContent = outOfStock;
        elements.healthyStock.textContent = healthy;
        
        // Render table
        renderInventoryTable(lowStockProducts);
        
    } catch (error) {
        console.error('Inventory report error:', error);
        showToastMessage('Could not load inventory data', 'error');
    }
}

async function loadAttendanceReport() {
    try {
        const response = await fetch('../../backend/attendance/get_attendance.php');
        const result = await response.json();
        
        if (!result.success) throw new Error(result.message || 'Failed to load attendance data');
        
        const records = result.data || [];
        
        // Filter by date range
        const filtered = records.filter(r => r.attendance_date >= state.startDate && r.attendance_date <= state.endDate);
        
        // Calculate stats
        let present = 0, absent = 0, leave = 0;
        const dailySummary = {};
        
        filtered.forEach(record => {
            if (record.status === 'Present') present++;
            else if (record.status === 'Absent') absent++;
            else if (record.status === 'Leave') leave++;
            
            if (!dailySummary[record.attendance_date]) {
                dailySummary[record.attendance_date] = { present: 0, absent: 0, leave: 0, total: 0 };
            }
            
            if (record.status === 'Present') dailySummary[record.attendance_date].present++;
            else if (record.status === 'Absent') dailySummary[record.attendance_date].absent++;
            else if (record.status === 'Leave') dailySummary[record.attendance_date].leave++;
            
            dailySummary[record.attendance_date].total++;
        });
        
        const total = present + absent + leave;
        const rate = total > 0 ? Math.round((present / total) * 100) : 0;
        
        // Update stats
        elements.presentCount.textContent = present;
        elements.absentCount.textContent = absent;
        elements.leaveCount.textContent = leave;
        elements.attendanceRate.textContent = rate + '%';
        
        // Render charts and table
        renderAttendanceChart(present, absent, leave);
        renderAttendanceTable(dailySummary);
        
    } catch (error) {
        console.error('Attendance report error:', error);
        showToastMessage('Could not load attendance data', 'error');
    }
}

async function loadEmployeeReport() {
    try {
        const response = await fetch('../../backend/employees/get_employees.php');
        const result = await response.json();
        
        if (!result.success) throw new Error(result.message || 'Failed to load employee data');
        
        const employees = result.data || [];
        
        // Calculate stats
        let active = 0, inactive = 0, newThisMonth = 0;
        const thisMonth = new Date().toISOString().split('T')[0].substring(0, 7);
        
        employees.forEach(emp => {
            const status = emp.status || 'Active';
            if (status === 'Active') active++;
            else inactive++;
            
            if (emp.joining_date && emp.joining_date.startsWith(thisMonth)) {
                newThisMonth++;
            }
        });
        
        // Update stats
        elements.totalEmployees.textContent = employees.length;
        elements.activeEmployees.textContent = active;
        elements.inactiveEmployees.textContent = inactive;
        elements.newEmployees.textContent = newThisMonth;
        
        // Render charts and table
        renderEmployeeChart(active, inactive);
        renderEmployeeTable(employees);
        
    } catch (error) {
        console.error('Employee report error:', error);
        showToastMessage('Could not load employee data', 'error');
    }
}

function renderSalesChart(data) {
    if (!elements.salesChart) return;
    
    if (state.charts.sales) state.charts.sales.destroy();
    
    state.charts.sales = new Chart(elements.salesChart, {
        type: 'line',
        data: {
            labels: ['Today', 'This Month', 'Overall'],
            datasets: [{
                label: 'Sales Amount (₹)',
                data: [data.today.sales, data.month.sales, data.today.sales],
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#4f46e5',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + formatNumber(value);
                        }
                    }
                }
            }
        }
    });
}

function renderPaymentChart(paymentData) {
    if (!elements.paymentChart) return;
    
    if (state.charts.payment) state.charts.payment.destroy();
    
    const labels = paymentData.map(p => p.payment_method);
    const amounts = paymentData.map(p => parseFloat(p.total_amount) || 0);
    const colors = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
    
    state.charts.payment = new Chart(elements.paymentChart, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: amounts,
                backgroundColor: colors.slice(0, labels.length),
                borderColor: getComputedStyle(document.documentElement).getPropertyValue('--ib-bg-light'),
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 16,
                        font: { size: 12 }
                    }
                }
            }
        }
    });
}

function renderAttendanceChart(present, absent, leave) {
    if (!elements.attendanceChart) return;
    
    if (state.charts.attendance) state.charts.attendance.destroy();
    
    state.charts.attendance = new Chart(elements.attendanceChart, {
        type: 'bar',
        data: {
            labels: ['Present', 'Absent', 'Leave'],
            datasets: [{
                label: 'Employee Count',
                data: [present, absent, leave],
                backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
                borderColor: ['#059669', '#dc2626', '#d97706'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

function renderEmployeeChart(active, inactive) {
    if (!elements.employeeChart) return;
    
    if (state.charts.employee) state.charts.employee.destroy();
    
    state.charts.employee = new Chart(elements.employeeChart, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Inactive'],
            datasets: [{
                data: [active, inactive],
                backgroundColor: ['#10b981', '#ef4444'],
                borderColor: getComputedStyle(document.documentElement).getPropertyValue('--ib-bg-light'),
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 16,
                        font: { size: 12 }
                    }
                }
            }
        }
    });
}

function renderSalesTable(data) {
    if (!elements.salesTableBody) return;
    
    const rows = [
        {
            date: 'Today',
            bills: data.today.bills || 0,
            revenue: data.today.sales || 0,
            average: (data.today.sales || 0) / (data.today.bills || 1)
        },
        {
            date: 'This Month',
            bills: data.month.bills || 0,
            revenue: data.month.sales || 0,
            average: (data.month.sales || 0) / (data.month.bills || 1)
        }
    ];
    
    elements.salesTableBody.innerHTML = rows.map(row => `
        <tr>
            <td>${htmlEscape(row.date)}</td>
            <td>${row.bills}</td>
            <td>₹${formatNumber(row.revenue)}</td>
            <td>₹${formatNumber(row.average)}</td>
        </tr>
    `).join('');
}

function renderInventoryTable(products) {
    if (!elements.inventoryTableBody) return;
    
    if (products.length === 0) {
        elements.inventoryTableBody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 20px;">All products have healthy stock levels</td></tr>';
        return;
    }
    
    elements.inventoryTableBody.innerHTML = products.slice(0, 10).map(product => `
        <tr>
            <td>${htmlEscape(product.product_name)}</td>
            <td><strong>${product.stock}</strong></td>
            <td>${product.minimum_stock}</td>
            <td><span class="ib-status-badge ${parseInt(product.stock) === 0 ? 'inactive' : 'pending'}">
                ${parseInt(product.stock) === 0 ? 'Out of Stock' : 'Low Stock'}
            </span></td>
        </tr>
    `).join('');
}

function renderAttendanceTable(dailySummary) {
    if (!elements.attendanceTableBody) return;
    
    const rows = Object.entries(dailySummary)
        .sort((a, b) => new Date(b[0]) - new Date(a[0]))
        .slice(0, 15);
    
    if (rows.length === 0) {
        elements.attendanceTableBody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px;">No attendance records</td></tr>';
        return;
    }
    
    elements.attendanceTableBody.innerHTML = rows.map(([date, stats]) => {
        const rate = stats.total > 0 ? Math.round((stats.present / stats.total) * 100) : 0;
        return `
            <tr>
                <td>${htmlEscape(date)}</td>
                <td><span style="color: #10b981; font-weight: 600;">${stats.present}</span></td>
                <td><span style="color: #ef4444; font-weight: 600;">${stats.absent}</span></td>
                <td><span style="color: #f59e0b; font-weight: 600;">${stats.leave}</span></td>
                <td>${rate}%</td>
            </tr>
        `;
    }).join('');
}

function renderEmployeeTable(employees) {
    if (!elements.employeeTableBody) return;
    
    if (employees.length === 0) {
        elements.employeeTableBody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px;">No employees</td></tr>';
        return;
    }
    
    elements.employeeTableBody.innerHTML = employees.slice(0, 10).map(emp => {
        const statusClass = (emp.status || 'Active').toLowerCase().replace(' ', '-');
        return `
            <tr>
                <td><strong>${htmlEscape(emp.full_name)}</strong></td>
                <td>${htmlEscape(emp.role || '-')}</td>
                <td>${htmlEscape(emp.department || '-')}</td>
                <td><span class="ib-status-badge ${statusClass}">${htmlEscape(emp.status || 'Active')}</span></td>
                <td>${htmlEscape(emp.joining_date || '-')}</td>
            </tr>
        `;
    }).join('');
}

function exportReport() {
    const csv = generateCSV();
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `report-${state.reportType}-${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    window.URL.revokeObjectURL(url);
    showToastMessage('Report exported successfully', 'success');
}

function printReport() {
    window.print();
}

function generateCSV() {
    const date = new Date().toLocaleString();
    let csv = `Report Generated: ${date}\nReport Type: ${state.reportType}\n\n`;
    
    // Add relevant table data
    const table = document.querySelector('.ib-report-section.active .ib-data-table');
    if (table) {
        const headers = Array.from(table.querySelectorAll('th')).map(th => th.textContent);
        const rows = Array.from(table.querySelectorAll('tbody tr')).map(tr => {
            return Array.from(tr.querySelectorAll('td')).map(td => td.textContent.trim());
        });
        
        csv += headers.join(',') + '\n';
        csv += rows.map(row => row.map(cell => `"${cell}"`).join(',')).join('\n');
    }
    
    return csv;
}

function formatNumber(num) {
    return new Intl.NumberFormat('en-IN', {
        maximumFractionDigits: 2,
        minimumFractionDigits: 2
    }).format(num || 0);
}

function getDaysBetween(start, end) {
    const startDate = new Date(start);
    const endDate = new Date(end);
    const diffTime = Math.abs(endDate - startDate);
    return Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
}

function htmlEscape(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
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

// Initialize on page load
document.addEventListener('DOMContentLoaded', init);