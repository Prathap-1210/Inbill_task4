/* ============================================================
   CASHIER CATEGORIES PAGE JAVASCRIPT
   ============================================================ */

document.addEventListener('DOMContentLoaded', function() {

    // DOM Elements
    const categorySearch = document.getElementById('categorySearch');
    const resetFilters = document.getElementById('resetFilters');
    const refreshTable = document.getElementById('refreshTable');
    const categoriesTableBody = document.getElementById('categoriesTableBody');
    const notificationBtn = document.getElementById('notificationBtn');
    const themeBtn = document.getElementById('themeBtn');
    const toastContainer = document.getElementById('toastContainer');
    const categoryModal = document.getElementById('categoryModal');
    const closeCategoryModal = document.getElementById('closeCategoryModal');
    const notificationPanel = document.getElementById('notificationPanel');

    let allCategories = [];
    let filteredCategories = [];
    let currentPage = 1;
    let rowsPerPage = 10;

    // ============================================================
    // Initialize
    // ============================================================

    initializeEventListeners();
    loadCategories();

    // ============================================================
    // Event Listeners
    // ============================================================

    function initializeEventListeners() {
        categorySearch?.addEventListener('input', filterCategories);
        resetFilters?.addEventListener('click', resetAllFilters);
        refreshTable?.addEventListener('click', loadCategories);
        notificationBtn?.addEventListener('click', toggleNotificationPanel);
        // theme toggling handled by global theme.js
        closeCategoryModal?.addEventListener('click', closeModal);
        categoryModal?.addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.getElementById('rowsPerPage')?.addEventListener('change', function() {
            rowsPerPage = parseInt(this.value);
            currentPage = 1;
            displayCategories();
        });

        document.getElementById('prevPage')?.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                displayCategories();
                window.scrollTo(0, 0);
            }
        });

        document.getElementById('nextPage')?.addEventListener('click', () => {
            const totalPages = Math.ceil(filteredCategories.length / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                displayCategories();
                window.scrollTo(0, 0);
            }
        });
    }

    // ============================================================
    // Load Categories
    // ============================================================

    function loadCategories() {
        const rows = document.querySelectorAll('#categoriesTableBody tr');
        allCategories = [];

        rows.forEach(row => {
            if (row.querySelector('.ib-empty-state')) return;

            const cells = row.querySelectorAll('td');
            if (cells.length > 0) {
                allCategories.push({
                    id: cells[0].textContent.trim(),
                    name: cells[1].textContent.trim(),
                    description: cells[2].textContent.trim(),
                    products: cells[3].textContent.trim(),
                    status: cells[4].textContent.trim(),
                    created: cells[5].textContent.trim(),
                    row: row
                });
            }
        });

        filteredCategories = [...allCategories];
        displayCategories();
        showToast('Categories loaded successfully', 'success');
    }

    // ============================================================
    // Filter Categories
    // ============================================================

    function filterCategories() {
        const searchTerm = (categorySearch?.value || '').toLowerCase();

        filteredCategories = allCategories.filter(category => {
            return category.name.toLowerCase().includes(searchTerm) ||
                   category.description.toLowerCase().includes(searchTerm);
        });

        currentPage = 1;
        displayCategories();
    }

    // ============================================================
    // Display Categories
    // ============================================================

    function displayCategories() {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const paginatedCategories = filteredCategories.slice(start, end);

        // Clear table
        categoriesTableBody.innerHTML = '';

        if (paginatedCategories.length === 0) {
            categoriesTableBody.innerHTML = `
                <tr>
                    <td colspan="7">
                        <div class="ib-empty-state">
                            <i class="fa fa-search fa-3x"></i>
                            <h3>No categories found</h3>
                            <p>Try adjusting your filters.</p>
                        </div>
                    </td>
                </tr>
            `;
        } else {
            paginatedCategories.forEach(category => {
                const row = document.createElement('tr');
                const productCount = category.products.split(/\s+/)[0];
                
                row.innerHTML = `
                    <td>${category.id}</td>
                    <td><strong>${category.name}</strong></td>
                    <td>${category.description}</td>
                    <td>
                        <span class="ib-product-badge">
                            <i class="fa fa-box"></i>
                            ${productCount}
                        </span>
                    </td>
                    <td><span class="ib-status-badge active">${category.status}</span></td>
                    <td>${category.created}</td>
                    <td>
                        <div class="ib-action-group">
                            <button type="button" class="ib-icon-btn view-category" data-id="${category.id}" title="View">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </td>
                `;

                row.querySelector('.view-category')?.addEventListener('click', () => showCategoryDetails(category));
                categoriesTableBody.appendChild(row);
            });
        }

        updatePagination();
    }

    // ============================================================
    // Show Category Details
    // ============================================================

    function showCategoryDetails(category) {
        const productCount = category.products.split(/\s+/)[0];
        const detailsHTML = `
            <div class="ib-category-details">
                <div class="ib-detail-group">
                    <label>Category ID</label>
                    <span>${category.id}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Category Name</label>
                    <span>${category.name}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Status</label>
                    <span>${category.status}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Products</label>
                    <span>${productCount}</span>
                </div>
                <div class="ib-detail-group full">
                    <label>Description</label>
                    <span>${category.description || 'No description available'}</span>
                </div>
                <div class="ib-detail-group">
                    <label>Created Date</label>
                    <span>${category.created}</span>
                </div>
            </div>
        `;

        document.getElementById('categoryDetailsContent').innerHTML = detailsHTML;
        categoryModal.classList.add('show');
    }

    // ============================================================
    // Close Modal
    // ============================================================

    function closeModal() {
        categoryModal.classList.remove('show');
    }

    // ============================================================
    // Update Pagination
    // ============================================================

    function updatePagination() {
        const totalPages = Math.ceil(filteredCategories.length / rowsPerPage);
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
                displayCategories();
                window.scrollTo(0, 0);
            });
            pageButtons.appendChild(btn);
        }

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages;

        const start = (currentPage - 1) * rowsPerPage + 1;
        const end = Math.min(currentPage * rowsPerPage, filteredCategories.length);
        recordsCount.textContent = `Showing ${start}-${end} of ${filteredCategories.length} categories`;
    }

    // ============================================================
    // Reset Filters
    // ============================================================

    function resetAllFilters() {
        categorySearch.value = '';
        currentPage = 1;
        filteredCategories = [...allCategories];
        displayCategories();
        showToast('Filters reset', 'info');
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
