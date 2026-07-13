<?php

/* ==========================================================
   INBILL
   CASHIER LOW STOCK ALERTS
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

try {
    $lowStockProducts = $conn->query("SELECT COUNT(*) FROM products WHERE stock <= minimum_stock AND stock > 0 AND status='Active'")->fetchColumn();
    $outOfStockProducts = $conn->query("SELECT COUNT(*) FROM products WHERE stock = 0 AND status='Active'")->fetchColumn();
    $criticalStockProducts = $conn->query("SELECT COUNT(*) FROM products WHERE stock > 0 AND stock < minimum_stock / 2 AND status='Active'")->fetchColumn();
    $totalInventoryValue = $conn->query("SELECT IFNULL(SUM(stock * selling_price), 0) FROM products WHERE status='Active' AND (stock <= minimum_stock OR stock = 0)")->fetchColumn();
    $lowStockList = $conn->query(
        "SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id " .
        "WHERE p.status='Active' AND (p.stock <= p.minimum_stock OR p.stock = 0) ORDER BY p.stock ASC, p.product_name"
    );
    $dbError = null;
} catch (Throwable $e) {
    $lowStockProducts = 0;
    $outOfStockProducts = 0;
    $criticalStockProducts = 0;
    $totalInventoryValue = 0;
    $lowStockList = [];
    $dbError = $e->getMessage();
}

$relPath = '../../';
$pageTitle = 'Low Stock Alerts';
$pageSubtitle = 'Monitor products below minimum stock level';
$extraCss = ['cashier/low_stock/low_stock.css'];
$extraJs = ['cashier/low_stock/low_stock.js'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<?php if (!empty($dbError)): ?>
    <div class="ib-card" style="margin-bottom:16px;border-left:4px solid #ef4444;">
        <div class="ib-card-header">
            <h2>Stock data unavailable</h2>
        </div>
        <p style="padding:0 16px 16px;">Unable to load the stock dashboard right now. Please try again shortly.</p>
    </div>
<?php endif; ?>

    <!-- STATISTICS CARDS -->
    <div class="ib-stats-grid ib-stats-glass">
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon amber"><i class="fa fa-exclamation-triangle"></i></div>
            <div>
                <h3><?= (int)$lowStockProducts ?></h3>
                <p>Low Stock</p>
                <small class="ib-trend">Below minimum level</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon red"><i class="fa fa-ban"></i></div>
            <div>
                <h3><?= (int)$outOfStockProducts ?></h3>
                <p>Out of Stock</p>
                <small class="ib-trend">Zero inventory</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon orange"><i class="fa fa-alert-circle"></i></div>
            <div>
                <h3><?= (int)$criticalStockProducts ?></h3>
                <p>Critical Level</p>
                <small class="ib-trend">Below 50% of minimum</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon purple"><i class="fa fa-chart-line"></i></div>
            <div>
                <h3>₹<?= number_format($totalInventoryValue, 2) ?></h3>
                <p>Affected Inventory</p>
                <small class="ib-trend">Value at risk</small>
            </div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="ib-filter-bar glass">
        <div class="filter-row">
            <label class="ib-search-box">
                <i class="fa fa-search"></i>
                <input type="text" id="productSearch" placeholder="Search by product name">
            </label>
            <select id="stockStatusFilter">
                <option value="">All Status</option>
                <option value="critical">Critical (< 50% min)</option>
                <option value="low">Low (≤ minimum)</option>
                <option value="out-of-stock">Out of Stock</option>
            </select>
            <button id="resetFilters" class="ib-secondary-btn">Reset Filters</button>
        </div>
    </div>

    <!-- LOW STOCK TABLE CARD -->
    <div class="ib-card ib-table-card glass">
        <div class="ib-card-header">
            <div>
                <h2>Low Stock Products</h2>
                <p>Products that need attention for restocking.</p>
            </div>
            <div class="ib-card-actions">
                <button id="refreshTable" class="ib-secondary-btn" title="Refresh"><i class="fa fa-sync-alt"></i></button>
                <button id="exportProducts" class="ib-secondary-btn" title="Export"><i class="fa fa-file-export"></i></button>
            </div>
        </div>

        <div class="ib-table-responsive">
            <table class="ib-data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Minimum Level</th>
                        <th>Units Needed</th>
                        <th>Status</th>
                        <th>Value at Risk</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="lowStockTableBody">
                    <?php if (!$lowStockList || $lowStockList->rowCount() == 0): ?>
                        <tr>
                            <td colspan="8">
                                <div class="ib-empty-state">
                                    <i class="fa fa-check-circle fa-3x" style="color: #10b981"></i>
                                    <h3>All stocks are healthy!</h3>
                                    <p>No products below minimum stock level.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($lowStockList as $product): ?>
                            <?php
                            $stockPercentage = $product['minimum_stock'] > 0 ? ($product['stock'] / $product['minimum_stock']) * 100 : 0;
                            if ($product['stock'] == 0) {
                                $statusClass = 'out-of-stock';
                                $statusText = 'OUT OF STOCK';
                            } elseif ($stockPercentage < 50) {
                                $statusClass = 'critical';
                                $statusText = 'CRITICAL';
                            } else {
                                $statusClass = 'low';
                                $statusText = 'LOW';
                            }
                            $unitsNeeded = max(0, (int)$product['minimum_stock'] - (int)$product['stock']);
                            $valueAtRisk = (int)$product['stock'] * (float)$product['selling_price'];
                            ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($product['product_name'] ?? 'N/A') ?></strong>
                                    <div class="muted"><?= htmlspecialchars($product['barcode'] ?? '-') ?></div>
                                </td>
                                <td><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></td>
                                <td><span class="ib-stock-display"><?= (int)$product['stock'] ?></span></td>
                                <td><?= (int)$product['minimum_stock'] ?></td>
                                <td><strong class="ib-units-needed">+<?= $unitsNeeded ?></strong></td>
                                <td><span class="ib-alert-badge <?= $statusClass ?>"><?= $statusText ?></span></td>
                                <td>₹<?= number_format($valueAtRisk, 2) ?></td>
                                <td>
                                    <div class="ib-action-group">
                                        <button type="button" class="ib-icon-btn view-product" data-id="<?= (int)$product['product_id'] ?>" title="View"><i class="fa fa-eye"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="ib-card-footer pagination-row">
            <div class="records-count">Showing low stock items</div>
            <div class="pagination-controls">
                <div class="pagination-left">
                    <button class="page-btn" id="prevPage">Prev</button>
                </div>
                <div class="ib-pagination-center" id="pageButtons"></div>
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

    <div id="toastContainer" class="toast-container"></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
