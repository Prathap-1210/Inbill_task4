<?php
/* ==========================================================
   INBILL
   CASHIER DASHBOARD (cleaned)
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

// Queries
$todayBills = $conn->query("SELECT COUNT(*) FROM bills WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$todayRevenue = $conn->query("SELECT IFNULL(SUM(total),0) FROM bills WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$totalItems = $conn->query("SELECT IFNULL(SUM(quantity),0) FROM bill_items bi INNER JOIN bills b ON bi.bill_id=b.bill_id WHERE DATE(b.created_at)=CURDATE()")->fetchColumn();
$lowStockProducts = $conn->query("SELECT COUNT(*) FROM products WHERE stock<=minimum_stock AND stock>0 AND status='Active'")->fetchColumn();
$monthBills = $conn->query("SELECT COUNT(*) FROM bills WHERE MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())")->fetchColumn();
$monthRevenue = $conn->query("SELECT IFNULL(SUM(total),0) FROM bills WHERE MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())")->fetchColumn();
$recentBills = $conn->query("SELECT b.*, COUNT(bi.item_id) as item_count FROM bills b LEFT JOIN bill_items bi ON b.bill_id=bi.bill_id WHERE DATE(b.created_at)=CURDATE() GROUP BY b.bill_id ORDER BY b.created_at DESC LIMIT 5");
$topProducts = $conn->query("SELECT p.product_id,p.product_name,SUM(bi.quantity) as total_quantity,SUM(bi.quantity*bi.price) as total_value FROM bill_items bi INNER JOIN products p ON bi.product_id=p.product_id INNER JOIN bills b ON bi.bill_id=b.bill_id WHERE DATE(b.created_at)=CURDATE() GROUP BY p.product_id ORDER BY total_quantity DESC LIMIT 5");

// Layout includes
$relPath = '../../';
$pageTitle = 'Dashboard';
$pageSubtitle = "Welcome back! Here's your sales overview for today";
$extraJs = ['cashier/dashboard/dashboard.js'];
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

    <!-- TODAY'S STATISTICS -->
    <div class="ib-stats-grid ib-stats-glass">
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon blue"><i class="fa fa-receipt"></i></div>
            <div>
                <h3><?= (int)$todayBills ?></h3>
                <p>Today's Bills</p>
                <small class="ib-trend">Invoices generated</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon green"><i class="fa fa-money-bill-wave"></i></div>
            <div>
                <h3>₹<?= number_format($todayRevenue, 2) ?></h3>
                <p>Today's Revenue</p>
                <small class="ib-trend">Net sales</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon purple"><i class="fa fa-cube"></i></div>
            <div>
                <h3><?= (int)$totalItems ?></h3>
                <p>Items Sold</p>
                <small class="ib-trend">Total quantity</small>
            </div>
        </div>
        <div class="ib-stat-card glass">
            <div class="ib-stat-icon amber"><i class="fa fa-exclamation-triangle"></i></div>
            <div>
                <h3><?= (int)$lowStockProducts ?></h3>
                <p>Low Stock</p>
                <small class="ib-trend">Below minimum level</small>
            </div>
        </div>
    </div>

    <div class="ib-dashboard-grid">

        <!-- RECENT BILLS CARD -->
        <div class="ib-card ib-table-card glass">
            <div class="ib-card-header">
                <div>
                    <h2>Today's Bills</h2>
                    <p>Recent invoices generated today</p>
                </div>
                <a href="../history/history.php" class="ib-secondary-btn">View All</a>
            </div>
            <div class="ib-table-responsive">
                <table class="ib-data-table">
                    <thead>
                        <tr>
                            <th>Bill ID</th>
                            <th>Amount</th>
                            <th>Items</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$recentBills || $recentBills->rowCount() == 0): ?>
                            <tr>
                                <td colspan="4">
                                    <div style="text-align: center; padding: 20px; color: var(--ib-muted);">
                                        <i class="fa fa-inbox" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                                        No bills today yet
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($recentBills as $bill): ?>
                                <tr>
                                    <td><strong>INV-<?= str_pad($bill['bill_id'], 6, '0', STR_PAD_LEFT) ?></strong></td>
                                    <td class="ib-currency">₹<?= number_format($bill['total'], 2) ?></td>
                                    <td><span class="ib-badge"><?= (int)$bill['item_count'] ?></span></td>
                                    <td><?= date('H:i', strtotime($bill['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TOP PRODUCTS CARD -->
        <div class="ib-card ib-table-card glass">
            <div class="ib-card-header">
                <div>
                    <h2>Top Products Today</h2>
                    <p>Best selling items</p>
                </div>
                <a href="../inventory/index.php" class="ib-secondary-btn">View Inventory</a>
            </div>
            <div class="ib-table-responsive">
                <table class="ib-data-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$topProducts || $topProducts->rowCount() == 0): ?>
                            <tr>
                                <td colspan="3">
                                    <div style="text-align: center; padding: 20px; color: var(--ib-muted);">
                                        <i class="fa fa-box" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                                        No sales yet
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($topProducts as $product): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($product['product_name']) ?></strong></td>
                                    <td><?= (int)$product['total_quantity'] ?></td>
                                    <td class="ib-currency">₹<?= number_format($product['total_value'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- MONTH SUMMARY CARD -->
    <div class="ib-card glass">
        <div class="ib-card-header">
            <h2>This Month Summary</h2>
            <p><?= date('F Y') ?></p>
        </div>
        <div class="ib-month-summary">
            <div class="ib-summary-item">
                <div class="ib-summary-icon"><i class="fa fa-receipt"></i></div>
                <div class="ib-summary-content">
                    <h4>Total Bills</h4>
                    <p><?= (int)$monthBills ?></p>
                </div>
            </div>
            <div class="ib-summary-item">
                <div class="ib-summary-icon"><i class="fa fa-money-bill-wave"></i></div>
                <div class="ib-summary-content">
                    <h4>Total Revenue</h4>
                    <p>₹<?= number_format($monthRevenue, 2) ?></p>
                </div>
            </div>
            <div class="ib-summary-item">
                <div class="ib-summary-icon"><i class="fa fa-chart-line"></i></div>
                <div class="ib-summary-content">
                    <h4>Average Bill</h4>
                    <p><?= $monthBills > 0 ? '₹' . number_format($monthRevenue / $monthBills, 2) : '₹0.00' ?></p>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
