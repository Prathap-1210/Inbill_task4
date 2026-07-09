<?php

/* ==========================================================
   INBILL
   BILLING MANAGEMENT
========================================================== */

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../../authentication/login/login.php");
    exit();

}

require_once "../../backend/config/database.php";

$db = new Database();
$conn = $db->connect();

/* ==========================================================
   DASHBOARD STATISTICS
========================================================== */


$totalProducts = $conn->query("
SELECT COUNT(*)
FROM products
")->fetchColumn();

$totalCustomers = 1;

$todayBills = $conn->query("
SELECT COUNT(*)
FROM bills
WHERE DATE(created_at)=CURDATE()
")->fetchColumn();

$todayRevenue = $conn->query("
SELECT IFNULL(SUM(total),0)
FROM bills
WHERE DATE(created_at)=CURDATE()
")->fetchColumn();

$lowStockProducts = $conn->query("
SELECT COUNT(*)
FROM products
WHERE stock<=minimum_stock
")->fetchColumn();

/* ==========================================================
   CUSTOMER INFORMATION
========================================================== */

/*
|--------------------------------------------------------------------------
| Customer Module Removed
|--------------------------------------------------------------------------
| InBill does not maintain customer records.
| Every bill is generated for a Walk-in Customer.
*/

$customerName = "Walk-in Customer";

/* ==========================================================
   PRODUCT LIST
========================================================== */

$products = $conn->query("
SELECT
p.product_id,
p.product_name,
p.barcode,
p.selling_price,
p.stock,
c.category_name
FROM products p
LEFT JOIN categories c
ON c.category_id=p.category_id
WHERE p.stock>0
ORDER BY p.product_name
");

/* ==========================================================
   INVOICE NUMBER
========================================================== */

$invoiceNumber = "INV-" .
date("Ymd") .
"-" .
str_pad(rand(1,9999),4,"0",STR_PAD_LEFT);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

InBill | Billing

</title>

<!-- Google Font -->

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<!-- Material Icons -->

<link
href="https://fonts.googleapis.com/icon?family=Material+Icons"
rel="stylesheet">

<!-- Font Awesome -->

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<!-- Global CSS -->

<link
rel="stylesheet"
href="../../assets/css/variables.css">

<link
rel="stylesheet"
href="../../assets/css/global.css">

<link
rel="stylesheet"
href="../../assets/css/animations.css">

<link
rel="stylesheet"
href="../dashboard/dashboard.css">

<link
rel="stylesheet"
href="billing.css">

</head>

<body>

<div class="ib-dashboard">

<!-- ==========================================================
     SIDEBAR
========================================================== -->

<aside class="ib-sidebar">

<div class="ib-sidebar-header">

<img
src="../../assets/logo/logo.png"
alt="InBill Logo"
class="ib-sidebar-logo">

</div>

<div class="ib-sidebar-scroll">

<nav class="ib-sidebar-menu">

<a href="../dashboard/dashboard.php">

<span class="material-icons">

dashboard

</span>

<span>

Dashboard

</span>

</a>

<a href="../inventory/index.php">

<span class="material-icons">

inventory_2

</span>

<span>

Products

</span>

</a>

<a href="../categories/index.php">

<span class="material-icons">

category

</span>

<span>

Categories

</span>

</a>

<a
href="../billing/index.php"
class="active">

<span class="material-icons">

receipt_long

</span>

<span>

Billing

</span>

</a>

<a href="../customers/index.php">

<span class="material-icons">

groups

</span>

<span>

Customers

</span>

</a>

<a href="../employees/index.php">

<span class="material-icons">

badge

</span>

<span>

Employees

</span>

</a>

<a href="../attendance/index.php">

<span class="material-icons">

fact_check

</span>

<span>

Attendance

</span>

</a>

<a href="../reports/index.php">

<span class="material-icons">

bar_chart

</span>

<span>

Reports

</span>

</a>

<a href="../settings/index.php">

<span class="material-icons">

settings

</span>

<span>

Settings

</span>

</a>

</nav>

</div>

<div class="ib-sidebar-user">

<img
src="../../assets/images/avatar-placeholder.png"
alt="Administrator">

<div class="ib-user-info">

<h4>

Administrator

</h4>

<p>

Admin

</p>

<span class="ib-online-status">

<span class="ib-status-dot"></span>

Online

</span>

</div>

</div>

</aside>

<!-- ==========================================================
     MAIN CONTENT
========================================================== -->

<div class="ib-main">

<header class="ib-topbar">

<h1>

Billing Management

</h1>

<div class="ib-top-actions">

<span
id="notificationBtn"
class="material-icons ib-notification-btn">

notifications

</span>

<span
id="themeBtn"
class="material-icons ib-theme-btn">

dark_mode

</span>

</div>

</header>

<div class="ib-dashboard-content">

<!-- ==========================================================
     PAGE HEADER
========================================================== -->

<div class="ib-page-header">

<div>

<h1>

Point Of Sale

</h1>

<p>

Create invoices, manage customer billing and process payments efficiently.

</p>

</div>

<div class="ib-header-buttons">

<button
id="refreshBilling"
class="ib-secondary-btn">

<span class="material-icons">

refresh

</span>

Refresh

</button>

<button
id="newBillBtn"
class="ib-primary-btn">

<span class="material-icons">

add_shopping_cart

</span>

New Bill

</button>

</div>

</div>

<!-- ==========================================================
     BILLING STATISTICS
========================================================== -->

<div class="ib-stats-grid">

<div class="ib-stat-card">

<div class="ib-stat-icon blue">

<span class="material-icons">

receipt_long

</span>

</div>

<div class="ib-stat-info">

<h2>

<?= $todayBills ?>

</h2>

<p>

Today's Bills

</p>

</div>

</div>

<div class="ib-stat-card">

<div class="ib-stat-icon green">

<span class="material-icons">

payments

</span>

</div>

<div class="ib-stat-info">

<h2>

₹<?= number_format($todayRevenue,2) ?>

</h2>

<p>

Today's Revenue

</p>

</div>

</div>

<div class="ib-stat-card">

<div class="ib-stat-icon orange">

<span class="material-icons">

inventory_2

</span>

</div>

<div class="ib-stat-info">

<h2>

<?= $totalProducts ?>

</h2>

<p>

Available Products

</p>

</div>

</div>

<div class="ib-stat-card">

<div class="ib-stat-icon purple">

<span class="material-icons">

person

</span>

</div>

<div class="ib-stat-info">

<h2>

Walk-in

</h2>

<p>

Customer Mode

</p>

</div>

</div>

<div class="ib-stat-card">

<div class="ib-stat-icon red">

<span class="material-icons">

warning

</span>

</div>

<div class="ib-stat-info">

<h2>

<?= $lowStockProducts ?>

</h2>

<p>

Low Stock Items

</p>

</div>

</div>

</div>

<!-- ==========================================================
     BILLING CONTENT
========================================================== -->

<div class="ib-billing-layout">

<!-- ==========================================================
     LEFT PANEL
========================================================== -->

<div class="ib-billing-left">

<!-- Customer Information -->

<div class="ib-card">

<div class="ib-card-header">

<h2>

Customer Information

</h2>

</div>

<div class="ib-form-grid">

<div class="ib-form-group">

<label>

Customer

</label>

<input

type="text"

id="customerName"

value="Walk-in Customer"

readonly>

</div>

<div class="ib-form-group">

<label>

Invoice Number

</label>

<input

type="text"

id="invoiceNumber"

value="<?= htmlspecialchars($invoiceNumber); ?>"

readonly>

</div>

<div class="ib-form-group">

<label>

Billing Date

</label>

<input

type="text"

value="<?= date('d M Y'); ?>"

readonly>

</div>

<div class="ib-form-group">

<label>

Cashier

</label>

<input

type="text"

value="<?= htmlspecialchars($_SESSION['username'] ?? 'Administrator'); ?>"

readonly>

</div>

</div>

</div>

<!-- ==========================================================
     PRODUCT SEARCH
========================================================== -->

<div class="ib-card">

<div class="ib-card-header">

<h2>

Add Products

</h2>

</div>

<div class="ib-product-search">

<div class="ib-search-box">

<span class="material-icons">

qr_code_scanner

</span>

<input

type="text"

id="barcodeSearch"

placeholder="Scan Barcode">

</div>

<div class="ib-search-box">

<span class="material-icons">

search

</span>

<input

type="text"

id="productSearch"

placeholder="Search Product">

</div>

</div>

<div class="ib-product-list">

<table class="ib-product-table">

<thead>

<tr>

<th>Product</th>

<th>Category</th>

<th>Price</th>

<th>Stock</th>

<th></th>

</tr>

</thead>

<tbody>

<?php while($product = $products->fetch(PDO::FETCH_ASSOC)): ?>

<tr>

<td>

<strong>

<?= htmlspecialchars($product['product_name']); ?>

</strong>

<br>

<small>

<?= htmlspecialchars($product['barcode']); ?>

</small>

</td>

<td>

<?= htmlspecialchars($product['category_name']); ?>

</td>

<td>

₹<?= number_format($product['selling_price'],2); ?>

</td>

<td>

<?= $product['stock']; ?>

</td>

<td>

<button

class="ib-table-btn ib-add-product"

data-id="<?= $product['product_id']; ?>"

data-name="<?= htmlspecialchars($product['product_name']); ?>"

data-price="<?= $product['selling_price']; ?>"

data-stock="<?= $product['stock']; ?>">

<span class="material-icons">

add

</span>

</button>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

<!-- ==========================================================
     RIGHT PANEL STARTS
========================================================== -->

<div class="ib-billing-right">

<div class="ib-card">

<div class="ib-card-header">

<h2>

Current Bill

</h2>

</div>

<table class="ib-cart-table">

<thead>

<tr>

<th>Product</th>

<th>Qty</th>

<th>Price</th>

<th>Total</th>

<th></th>

</tr>

</thead>

<tbody id="billingCart">

<!-- JavaScript will populate this -->

</tbody>


</table>

<!-- ==========================================================
     BILL SUMMARY
========================================================== -->

<div class="ib-bill-summary">

<div class="ib-summary-row">

<span>

Subtotal

</span>

<strong id="subtotalAmount">

₹0.00

</strong>

</div>

<div class="ib-summary-row">

<span>

GST (18%)

</span>

<strong id="gstAmount">

₹0.00

</strong>

</div>

<div class="ib-summary-row">

<span>

Discount

</span>

<div class="ib-discount-box">

<input

type="number"

id="discount"

min="0"

value="0"

placeholder="0">

</div>

</div>

<div class="ib-summary-row ib-grand-total">

<span>

Grand Total

</span>

<strong id="grandTotal">

₹0.00

</strong>

</div>

</div>

<!-- ==========================================================
     PAYMENT DETAILS
========================================================== -->

<div class="ib-payment-card">

<h3>

Payment Details

</h3>

<div class="ib-form-group">

<label>

Payment Method

</label>

<select id="paymentMethod">

<option value="Cash">

Cash

</option>

<option value="UPI">

UPI

</option>

<option value="Card">

Card

</option>

<option value="Net Banking">

Net Banking

</option>

<option value="Wallet">

Wallet

</option>

</select>

</div>

<div class="ib-form-group">

<label>

Amount Received

</label>

<input

type="number"

step="0.01"

id="amountReceived"

placeholder="Enter Amount">

</div>

<div class="ib-form-group">

<label>

Balance Return

</label>

<input

type="text"

id="balanceAmount"

value="₹0.00"

readonly>

</div>

<div class="ib-form-group">

<label>

Bill Notes

</label>

<textarea

id="billNotes"

rows="4"

placeholder="Optional notes..."></textarea>

</div>

</div>

<!-- ==========================================================
     QUICK ACTIONS
========================================================== -->

<div class="ib-billing-actions">

<button

id="clearBill"

class="ib-secondary-btn">

<span class="material-icons">

delete_sweep

</span>

Clear Bill

</button>

<button

id="holdBill"

class="ib-secondary-btn">

<span class="material-icons">

pause_circle

</span>

Hold

</button>

<button

id="previewInvoice"

class="ib-secondary-btn">

<span class="material-icons">

preview

</span>

Preview

</button>

<button

id="completeSale"

class="ib-primary-btn">

<span class="material-icons">

payments

</span>

Complete Sale

</button>

</div>

</div>

</div>

<!-- ==========================================================
     RECENT TRANSACTIONS
========================================================== -->

<div class="ib-table-card">

<div class="ib-table-header">

<div>

<h2>

Recent Transactions

</h2>

<p>

Latest invoices generated today.

</p>

</div>

<button

id="refreshTransactions"

class="ib-secondary-btn">

<span class="material-icons">

refresh

</span>

Refresh

</button>

</div>

<div class="ib-table-responsive">

<table class="ib-sales-table">

<thead>

<tr>

<th>

Invoice

</th>

<th>

Customer

</th>

<th>

Items

</th>

<th>

Amount

</th>

<th>

Payment

</th>

<th>

Status

</th>

<th>

Action

</th>

</tr>

</thead>

<tbody id="recentBillsTable">

<!-- Billing.js will populate this table -->

<tr>

<td colspan="7">

<div class="ib-empty-state">

<span class="material-icons">

receipt_long

</span>

<h3>

No Bills Available

</h3>

<p>

Generated invoices will appear here.

</p>

</div>

</td>

</tr>

</tbody>

</table>

</div>

</div>

<!-- ==========================================================
     INVOICE PREVIEW MODAL
========================================================== -->

<div
id="invoicePreviewModal"
class="ib-modal">

    <div class="ib-modal-content ib-invoice-modal">

        <div class="ib-modal-header">

            <h2>

                Invoice Preview

            </h2>

            <button
                type="button"
                id="closeInvoicePreview"
                class="ib-modal-close">

                <span class="material-icons">

                    close

                </span>

            </button>

        </div>

        <div
            id="invoicePreviewContent"
            class="ib-invoice-preview">

            <!-- Invoice generated dynamically -->

        </div>

        <div class="ib-modal-footer">

            <button
                id="printInvoice"
                class="ib-secondary-btn">

                <span class="material-icons">

                    print

                </span>

                Print

            </button>

            <button
                id="downloadInvoice"
                class="ib-secondary-btn">

                <span class="material-icons">

                    download

                </span>

                Download PDF

            </button>

            <button
                id="closeInvoice"
                class="ib-primary-btn">

                Close

            </button>

        </div>

    </div>

</div>

<!-- ==========================================================
     PAYMENT SUCCESS MODAL
========================================================== -->

<div
id="paymentSuccessModal"
class="ib-modal">

    <div class="ib-success-modal">

        <div class="ib-success-icon">

            <span class="material-icons">

                check_circle

            </span>

        </div>

        <h2>

            Payment Successful

        </h2>

        <p>

            Invoice generated successfully.

        </p>

        <div class="ib-success-actions">

            <button
                id="newInvoiceBtn"
                class="ib-primary-btn">

                <span class="material-icons">

                    add

                </span>

                New Invoice

            </button>

            <button
                id="successPrintBtn"
                class="ib-secondary-btn">

                <span class="material-icons">

                    print

                </span>

                Print

            </button>

        </div>

    </div>

</div>

<!-- ==========================================================
     LOADING OVERLAY
========================================================== -->

<div
id="loadingOverlay"
class="ib-loading-overlay">

    <div class="ib-loader-box">

        <div class="ib-loader"></div>

        <h3>

            Processing Payment...

        </h3>

        <p>

            Please wait while your invoice is generated.

        </p>

    </div>

</div>

<!-- ==========================================================
     TOAST CONTAINER
========================================================== -->

<div
id="toastContainer"
class="ib-toast-container">

</div>

<!-- ==========================================================
     BARCODE SCANNER MODAL
========================================================== -->

<div
id="barcodeScannerModal"
class="ib-modal">

    <div class="ib-modal-content">

        <div class="ib-modal-header">

            <h2>

                Barcode Scanner

            </h2>

            <button
                class="ib-modal-close"
                id="closeBarcodeScanner">

                <span class="material-icons">

                    close

                </span>

            </button>

        </div>

        <div class="ib-scanner-area">

            <span class="material-icons">

                qr_code_scanner

            </span>

            <p>

                Barcode scanner integration will be handled in
                <strong>billing.js</strong>.

            </p>

        </div>

    </div>

</div>

<!-- ==========================================================
     FLOATING CHECKOUT BUTTON
========================================================== -->

<button
id="floatingCheckoutButton"
class="ib-floating-button"
title="Checkout">

    <span class="material-icons">

        shopping_cart_checkout

    </span>

</button>

<!-- ==========================================================
     FLOATING SCAN BUTTON
========================================================== -->

<button
id="floatingScannerButton"
class="ib-floating-button secondary"
title="Scan Barcode">

    <span class="material-icons">

        qr_code_scanner

    </span>

</button>

</div>

</div>

<!-- ==========================================================
     JAVASCRIPT
========================================================== -->

<script>

const invoiceNumber =
"<?= $invoiceNumber ?>";

const todayDate =
"<?= date('Y-m-d') ?>";

</script>

<script src="billing.js"></script>

</body>

</html>