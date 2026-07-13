<?php

/* ==========================================================
   INBILL
   CASHIER CATEGORIES VIEW
========================================================== */

session_start();

$userRole = strtolower(trim((string)($_SESSION['role'] ?? '')));

if (!isset($_SESSION['user_id']) || $userRole !== 'cashier') {
    header("Location: ../../authentication/login/login.html");
    exit();
}

require_once "../../backend/config/database.php";

$db = new Database();
$conn = $db->connect();

/* ==========================================================
   CATEGORY STATISTICS
========================================================== */

$totalCategories = $conn->query("
SELECT COUNT(*) FROM categories WHERE status='Active'
")->fetchColumn();

$activeCategories = $conn->query("
SELECT COUNT(*) FROM categories WHERE status='Active'
")->fetchColumn();

$inactiveCategories = $conn->query("
SELECT COUNT(*) FROM categories WHERE status='Inactive'
")->fetchColumn();

$totalProducts = $conn->query("
SELECT COUNT(*) FROM products WHERE status='Active'
")->fetchColumn();

$categoriesWithProducts = $conn->query("
SELECT COUNT(DISTINCT category_id) FROM products WHERE status='Active'
")->fetchColumn();

/* ==========================================================
   CATEGORY LIST
========================================================== */

$categories = $conn->query("
SELECT 
    c.*,
    COUNT(p.product_id) as product_count
FROM categories c
LEFT JOIN products p ON p.category_id = c.category_id AND p.status='Active'
WHERE c.status='Active'
GROUP BY c.category_id
ORDER BY c.category_name
");

?>
?>

<?php
// Use shared includes
$relPath = '../../';
$pageTitle = 'Product Categories';
$pageSubtitle = 'Browse and view all product categories';
$extraCss = ['cashier/categories/categories.css'];
$extraJs = ['cashier/categories/categories.js'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<!-- NOTIFICATION PANEL -->
<div id="notificationPanel" class="ib-notification-panel" aria-live="polite">
    <div class="ib-notification-panel-header">
        <h3>Notifications</h3>
    </div>
    <div class="ib-notification-panel-body">
        <p class="ib-empty-notification">No new notifications available.</p>
    </div>
</div>

<!-- PAGE CONTENT -->
<div class="ib-content">

    <!-- STATISTICS CARDS -->
    <div class="ib-stats-grid ib-stats-glass">
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon blue"><i class="fa fa-list"></i></div>
            <div>
                <h3><?= (int)$totalCategories ?></h3>
                <p>Total Categories</p>
                <small class="ib-trend">Active categories</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon green"><i class="fa fa-check-circle"></i></div>
            <div>
                <h3><?= (int)$activeCategories ?></h3>
                <p>Active</p>
                <small class="ib-trend">Enabled categories</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon purple"><i class="fa fa-box"></i></div>
            <div>
                <h3><?= (int)$categoriesWithProducts ?></h3>
                <p>With Products</p>
                <small class="ib-trend">Categories having items</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon amber"><i class="fa fa-cubes"></i></div>
            <div>
                <h3><?= (int)$totalProducts ?></h3>
                <p>Total Products</p>
                <small class="ib-trend">Across categories</small>
            </div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="ib-filter-bar glass">
        <div class="filter-row">
            <label class="ib-search-box">
                <i class="fa fa-search"></i>
                <input type="text" id="categorySearch" placeholder="Search by category name">
            </label>
            <button id="resetFilters" class="ib-secondary-btn">Reset Filters</button>
        </div>
    </div>

    <!-- CATEGORIES TABLE CARD -->
    <div class="ib-card ib-table-card glass">
        <div class="ib-card-header">
            <div>
                <h2>Categories</h2>
                <p>View all product categories and their product counts.</p>
            </div>
        </div>

        <div class="ib-table-responsive">
            <table class="ib-data-table">
                <thead>
                    <tr>
                        <th>Category ID</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="categoriesTableBody">
                    <?php if (!$categories || $categories->rowCount() == 0): ?>
                        <tr>
                            <td colspan="7">
                                <div class="ib-empty-state">
                                    <i class="fa fa-inbox fa-3x"></i>
                                    <h3>No categories available</h3>
                                    <p>No active categories to display.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($categories as $category): ?>
                            <tr>
                                <td><?= htmlspecialchars($category['category_id']) ?></td>
                                <td><strong><?= htmlspecialchars($category['category_name'] ?? 'N/A') ?></strong></td>
                                <td><?= htmlspecialchars(substr($category['description'] ?? '', 0, 50)) ?></td>
                                <td>
                                    <span class="ib-product-badge">
                                        <i class="fa fa-box"></i>
                                        <?= (int)($category['product_count'] ?? 0) ?>
                                    </span>
                                </td>
                                <td><span class="ib-status-badge active"><?= htmlspecialchars($category['status'] ?? 'Active') ?></span></td>
                                <td><?= date('d M Y', strtotime($category['created_at'] ?? 'now')) ?></td>
                                <td>
                                    <div class="ib-action-group">
                                        <button type="button" class="ib-icon-btn view-category" data-id="<?= (int)$category['category_id'] ?>" title="View"><i class="fa fa-eye"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="ib-card-footer pagination-row">
            <div class="records-count">Showing categories</div>
            <div class="pagination-controls">
                <div class="pagination-left">
                    <button class="page-btn" id="prevPage">Prev</button>
                </div>
                <div class="pagination-center" id="pageButtons"></div>
                <div class="pagination-right">
                    <button class="page-btn" id="nextPage">Next</button>
                    <select id="rowsPerPage" style="margin-left:12px;padding:6px;border-radius:8px;border:1px solid var(--ib-border)">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

</div>

</main>

</div>

<!-- TOAST NOTIFICATIONS -->
<div id="toastContainer" class="toast-container"></div>

<!-- CATEGORY DETAILS MODAL -->
<div id="categoryModal" class="ib-modal">
    <div class="ib-modal-content">
        <div class="ib-modal-header">
            <h2>Category Details</h2>
            <button type="button" id="closeCategoryModal" class="ib-modal-close">&times;</button>
        </div>
        <div id="categoryDetailsContent" class="ib-modal-body">
            <!-- Category details will be loaded here -->
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
