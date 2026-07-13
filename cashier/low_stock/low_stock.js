/* ============================================================
   CASHIER LOW STOCK PAGE JAVASCRIPT
   ============================================================ */

document.addEventListener('DOMContentLoaded', function() {

    // DOM Elements
    const productSearch = document.getElementById('productSearch');
    const stockStatusFilter = document.getElementById('stockStatusFilter');
    const resetFilters = document.getElementById('resetFilters');
    const refreshTable = document.getElementById('refreshTable');
    const exportProducts = document.getElementById('exportProducts');
    const lowStockTableBody = document.getElementById('lowStockTableBody');
    const notificationBtn = document.getElementById('notificationBtn');
    const themeBtn = document.getElementById('themeBtn');
    const toastContainer = document.getElementById('toastContainer');
    const notificationPanel = document.getElementById('notificationPanel');

    let allProducts = [];
    let filteredProducts = [];
    let currentPage = 1;
    let rowsPerPage = 10;

    // ============================================================
    // Initialize
    // ============================================================

    initializeEventListeners();
    loadProducts();

    // ============================================================
    // Event Listeners
    // ============================================================

    function initializeEventListeners() {
        productSearch?.addEventListener('input', filterProducts);
        stockStatusFilter?.addEventListener('change', filterProducts);
        resetFilters?.addEventListener('click', resetAllFilters);
        refreshTable?.addEventListener('click', loadProducts);
        exportProducts?.addEventListener('click', exportProductsToCSV);
        notificationBtn?.addEventListener('click', toggleNotificationPanel);
        // theme toggling handled by global theme.js

        document.getElementById('rowsPerPage')?.addEventListener('change', function() {
            rowsPerPage = parseInt(this.value);
            currentPage = 1;
            displayProducts();
        });

        document.getElementById('prevPage')?.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                displayProducts();
                window.scrollTo(0, 0);
            }
        });

        document.getElementById('nextPage')?.addEventListener('click', () => {
            const totalPages = Math.ceil(filteredProducts.length / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                displayProducts();
                window.scrollTo(0, 0);
            }
        });
    }

    // ============================================================
    // Load Products
    // ============================================================

    function loadProducts() {
        const rows = document.querySelectorAll('#lowStockTableBody tr');
        allProducts = [];

        rows.forEach(row => {
            if (row.querySelector('.ib-empty-state')) return;

            const cells = row.querySelectorAll('td');
            if (cells.length > 0) {
                const statusBadge = row.querySelector('.ib-alert-badge');
                let statusClass = 'low';
                
                if (statusBadge.classList.contains('critical')) {
                    statusClass = 'critical';
                } else if (statusBadge.classList.contains('out-of-stock')) {
                    statusClass = 'out-of-stock';
                }

                allProducts.push({
                    name: cells[0].textContent.trim(),
                    category: cells[1].textContent.trim(),
                    current: cells[2].textContent.trim(),
                    minimum: cells[3].textContent.trim(),
                    needed: cells[4].textContent.trim(),
                    status: statusBadge.textContent.trim(),
                    statusClass: statusClass,
                    value: cells[6].textContent.trim(),
                    row: row
                });
            }
        });

        filteredProducts = [...allProducts];
        displayProducts();
        showToast('Low stock products loaded', 'success');
    }

    // ============================================================
    // Filter Products
    // ============================================================

    function filterProducts() {
        const searchTerm = (productSearch?.value || '').toLowerCase();
        const selectedStatus = stockStatusFilter?.value || '';

        filteredProducts = allProducts.filter(product => {
            const matchesSearch = product.name.toLowerCase().includes(searchTerm) ||
                                product.category.toLowerCase().includes(searchTerm);

            let matchesStatus = true;
            if (selectedStatus === 'critical') {
                matchesStatus = product.statusClass === 'critical';
            } else if (selectedStatus === 'low') {
                matchesStatus = product.statusClass === 'low';
            } else if (selectedStatus === 'out-of-stock') {
                matchesStatus = product.statusClass === 'out-of-stock';
            }

            return matchesSearch && matchesStatus;
        });

        currentPage = 1;
        displayProducts();
    }

    // ============================================================
    // Display Products
    // ============================================================

    function displayProducts() {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const paginatedProducts = filteredProducts.slice(start, end);

        // Clear table
        lowStockTableBody.innerHTML = '';

        if (paginatedProducts.length === 0) {
            lowStockTableBody.innerHTML = `
                <tr>
                    <td colspan="8">
                        <div class="ib-empty-state">
                            <i class="fa fa-check-circle fa-3x" style="color: #10b981;"></i>
                            <h3>All stocks are healthy!</h3>
                            <p>No products below minimum stock level.</p>
                        </div>
                    </td>
                </tr>
            `;
        } else {
            paginatedProducts.forEach(product => {
                const row = document.createElement('tr');
                
                row.innerHTML = `
                    <td>
                        <strong>${product.name}</strong>
                    </td>
                    <td>${product.category}</td>
                    <td>
                        <span class="ib-stock-display">
                            ${product.current}
                        </span>
                    </td>
                    <td>${product.minimum}</td>
                    <td>
                        <strong class="ib-units-needed">
                            ${product.needed}
                        </strong>
                    </td>
                    <td>
                        <span class="ib-alert-badge ${product.statusClass}">
                            ${product.status}
                        </span>
                    </td>
                    <td>${product.value}</td>
                    <td>
                        <div class="ib-action-group">
                            <button type="button" class="ib-icon-btn view-product" title="View"><i class="fa fa-eye"></i></button>
                        </div>
                    </td>
                `;

                lowStockTableBody.appendChild(row);
            });
        }

        updatePagination();
    }

    // ============================================================
    // Update Pagination
    // ============================================================

    function updatePagination() {
        const totalPages = Math.ceil(filteredProducts.length / rowsPerPage);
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
                displayProducts();
                window.scrollTo(0, 0);
            });
            pageButtons.appendChild(btn);
        }

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages;

        const start = (currentPage - 1) * rowsPerPage + 1;
        const end = Math.min(currentPage * rowsPerPage, filteredProducts.length);
        recordsCount.textContent = `Showing ${start}-${end} of ${filteredProducts.length} items`;
    }

    // ============================================================
    // Reset Filters
    // ============================================================

    function resetAllFilters() {
        productSearch.value = '';
        stockStatusFilter.value = '';
        currentPage = 1;
        filteredProducts = [...allProducts];
        displayProducts();
        showToast('Filters reset', 'info');
    }

    // ============================================================
    // Export to CSV
    // ============================================================

    function exportProductsToCSV() {
        if (filteredProducts.length === 0) {
            showToast('No products to export', 'warning');
            return;
        }

        let csv = 'Product,Category,Current Stock,Minimum Level,Units Needed,Status,Value at Risk\n';

        filteredProducts.forEach(product => {
            csv += `"${product.name}","${product.category}",${product.current},${product.minimum},${product.needed},"${product.status}",${product.value}\n`;
        });

        const link = document.createElement('a');
        link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
        link.download = `low_stock_${new Date().toISOString().split('T')[0]}.csv`;
        link.click();

        showToast('Low stock items exported successfully', 'success');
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
