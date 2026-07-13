/* ============================================================
   CASHIER REPORTS PAGE JAVASCRIPT
   ============================================================ */

document.addEventListener('DOMContentLoaded', function() {

    // DOM Elements
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    const applyDateFilter = document.getElementById('applyDateFilter');
    const resetDateFilter = document.getElementById('resetDateFilter');
    const refreshReport = document.getElementById('refreshReport');
    const exportReport = document.getElementById('exportReport');
    const dailySalesTableBody = document.getElementById('dailySalesTableBody');
    const notificationBtn = document.getElementById('notificationBtn');
    const themeBtn = document.getElementById('themeBtn');
    const toastContainer = document.getElementById('toastContainer');
    const notificationPanel = document.getElementById('notificationPanel');

    let allRecords = [];
    let filteredRecords = [];
    let currentPage = 1;
    let rowsPerPage = 10;

    // ============================================================
    // Initialize
    // ============================================================

    initializeEventListeners();
    loadRecords();

    // ============================================================
    // Event Listeners
    // ============================================================

    function initializeEventListeners() {
        applyDateFilter?.addEventListener('click', applyFilter);
        resetDateFilter?.addEventListener('click', resetFilter);
        refreshReport?.addEventListener('click', loadRecords);
        exportReport?.addEventListener('click', exportToCSV);
        notificationBtn?.addEventListener('click', toggleNotificationPanel);
        // theme toggling handled by global theme.js

        document.getElementById('rowsPerPage')?.addEventListener('change', function() {
            rowsPerPage = parseInt(this.value);
            currentPage = 1;
            displayRecords();
        });

        document.getElementById('prevPage')?.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                displayRecords();
                window.scrollTo(0, 0);
            }
        });

        document.getElementById('nextPage')?.addEventListener('click', () => {
            const totalPages = Math.ceil(filteredRecords.length / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                displayRecords();
                window.scrollTo(0, 0);
            }
        });
    }

    // ============================================================
    // Load Records
    // ============================================================

    function loadRecords() {
        const rows = document.querySelectorAll('#dailySalesTableBody tr');
        allRecords = [];

        rows.forEach(row => {
            if (row.querySelector('.ib-empty-state')) return;

            const cells = row.querySelectorAll('td');
            if (cells.length > 0) {
                allRecords.push({
                    date: cells[0].textContent.trim(),
                    bills: cells[1].textContent.trim(),
                    items: cells[2].textContent.trim(),
                    revenue: cells[3].textContent.trim(),
                    average: cells[4].textContent.trim(),
                    row: row
                });
            }
        });

        filteredRecords = [...allRecords];
        displayRecords();
        showToast('Reports loaded successfully', 'success');
    }

    // ============================================================
    // Apply Date Filter
    // ============================================================

    function applyFilter() {
        if (!dateFrom.value || !dateTo.value) {
            showToast('Please select both dates', 'warning');
            return;
        }

        const from = new Date(dateFrom.value);
        const to = new Date(dateTo.value);

        if (from > to) {
            showToast('From date cannot be after To date', 'warning');
            return;
        }

        const params = new URLSearchParams();
        params.append('from', dateFrom.value);
        params.append('to', dateTo.value);

        window.location.href = window.location.pathname + '?' + params.toString();
    }

    // ============================================================
    // Reset Filter
    // ============================================================

    function resetFilter() {
        dateFrom.value = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
        dateTo.value = new Date().toISOString().split('T')[0];
        window.location.href = window.location.pathname;
    }

    // ============================================================
    // Display Records
    // ============================================================

    function displayRecords() {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const paginatedRecords = filteredRecords.slice(start, end);

        dailySalesTableBody.innerHTML = '';

        if (paginatedRecords.length === 0) {
            dailySalesTableBody.innerHTML = `
                <tr>
                    <td colspan="6">
                        <div class="ib-empty-state">
                            <i class="fa fa-chart-bar fa-3x"></i>
                            <h3>No sales data available</h3>
                            <p>No sales found for the selected period.</p>
                        </div>
                    </td>
                </tr>
            `;
        } else {
            paginatedRecords.forEach((record, index) => {
                const row = document.createElement('tr');
                
                row.innerHTML = `
                    <td>
                        <strong>${record.date.split(/\n/)[0].trim()}</strong>
                        <div class="muted">${record.date.split(/\n/)[1]?.trim() || ''}</div>
                    </td>
                    <td>
                        <span class="ib-badge">${record.bills.trim()}</span>
                    </td>
                    <td>${record.items}</td>
                    <td class="ib-currency">${record.revenue}</td>
                    <td>${record.average}</td>
                    <td>
                        <button type="button" class="ib-icon-btn view-details" title="View Details"><i class="fa fa-eye"></i></button>
                    </td>
                `;

                dailySalesTableBody.appendChild(row);
            });
        }

        updatePagination();
    }

    // ============================================================
    // Update Pagination
    // ============================================================

    function updatePagination() {
        const totalPages = Math.ceil(filteredRecords.length / rowsPerPage);
        const pageButtons = document.getElementById('pageButtons');
        const prevBtn = document.getElementById('prevPage');
        const nextBtn = document.getElementById('nextPage');
        const recordsCount = document.querySelector('.records-count');

        pageButtons.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.textContent = i;
            btn.className = 'page-btn' + (i === currentPage ? ' active' : '');
            btn.addEventListener('click', () => {
                currentPage = i;
                displayRecords();
                window.scrollTo(0, 0);
            });
            pageButtons.appendChild(btn);
        }

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages;

        const start = (currentPage - 1) * rowsPerPage + 1;
        const end = Math.min(currentPage * rowsPerPage, filteredRecords.length);
        recordsCount.textContent = `Showing ${start}-${end} of ${filteredRecords.length} sales records`;
    }

    // ============================================================
    // Export to CSV
    // ============================================================

    function exportToCSV() {
        if (filteredRecords.length === 0) {
            showToast('No records to export', 'warning');
            return;
        }

        let csv = 'Date,Bills,Items Sold,Daily Revenue,Average Sale\n';

        filteredRecords.forEach(record => {
            const date = record.date.split(/\n/)[0].trim();
            csv += `"${date}",${record.bills},${record.items},${record.revenue},${record.average}\n`;
        });

        const link = document.createElement('a');
        link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
        link.download = `sales_report_${new Date().toISOString().split('T')[0]}.csv`;
        link.click();

        showToast('Report exported successfully', 'success');
    }

    // ============================================================
    // Theme Toggle
    // ============================================================

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme') || 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('inbill-theme', next);
        if(next === 'dark') document.body.classList.add('dark-mode'); else document.body.classList.remove('dark-mode');
    }

    // ============================================================
    // Notification Panel
    // ============================================================

    function toggleNotificationPanel() {
        notificationPanel.style.display = 
            notificationPanel.style.display === 'block' ? 'none' : 'block';
    }

    // ============================================================
    // Toast Notifications
    // ============================================================

    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        toastContainer.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('show');
        }, 10);

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // Load saved theme
    const savedTheme = localStorage.getItem('inbill-theme');
    if (savedTheme) {
        document.documentElement.setAttribute('data-theme', savedTheme);
        if(savedTheme === 'dark') document.body.classList.add('dark-mode'); else document.body.classList.remove('dark-mode');
    }
});
