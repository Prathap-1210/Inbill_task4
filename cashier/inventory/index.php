<?php

/* ==========================================================
   INBILL
   CASHIER INVENTORY / PRODUCTS VIEW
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

// Counts
$totalProducts = $conn->query("SELECT COUNT(*) FROM products WHERE status='Active'")->fetchColumn();
$totalCategories = $conn->query("SELECT COUNT(*) FROM categories WHERE status='Active'")->fetchColumn();
$lowStockProducts = $conn->query("SELECT COUNT(*) FROM products WHERE stock<=minimum_stock AND stock>0 AND status='Active'")->fetchColumn();
$outOfStockProducts = $conn->query("SELECT COUNT(*) FROM products WHERE stock=0 AND status='Active'")->fetchColumn();
$totalInventoryValue = $conn->query("SELECT IFNULL(SUM(stock*selling_price),0) FROM products WHERE status='Active'")->fetchColumn();

// Lists
$categories = $conn->query("SELECT * FROM categories WHERE status='Active' ORDER BY category_name");
$products = $conn->query("SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON c.category_id=p.category_id WHERE p.status='Active' ORDER BY p.product_name");

// Layout includes
$relPath = '../../';
$pageTitle = 'Product Inventory';
$pageSubtitle = 'View available products and stock levels';
$extraCss = ['cashier/inventory/inventory.css'];
$extraJs = ['cashier/inventory/inventory.js'];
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
            <div class="ib-stat-icon blue"><i class="fa fa-box"></i></div>
            <div>
                <h3><?= (int)$totalProducts ?></h3>
                <p>Total Products</p>
                <small class="ib-trend">Active items</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon purple"><i class="fa fa-tag"></i></div>
            <div>
                <h3><?= (int)$totalCategories ?></h3>
                <p>Categories</p>
                <small class="ib-trend">Active categories</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon"><i class="fa fa-exclamation-circle"></i></div>
            <div>
                <h3><?= (int)$lowStockProducts ?></h3>
                <p>Low Stock</p>
                <small class="ib-trend">Below minimum level</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon amber"><i class="fa fa-boxes"></i></div>
            <div>
                <h3><?= (int)$outOfStockProducts ?></h3>
                <p>Out of Stock</p>
                <small class="ib-trend">Requires restock</small>
            </div>
        </div>
    </div>

    <div class="ib-card">
        <div class="ib-card-header">
            <h2>Products</h2>
            <div>
                <select id="categoryFilter">
                    <option value="">All Categories</option>
                    <?php foreach($categories as $category): ?>
                        <option value="<?= htmlspecialchars($category['category_name']) ?>"><?= htmlspecialchars($category['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="ib-table-responsive">
            <table class="ib-data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Barcode</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Minimum</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productsTableBody">
                    <?php if (!$products || $products->rowCount() == 0): ?>
                        <tr>
                            <td colspan="9">
                                <div class="ib-empty-state">
                                    <i class="fa fa-search fa-3x"></i>
                                    <h3>No products found</h3>
                                    <p>Try adjusting your filters.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($products as $product): ?>
                            <tr>
                                <td><?= $product['product_id'] ?></td>
                                <td><strong><?= htmlspecialchars($product['product_name']) ?></strong></td>
                                <td><span class="ib-code"><?= htmlspecialchars($product['barcode']) ?></span></td>
                                <td><?= htmlspecialchars($product['category_name']) ?></td>
                                <td class="ib-currency"><?= number_format($product['selling_price'], 2) ?></td>
                                <td><span class="ib-stock-badge <?= (int)$product['stock'] <= (int)$product['minimum_stock'] ? 'warning' : 'success' ?>"><?= $product['stock'] ?></span></td>
                                <td><?= $product['minimum_stock'] ?></td>
                                <td><span class="ib-status-badge active"><?= htmlspecialchars($product['status']) ?></span></td>
                                <td>
                                    <div class="ib-action-group">
                                        <button type="button" class="ib-icon-btn view-product" data-id="<?= $product['product_id'] ?>" title="View"><i class="fa fa-eye"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TOAST NOTIFICATIONS -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- PRODUCT DETAILS MODAL -->
    <div id="productModal" class="ib-modal">
        <div class="ib-modal-content">
            <div class="ib-modal-header">
                <h2>Product Details</h2>
                <button type="button" id="closeProductModal" class="ib-modal-close">&times;</button>
            </div>
            <div id="productDetailsContent" class="ib-modal-body">
                <!-- Product details will be loaded here -->
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
