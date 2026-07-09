<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: ../../authentication/login/login.html");
    exit();

}

require_once "../../backend/config/database.php";

/* Database Connection */

$db = new Database();
$conn = $db->connect();


/* ===============================
   Dashboard Statistics
================================ */

/* Total Products */

$totalProducts = $conn->query("
SELECT COUNT(*) FROM products
")->fetchColumn();

/* Total Employees */

$totalEmployees = $conn->query("
SELECT COUNT(*) FROM employees
")->fetchColumn();

/* Total Bills */

$totalBills = $conn->query("
SELECT COUNT(*) FROM bills
")->fetchColumn();

/* Total Revenue */

$totalRevenue = $conn->query("
SELECT IFNULL(SUM(total),0)
FROM bills
")->fetchColumn();

/* Low Stock Products */

$lowStock = $conn->query("
SELECT
product_name,
stock,
minimum_stock
FROM products
WHERE stock <= minimum_stock
ORDER BY stock ASC
LIMIT 5
");

/* Recent Bills */

$recentBills = $conn->query("
SELECT
bill_id,
customer_name,
total,
payment_method,
created_at
FROM bills
ORDER BY bill_id DESC
LIMIT 5
");

/* =====================================
   Top Selling Products
===================================== */

$topProducts = $conn->query("
SELECT
    p.product_name,
    c.category_name,
    SUM(bi.quantity) AS sold_units,
    SUM(bi.subtotal) AS revenue
FROM bill_items bi
INNER JOIN products p
    ON bi.product_id = p.product_id
INNER JOIN categories c
    ON p.category_id = c.category_id
GROUP BY
    p.product_id,
    p.product_name,
    c.category_name
ORDER BY sold_units DESC
LIMIT 5
");

/* =====================================
   Recent Activity
===================================== */

$recentActivity = $conn->query("

SELECT
'Invoice Created' AS activity,
CONCAT('Invoice #', bill_id, ' created') AS description,
created_at,
'receipt_long' AS icon,
'success' AS color
FROM bills

UNION ALL

SELECT
'Product Added',
CONCAT(product_name,' added to inventory'),
created_at,
'inventory_2',
'primary'
FROM products

UNION ALL

SELECT
'Employee Joined',
CONCAT(full_name,' joined the company'),
created_at,
'badge',
'secondary'
FROM employees

ORDER BY created_at DESC

LIMIT 8

");

/* =====================================
   Notifications
===================================== */

$notifications = $conn->query("
SELECT
title,
message,
created_at
FROM notifications
ORDER BY created_at DESC
LIMIT 5
");

/* Monthly Sales */

$monthlySales = array_fill(0, 12, 0);

$result = $conn->query("
SELECT
MONTH(created_at) AS month,
SUM(total) AS revenue
FROM bills
GROUP BY MONTH(created_at)
");

while($row = $result->fetch(PDO::FETCH_ASSOC))
{
    $monthlySales[$row["month"] - 1] = (float)$row["revenue"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>InBill | Dashboard</title>

    <!-- Global CSS -->
    <link rel="stylesheet" href="../../assets/css/variables.css">
    <link rel="stylesheet" href="../../assets/css/global.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">

    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="dashboard.css">

    <!-- Google Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

</head>

<body>

<div class="ib-dashboard">

<!-- ==========================================================
     SIDEBAR
========================================================== -->

<aside class="ib-sidebar">

    <!-- Logo -->

    <div class="ib-sidebar-header">

        <img
            src="../../assets/logo/logo.png"
            alt="InBill Logo"
            class="ib-sidebar-logo">

    </div>

    <!-- Scrollable Navigation -->

    <div class="ib-sidebar-scroll">

        <nav class="ib-sidebar-menu">

            <a href="../dashboard/dashboard.php"  class="active">

                <span class="material-icons">
                    dashboard
                </span>

                <span>Dashboard</span>

            </a>

            <a href="../inventory/index.php">

    <span class="material-icons">
        inventory_2
    </span>

    <span>Products</span>

</a>

            <a href="../categories/index.php">

                <span class="material-icons">
                    category
                </span>

                <span>Categories</span>

            </a>

            <a href="../billing/index.php">

                <span class="material-icons">
                    receipt_long
                </span>

                <span>Billing</span>

            </a>

            <a href="../customers/index.php">

                <span class="material-icons">
                    groups
                </span>

                <span>Customers</span>

            </a>

            <a href="../employees/index.php">

                <span class="material-icons">
                    badge
                </span>

                <span>Employees</span>

            </a>

            <a href="../attendance/index.php">

                <span class="material-icons">
                    fact_check
                </span>

                <span>Attendance</span>

            </a>

            <a href="../reports/index.php">

                <span class="material-icons">
                    bar_chart
                </span>

                <span>Reports</span>

            </a>

            <a href="../settings/index.php">

                <span class="material-icons">
                    settings
                </span>

                <span>Settings</span>

            </a>

        </nav>

    </div>

    <!-- User Profile -->

    <div class="ib-sidebar-user">

        <img
            src="../../assets/images/avatar-placeholder.png"
            alt="Administrator">

        <div class="ib-user-info">

            <h4>Administrator</h4>

            <p>Admin</p>

            <span class="ib-online-status">

                <span class="ib-status-dot"></span>

                Online

            </span>

        </div>

    </div>

</aside>


    <!-- Main -->

    <main class="ib-main">

        <header class="ib-topbar">

            <h1>Dashboard</h1>

            <div class="ib-top-actions">

    <span class="material-icons ib-notification-btn">
    notifications
    </span>

    <span class="material-icons ib-theme-btn">
    dark_mode
    </span>

</div>

        </header>

       <div class="ib-notification-panel">

    <h3>Notifications</h3>

    <?php if($notifications->rowCount() > 0): ?>

        <?php while($note = $notifications->fetch(PDO::FETCH_ASSOC)): ?>

            <div class="ib-note">

                <strong>
                    <?= htmlspecialchars($note["title"]) ?>
                </strong>

                <p>
                    <?= htmlspecialchars($note["message"]) ?>
                </p>

                <small>
                    <?= date("d M Y h:i A", strtotime($note["created_at"])) ?>
                </small>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No notifications available.</p>

    <?php endif; ?>

</div>

        <section class="ib-dashboard-content">

    <!-- Statistics -->

<!-- ==========================================
     Statistics Cards
========================================== -->

<div class="ib-stats-grid">

    <!-- Total Products -->
    <div class="ib-stat-card">

        <span class="material-icons">inventory_2</span>

        <div>

           <h3 data-value="<?= $totalProducts ?>">
    <?= number_format($totalProducts) ?>
</h3>

            <p>Total Products</p>

        </div>

    </div>

    <!-- Total Revenue -->
    <div class="ib-stat-card">

        <span class="material-icons">payments</span>

        <div>

            <h3 data-value="<?= $totalRevenue ?>">
    ₹<?= number_format($totalRevenue,2) ?>
</h3>

            <p>Total Revenue</p>

        </div>

    </div>

    <!-- Total Bills -->
    <div class="ib-stat-card">

        <span class="material-icons">receipt_long</span>

        <div>

            <h3 data-value="<?= $totalBills ?>">
    <?= number_format($totalBills) ?>
</h3>

            <p>Total Bills</p>

        </div>

    </div>

    <!-- Total Employees -->
    <div class="ib-stat-card">

        <span class="material-icons">groups</span>

        <div>

            <h3 data-value="<?= $totalEmployees ?>">
    <?= number_format($totalEmployees) ?>
</h3>

            <p>Total Employees</p>

        </div>

    </div>

</div>

<!-- ==========================================
     Row 1
========================================== -->

<div class="ib-grid-two">

    <section class="ib-card ib-chart-card">

        <div class="ib-card-header">

            <h2>Sales Overview</h2>

            <button class="ib-primary-btn">View Report</button>

        </div>

        <div class="ib-chart-container">

            <canvas id="salesChart"></canvas>

        </div>

    </section>

    <section class="ib-card">

        <div class="ib-card-header">

            <h2>Quick Actions</h2>

        </div>

        <div class="ib-actions">

            <button>Add Product</button>

            <button>Create Bill</button>

            <button>Add Customer</button>

            <button>View Reports</button>

        </div>

    </section>

</div>

<!-- ==========================================
     Row 2
========================================== -->

<div class="ib-grid-two">

<section class="ib-card">

<div class="ib-card-header">

<h2>Recent Sales</h2>

<button class="ib-primary-btn">

View All

</button>

</div>

<table class="ib-sales-table">

<thead>

<tr>

<th>Invoice</th>
<th>Customer</th>
<th>Date</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>



<?php if ($recentBills->rowCount() > 0): ?>

<?php while($bill = $recentBills->fetch(PDO::FETCH_ASSOC)): ?>

<tr>

    <td>INV-<?= str_pad($bill["bill_id"],4,"0",STR_PAD_LEFT) ?></td>

    <td><?= htmlspecialchars($bill["customer_name"]) ?></td>

    <td><?= date("d M Y", strtotime($bill["created_at"])) ?></td>

    <td>₹<?= number_format($bill["total"],2) ?></td>

    <td>

        <span class="ib-status paid">

            <?= htmlspecialchars($bill["payment_method"]) ?>

        </span>

    </td>

    <td>

        <button class="ib-table-btn">

            View

        </button>

    </td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

    <td colspan="6" style="text-align:center;padding:25px;">

        No Bills Found

    </td>

</tr>

<?php endif; ?>


</tbody>

</table>

</section>

<section class="ib-card">

<div class="ib-card-header">

<h2>Low Stock Products</h2>

<button class="ib-primary-btn">

View Inventory

</button>

</div>

<table class="ib-sales-table">

<thead>

<tr>

<th>Product</th>
<th>Stock Left</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php if($lowStock->rowCount() > 0): ?>

<?php while($product = $lowStock->fetch(PDO::FETCH_ASSOC)): ?>

<tr>

    <td><?= htmlspecialchars($product["product_name"]) ?></td>

    <td><?= $product["stock"] ?></td>

    <td>

        <?php if($product["stock"] == 0): ?>

            <span class="ib-status danger">
                Out of Stock
            </span>

        <?php elseif($product["stock"] <= 2): ?>

            <span class="ib-status danger">
                Critical
            </span>

        <?php else: ?>

            <span class="ib-status pending">
                Low
            </span>

        <?php endif; ?>

    </td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="3" style="text-align:center;padding:25px;">

No Low Stock Products

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</section>

</div>

<!-- ==========================================
     Row 3
========================================== -->

<div class="ib-grid-two">

<section class="ib-card">

<div class="ib-card-header">

<h2>Top Selling Products</h2>

<button class="ib-primary-btn">

View All

</button>

</div>

<table class="ib-sales-table">

<thead>

<tr>

<th>Rank</th>
<th>Product</th>
<th>Category</th>
<th>Sold</th>
<th>Revenue</th>

</tr>

</thead>

<tbody>


<?php

$rank = 1;

while($product = $topProducts->fetch(PDO::FETCH_ASSOC)):

    switch($rank){

        case 1:
            $position = "🥇 #1";
            break;

        case 2:
            $position = "🥈 #2";
            break;

        case 3:
            $position = "🥉 #3";
            break;

        default:
            $position = "#".$rank;

    }

?>

<tr>

    <td><?= $position ?></td>

    <td><?= htmlspecialchars($product["product_name"]) ?></td>

    <td><?= htmlspecialchars($product["category_name"]) ?></td>

    <td><?= number_format($product["sold_units"]) ?> Units</td>

    <td>₹<?= number_format($product["revenue"],2) ?></td>

</tr>

<?php

$rank++;

endwhile;

?>

<?php if($rank == 1): ?>

<tr>

    <td colspan="5" style="text-align:center;">

        No Sales Data Available

    </td>

</tr>

<?php endif; ?>


</tbody>

</table>

</section>

<section class="ib-card">

<div class="ib-card-header">

<h2>Recent Activity</h2>

<button class="ib-primary-btn">
View Logs
</button>

</div>

<div class="ib-activity-list">

<?php while($activity = $recentActivity->fetch(PDO::FETCH_ASSOC)): ?>

<div class="ib-activity-item">

<div class="ib-activity-icon <?= $activity["color"] ?>">

<span class="material-icons">
<?= $activity["icon"] ?>
</span>

</div>

<div class="ib-activity-content">

<h4><?= htmlspecialchars($activity["description"]) ?></h4>

<p><?= date("d M Y h:i A", strtotime($activity["created_at"])) ?></p>

</div>

</div>

<?php endwhile; ?>

</div>

</section>

</section>

    </main>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const monthlySales = <?= json_encode($monthlySales) ?>;

</script>

<script src="dashboard.js"></script>

</body>
</html>