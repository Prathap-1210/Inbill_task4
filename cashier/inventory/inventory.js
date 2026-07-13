/* ============================================================
   CASHIER INVENTORY / PRODUCTS PAGE JAVASCRIPT
   ============================================================ */

document.addEventListener('DOMContentLoaded', function() {

    // DOM Elements
    const productSearch = document.getElementById('productSearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const stockFilter = document.getElementById('stockFilter');
    const resetFilters = document.getElementById('resetFilters');
    const refreshTable = document.getElementById('refreshTable');
    const exportProducts = document.getElementById('exportProducts');
    const productsTableBody = document.getElementById('productsTableBody');
    const notificationBtn = document.getElementById('notificationBtn');
    const themeBtn = document.getElementById('themeBtn');
    const toastContainer = document.getElementById('toastContainer');
    const productModal = document.getElementById('productModal');
    const closeProductModal = document.getElementById('closeProductModal');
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
        categoryFilter?.addEventListener('change', filterProducts);
        stockFilter?.addEventListener('change', filterProducts);
        resetFilters?.addEventListener('click', resetAllFilters);
        refreshTable?.addEventListener('click', loadProducts);
        exportProducts?.addEventListener('click', exportProductsToCSV);
        notificationBtn?.addEventListener('click', toggleNotificationPanel);
        // theme toggling handled by global theme.js
        closeProductModal?.addEventListener('click', closeModal);
        productModal?.addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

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
        // In a real scenario, this would fetch from server
        // For now, we'll use the data from PHP
        const rows = document.querySelectorAll('#productsTableBody tr');
        allProducts = [];

        rows.forEach(row => {
            if (row.querySelector('.ib-empty-state')) return;

            const cells = row.querySelectorAll('td');
            if (cells.length > 0) {
                allProducts.push({
                    id: cells[0].textContent.trim(),
                    name: cells[1].textContent.trim(),
                    barcode: cells[2].textContent.trim(),
                    category: cells[3].textContent.trim(),
                    price: cells[4].textContent.trim(),
                    stock: cells[5].textContent.trim(),
                    minimum: cells[6].textContent.trim(),
                    status: cells[7].textContent.trim(),
                    row: row
                });
            }
        });

        filteredProducts = [...allProducts];
        displayProducts();
        showToast('Products loaded successfully', 'success');
    }

    // ============================================================
    // Filter Products
    // ============================================================

    function filterProducts() {
        const searchTerm = (productSearch?.value || '').toLowerCase();
        const selectedCategory = categoryFilter?.value || '';
        const selectedStock = stockFilter?.value || '';

        filteredProducts = allProducts.filter(product => {
            const matchesSearch = product.name.toLowerCase().includes(searchTerm) ||
                                product.barcode.toLowerCase().includes(searchTerm);

            const matchesCategory = !selectedCategory || product.category.includes(selectedCategory);

            let matchesStock = true;
            if (selectedStock === 'in-stock') {
                matchesStock = parseInt(product.stock) > 0;
            } else if (selectedStock === 'low-stock') {
                matchesStock = parseInt(product.stock) <= parseInt(product.minimum);
            } else if (selectedStock === 'out-of-stock') {
                matchesStock = parseInt(product.stock) === 0;
            }

            return matchesSearch && matchesCategory && matchesStock;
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
        productsTableBody.innerHTML = '';

        if (paginatedProducts.length === 0) {
            productsTableBody.innerHTML = `
                <tr>
                    <td colspan="9">
                        <div class="ib-empty-state">
                            <i class="fa fa-search fa-3x"></i>
                            <h3>No products found</h3>
                            <p>Try adjusting your filters.</p>
                        </div>
                    </td>
                </tr>
            `;
        } else {
            paginatedProducts.forEach(product => {
                const row = document.createElement('tr');
                const stockClass = parseInt(product.stock) <= parseInt(product.minimum) ? 'warning' : 'success';
                
                row.innerHTML = `
                    <td>${product.id}</td>
                    <td><strong>${product.name}</strong></td>
                    <td><span class="ib-code">${product.barcode}</span></td>
                    <td>${product.category}</td>
                    <td class="ib-currency">${product.price}</td>
                    <td><span class="ib-stock-badge ${stockClass}">${product.stock}</span></td>
                    <td>${product.minimum}</td>
                    <td><span class="ib-status-badge active">${product.status}</span></td>
                    <td>
                        <div class="ib-action-group">
                            <button type="button" class="ib-icon-btn view-product" data-id="${product.id}" title="View">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </td>
                `;

                row.querySelector('.view-product')?.addEventListener('click', () => showProductDetails(product));
                productsTableBody.appendChild(row);
            });
        }

        updatePagination();
    }

    // ============================================================
    // Show Product Details
    // ============================================================

    function showProductDetails(product) {
        const detailsHTML = `
            <div class="ib-product-details">
                <div class="ib-detail-group">
                    <label>Product ID</label>
                    <span>${product.id}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Product Name</label>
                    <span>${product.name}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Barcode</label>
                    <span>${product.barcode}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Category</label>
                    <span>${product.category}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Selling Price</label>
                    <span>${product.price}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Current Stock</label>
                    <span>${product.stock}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Minimum Level</label>
                    <span>${product.minimum}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Status</label>
                    <span>${product.status}</span>
                </div>
            </div>
        `;

        document.getElementById('productDetailsContent').innerHTML = detailsHTML;
        productModal.classList.add('show');
    }

    // ============================================================
    // Close Modal
    // ============================================================

    function closeModal() {
        productModal.classList.remove('show');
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
        recordsCount.textContent = `Showing ${start}-${end} of ${filteredProducts.length} products`;
    }

    // ============================================================
    // Reset Filters
    // ============================================================

    function resetAllFilters() {
        productSearch.value = '';
        categoryFilter.value = '';
        stockFilter.value = '';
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

        let csv = 'Product ID,Product Name,Barcode,Category,Selling Price,Stock,Minimum Level,Status\n';

        filteredProducts.forEach(product => {
            csv += `${product.id},"${product.name}",${product.barcode},"${product.category}",${product.price},${product.stock},${product.minimum},${product.status}\n`;
        });

        const link = document.createElement('a');
        link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
        link.download = `products_${new Date().toISOString().split('T')[0]}.csv`;
        link.click();

        showToast('Products exported successfully', 'success');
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
