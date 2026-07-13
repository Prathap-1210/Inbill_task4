<?php

/* ==========================================================
   INBILL
   CASHIER SALES REPORTS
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

$dateFrom = $_GET['from'] ?? date('Y-m-01');
$dateTo = $_GET['to'] ?? date('Y-m-d');

$dateFromSafe = date('Y-m-d', strtotime($dateFrom ?: date('Y-m-01')));
$dateToSafe = date('Y-m-d', strtotime($dateTo ?: date('Y-m-d')));
$fromDateTime = $dateFromSafe . ' 00:00:00';
$toDateTime = $dateToSafe . ' 23:59:59';

$stmt = $conn->prepare("SELECT COUNT(*) FROM bills WHERE created_at >= ? AND created_at <= ?");
$stmt->execute([$fromDateTime, $toDateTime]);
$totalBills = (int) $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT IFNULL(SUM(total), 0) FROM bills WHERE created_at >= ? AND created_at <= ?");
$stmt->execute([$fromDateTime, $toDateTime]);
$totalRevenue = (float) $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT IFNULL(SUM(quantity), 0) FROM bill_items WHERE created_at >= ? AND created_at <= ?");
$stmt->execute([$fromDateTime, $toDateTime]);
$totalItems = (int) $stmt->fetchColumn();
$averageBillValue = $totalBills > 0 ? $totalRevenue / $totalBills : 0;

$stmt = $conn->prepare(
    "SELECT DATE(b.created_at) as sale_date, COUNT(*) as bill_count, SUM(bi.quantity) as items_sold, IFNULL(SUM(b.total), 0) as daily_revenue " .
    "FROM bills b LEFT JOIN bill_items bi ON b.bill_id = bi.bill_id " .
    "WHERE b.created_at >= ? AND b.created_at <= ? GROUP BY DATE(b.created_at) ORDER BY sale_date DESC"
);
$stmt->execute([$fromDateTime, $toDateTime]);
$dailySales = $stmt->fetchAll(PDO::FETCH_ASSOC);

$relPath = '../../';
$pageTitle = 'Sales Reports';
$pageSubtitle = 'View and analyze your sales performance';
$extraCss = ['cashier/reports/reports.css'];
$extraJs = ['cashier/reports/reports.js'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="ib-filter-bar glass">
    <div class="filter-row">
        <label>
            From Date:
            <input type="date" id="dateFrom" value="<?= htmlspecialchars($dateFromSafe) ?>">
        </label>
        <label>
            To Date:
            <input type="date" id="dateTo" value="<?= htmlspecialchars($dateToSafe) ?>">
        </label>
        <button id="applyDateFilter" class="ib-primary-btn">Apply Filter</button>
        <button id="resetDateFilter" class="ib-secondary-btn">Reset</button>
        <button id="refreshReport" class="ib-secondary-btn">Refresh</button>
        <button id="exportReport" class="ib-secondary-btn">Export</button>
    </div>
</div>

<div class="ib-stats-grid ib-stats-glass">
    <div class="ib-stat-card glass">
        <div class="ib-stat-icon blue"><i class="fa fa-receipt"></i></div>
        <div>
            <h3><?= (int)$totalBills ?></h3>
            <p>Total Bills</p>
            <small class="ib-trend">Invoices generated</small>
        </div>
    </div>
    <div class="ib-stat-card glass">
        <div class="ib-stat-icon green"><i class="fa fa-money-bill-wave"></i></div>
        <div>
            <h3>₹<?= number_format($totalRevenue, 2) ?></h3>
            <p>Total Revenue</p>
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
        <div class="ib-stat-icon amber"><i class="fa fa-chart-line"></i></div>
        <div>
            <h3>₹<?= number_format($averageBillValue, 2) ?></h3>
            <p>Average Bill</p>
            <small class="ib-trend">Per transaction</small>
        </div>
    </div>
</div>

<div class="ib-card ib-table-card glass">
    <div class="ib-card-header">
        <div>
            <h2>Daily Sales Summary</h2>
            <p>Breakdown of sales by day during the selected period.</p>
        </div>
    </div>
    <div class="ib-table-responsive">
        <table class="ib-data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Bills</th>
                    <th>Items Sold</th>
                    <th>Daily Revenue</th>
                    <th>Average Sale</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="dailySalesTableBody">
                <?php if (empty($dailySales)): ?>
                    <tr>
                        <td colspan="6">
                            <div class="ib-empty-state">
                                <i class="fa fa-chart-bar fa-3x"></i>
                                <h3>No sales data available</h3>
                                <p>No sales found for the selected period.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dailySales as $day): ?>
                        <?php $avgSale = (int)$day['bill_count'] > 0 ? $day['daily_revenue'] / $day['bill_count'] : 0; ?>
                        <tr>
                            <td>
                                <strong><?= date('d M Y', strtotime($day['sale_date'])) ?></strong>
                                <div class="muted"><?= date('l', strtotime($day['sale_date'])) ?></div>
                            </td>
                            <td><span class="ib-badge"><?= (int)$day['bill_count'] ?></span></td>
                            <td><?= (int)$day['items_sold'] ?></td>
                            <td class="ib-currency">₹<?= number_format($day['daily_revenue'], 2) ?></td>
                            <td>₹<?= number_format($avgSale, 2) ?></td>
                            <td>
                                <button type="button" class="ib-icon-btn view-details" data-date="<?= htmlspecialchars($day['sale_date']) ?>" title="View Details"><i class="fa fa-eye"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="toastContainer" class="toast-container"></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
