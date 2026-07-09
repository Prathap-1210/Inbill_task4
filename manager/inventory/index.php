<?php

/* ==========================================================
   INBILL
   PRODUCT MANAGEMENT
========================================================== */

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: ../../authentication/login/login.php");
    exit();

}

require_once "../../backend/config/database.php";

$db = new Database();
$conn = $db->connect();

/* ==========================================================
   DASHBOARD COUNTS
========================================================== */

$totalProducts = $conn->query("
SELECT COUNT(*) FROM products
")->fetchColumn();

$totalCategories = $conn->query("
SELECT COUNT(*) FROM categories
")->fetchColumn();

$lowStockProducts = $conn->query("
SELECT COUNT(*)
FROM products
WHERE stock<=minimum_stock
AND stock>0
")->fetchColumn();

$outOfStockProducts = $conn->query("
SELECT COUNT(*)
FROM products
WHERE stock=0
")->fetchColumn();

$totalInventoryValue = $conn->query("
SELECT
IFNULL(SUM(stock*buying_price),0)
FROM products
")->fetchColumn();

$todayProducts = $conn->query("
SELECT COUNT(*)
FROM products
WHERE DATE(created_at)=CURDATE()
")->fetchColumn();

/* ==========================================================
   CATEGORY LIST
========================================================== */

$categories = $conn->query("
SELECT *
FROM categories
ORDER BY category_name
");

/* ==========================================================
   PRODUCT LIST
========================================================== */

$products = $conn->query("

SELECT

p.*,

c.category_name

FROM products p

LEFT JOIN categories c

ON c.category_id=p.category_id

ORDER BY p.created_at DESC

");

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

INBILL | Product Management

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

<!-- CSS -->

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
href="inventory.css">

</head>

<body>

<!-- ==========================================================
     MAIN LAYOUT
========================================================== -->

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

            <a href="../dashboard/dashboard.php">

                <span class="material-icons">
                    dashboard
                </span>

                <span>Dashboard</span>

            </a>

            <a href="../inventory/index.php" class="active">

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

<!-- ==========================================================
     MAIN CONTENT
========================================================== -->

<div class="ib-main">

<!-- ==========================================================
     TOPBAR
========================================================== -->
<header class="ib-topbar">

    <h1>Product Management</h1>
        <div class="ib-top-actions">

            <span id="notificationBtn"
                  class="material-icons ib-notification-btn">
                notifications
            </span>

            <span id="themeBtn"
                class="material-icons ib-theme-btn">
                dark_mode
            </span>

        </div>

</header>

<!-- ==========================================================
     PAGE CONTENT
========================================================== -->

<div class="ib-dashboard-content">

<!-- ==========================================================
     PAGE HEADER
========================================================== -->

<div class="ib-page-header">

<div>

<h1>

Products

</h1>

<p>

Manage products, monitor stock levels and maintain inventory.

</p>

</div>

<div class="ib-header-buttons">

<button
id="refreshTable"
class="ib-secondary-btn">

<span class="material-icons">

refresh

</span>

Refresh

</button>

<button
id="addProductBtn"
class="ib-primary-btn">

<span class="material-icons">

add

</span>

Add Product

</button>

</div>

</div>

<!-- ==========================================================
     STATISTICS CARDS
========================================================== -->

<div class="ib-stats-grid">

    <div class="ib-stat-card">

        <div class="ib-stat-icon blue">

            <span class="material-icons">

                inventory_2

            </span>

        </div>

        <div class="ib-stat-info">

            <h2>

                <?php echo $totalProducts; ?>

            </h2>

            <p>

                Total Products

            </p>

        </div>

    </div>

    <div class="ib-stat-card">

        <div class="ib-stat-icon purple">

            <span class="material-icons">

                category

            </span>

        </div>

        <div class="ib-stat-info">

            <h2>

                <?php echo $totalCategories; ?>

            </h2>

            <p>

                Categories

            </p>

        </div>

    </div>

    <div class="ib-stat-card">

        <div class="ib-stat-icon orange">

            <span class="material-icons">

                warning

            </span>

        </div>

        <div class="ib-stat-info">

            <h2>

                <?php echo $lowStockProducts; ?>

            </h2>

            <p>

                Low Stock

            </p>

        </div>

    </div>

    <div class="ib-stat-card">

        <div class="ib-stat-icon red">

            <span class="material-icons">

                cancel

            </span>

        </div>

        <div class="ib-stat-info">

            <h2>

                <?php echo $outOfStockProducts; ?>

            </h2>

            <p>

                Out Of Stock

            </p>

        </div>

    </div>

    <div class="ib-stat-card">

        <div class="ib-stat-icon green">

            <span class="material-icons">

                currency_rupee

            </span>

        </div>

        <div class="ib-stat-info">

            <h2>

                ₹<?php echo number_format($totalInventoryValue,2); ?>

            </h2>

            <p>

                Inventory Value

            </p>

        </div>

    </div>

    <div class="ib-stat-card">

        <div class="ib-stat-icon cyan">

            <span class="material-icons">

                today

            </span>

        </div>

        <div class="ib-stat-info">

            <h2>

                <?php echo $todayProducts; ?>

            </h2>

            <p>

                Added Today

            </p>

        </div>

    </div>

</div>

<!-- ==========================================================
     FILTER CARD
========================================================== -->

<div class="ib-filter-card">

    <div class="ib-filter-header">

        <div>

            <h2>

                Search Products

            </h2>

            <p>

                Quickly locate products using filters.

            </p>

        </div>

    </div>

    <div class="ib-filter-grid">

        <!-- Search -->

        <div class="ib-form-group">

            <label>

                Search

            </label>

            <div class="ib-search-box">

                <span class="material-icons">

                    search

                </span>

                <input

                    type="text"

                    id="productSearch"

                    placeholder="Search by product name or barcode">

            </div>

        </div>

        <!-- Category -->

        <div class="ib-form-group">

            <label>

                Category

            </label>

            <select

                id="categoryFilter">

                <option value="">

                    All Categories

                </option>

                <?php

                while($category=$categories->fetch(PDO::FETCH_ASSOC)){

                ?>

                <option

                    value="<?php echo $category['category_id']; ?>">

                    <?php

                    echo htmlspecialchars($category['category_name']);

                    ?>

                </option>

                <?php

                }

                ?>

            </select>

        </div>

        <!-- Status -->

        <div class="ib-form-group">

            <label>

                Stock Status

            </label>

            <select

                id="statusFilter">

                <option value="">

                    All Status

                </option>

                <option value="In Stock">

                    In Stock

                </option>

                <option value="Low Stock">

                    Low Stock

                </option>

                <option value="Out Of Stock">

                    Out Of Stock

                </option>

            </select>

        </div>

        <!-- Reset -->

        <div class="ib-form-group">

            <label>

                &nbsp;

            </label>

            <button

                id="resetFilters"

                class="ib-secondary-btn">

                <span class="material-icons">

                    restart_alt

                </span>

                Reset Filters

            </button>

        </div>

    </div>

</div>

<!-- ==========================================================
     PRODUCT TABLE HEADER
========================================================== -->

<div class="ib-table-card">

    <div class="ib-table-header">

        <div>

            <h2>

                Product List

            </h2>

            <p>

                Total Products :

                <strong>

                    <?php echo $totalProducts; ?>

                </strong>

            </p>

        </div>

        <div>

            <button

                id="exportProducts"

                class="ib-secondary-btn">

                <span class="material-icons">

                    download

                </span>

                Export

            </button>

        </div>

    </div>

    <div class="ib-table-responsive">

<table class="ib-product-table">

<thead>

<tr>

<th>Image</th>

<th>Product</th>

<th>Barcode</th>

<th>Category</th>

<th>Buying</th>

<th>Selling</th>

<th>Stock</th>

<th>Status</th>

<th>Created</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php if($products->rowCount()>0): ?>

<?php while($product=$products->fetch(PDO::FETCH_ASSOC)): ?>

<tr

data-category="<?= $product["category_id"] ?>"

data-status="<?= htmlspecialchars($product["status"]) ?>"

>

<td>

<img

src="../../assets/images/products/<?= htmlspecialchars($product["image"]) ?>"

class="ib-product-image"

onerror="this.src='../../assets/images/default-product.png'"

>

</td>

<td>

<div class="ib-product-details">

<strong>

<?= htmlspecialchars($product["product_name"]) ?>

</strong>

<small>

ID :
<?= $product["product_id"] ?>

</small>

</div>

</td>

<td>

<?= htmlspecialchars($product["barcode"]) ?>

</td>

<td>

<?= htmlspecialchars($product["category_name"]) ?>

</td>

<td>

₹<?= number_format($product["buying_price"],2) ?>

</td>

<td>

₹<?= number_format($product["selling_price"],2) ?>

</td>

<td>

<?= $product["stock"] ?>

</td>

<td>

<?php

$statusClass="success";

if($product["status"]=="Low Stock"){

$statusClass="warning";

}

elseif($product["status"]=="Out Of Stock"){

$statusClass="danger";

}

?>

<span class="ib-status <?= $statusClass ?>">

<?= htmlspecialchars($product["status"]) ?>

</span>

</td>

<td>

<?= date("d M Y",strtotime($product["created_at"])) ?>

</td>

<td>

<div class="ib-table-actions">

<button

class="ib-table-btn edit-btn"

data-id="<?= $product["product_id"] ?>">

<span class="material-icons">

edit

</span>

</button>

<button

class="ib-table-btn delete-btn"

data-id="<?= $product["product_id"] ?>">

<span class="material-icons">

delete

</span>

</button>

</div>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="10">

<div class="ib-empty-state">

<span class="material-icons">

inventory_2

</span>

<h3>

No Products Found

</h3>

<p>

Click "Add Product" to create your first product.

</p>

</div>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<!-- ==========================================================
     PRODUCT MODAL
========================================================== -->

<div
id="productModal"
class="ib-modal">

<div class="ib-modal-content">

<div class="ib-modal-header">

<h2 id="modalTitle">

Add Product

</h2>

<button
type="button"
class="ib-modal-close">

<span class="material-icons">

close

</span>

</button>

</div>

<form
id="productForm"
enctype="multipart/form-data">

<input
type="hidden"
name="product_id"
id="productId">

<div class="ib-form-grid">

<!-- Product Name -->

<div class="ib-form-group">

<label>

Product Name

</label>

<input

type="text"

id="productName"

name="product_name"

placeholder="Enter Product Name"

required>

</div>

<!-- Category -->

<div class="ib-form-group">

<label>

Category

</label>

<select

id="category"

name="category_id"

required>

<option value="">

Select Category

</option>

<?php

$categoryList=$conn->query("

SELECT *

FROM categories

ORDER BY category_name

");

while($row=$categoryList->fetch(PDO::FETCH_ASSOC)){

?>

<option

value="<?= $row['category_id']; ?>">

<?= htmlspecialchars($row['category_name']); ?>

</option>

<?php

}

?>

</select>

</div>

<!-- Barcode -->

<div class="ib-form-group">

<label>

Barcode

</label>

<input

type="text"

id="barcode"

name="barcode"

placeholder="Barcode">

</div>

<!-- Buying Price -->

<div class="ib-form-group">

<label>

Buying Price

</label>

<input

type="number"

step="0.01"

id="buyingPrice"

name="buying_price"

required>

</div>

<!-- Selling Price -->

<div class="ib-form-group">

<label>

Selling Price

</label>

<input

type="number"

step="0.01"

id="sellingPrice"

name="selling_price"

required>

</div>

<!-- Stock -->

<div class="ib-form-group">

<label>

Stock

</label>

<input

type="number"

id="stock"

name="stock"

required>

</div>

<!-- Minimum Stock -->

<div class="ib-form-group">

<label>

Minimum Stock

</label>

<input

type="number"

id="minimumStock"

name="minimum_stock"

required>

</div>

<!-- Product Image -->

<div class="ib-form-group">

<label>

Product Image

</label>

<input

type="file"

id="productImage"

name="product_image"

accept=".jpg,.jpeg,.png,.webp">

</div>

</div>

<div class="ib-image-preview">

<img

id="previewImage"

src="../../assets/images/default-product.png"

alt="Preview">

</div>

<div class="ib-modal-footer">

<button

type="button"

class="ib-secondary-btn"

id="cancelProduct">

Cancel

</button>

<button

type="submit"

class="ib-primary-btn"

id="saveProduct">

Save Product

</button>

</div>

</form>

</div>

</div>

<!-- ==========================================================
     DELETE MODAL
========================================================== -->

<div
id="deleteModal"
class="ib-modal">

    <div class="ib-delete-modal">

        <div class="ib-delete-icon">

            <span class="material-icons">

                delete_forever

            </span>

        </div>

        <h2>

            Delete Product

        </h2>

        <p>

            Are you sure you want to delete this product?

            <br>

            This action cannot be undone.

        </p>

        <input
            type="hidden"
            id="deleteProductId">

        <div class="ib-delete-actions">

            <button

                type="button"

                id="cancelDelete"

                class="ib-secondary-btn">

                Cancel

            </button>

            <button

                type="button"

                id="confirmDelete"

                class="ib-danger-btn">

                <span class="material-icons">

                    delete

                </span>

                Delete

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

            Please Wait...

        </h3>

        <p>

            Processing your request.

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
     IMAGE PREVIEW TEMPLATE
========================================================== -->

<div
id="imagePreviewModal"
class="ib-image-preview-modal">

    <span
        id="closeImagePreview"
        class="ib-image-close">

        &times;

    </span>

    <img

        id="previewLargeImage"

        src="../../assets/images/default-product.png"

        alt="Product Preview">

</div>

<!-- ==========================================================
     FLOATING ACTION BUTTON
========================================================== -->

<button

id="floatingAddButton"

class="ib-floating-button"

title="Add Product">

<span class="material-icons">

add

</span>

</button>

<!-- ==========================================================
     JAVASCRIPT
========================================================== -->

<script src="inventory.js"></script>

</div>

</div>

</body>

</html>