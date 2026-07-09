<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: ../../authentication/login/login.html");
    exit();

}

require_once "../../backend/config/database.php";

/* ==========================================================
   DATABASE CONNECTION
========================================================== */

$db = new Database();
$conn = $db->connect();

/* ==========================================================
   CATEGORY STATISTICS
========================================================== */
$totalCategories = $pdo
->query("SELECT COUNT(*) FROM categories")
->fetchColumn();

$activeCategories = $pdo
->query("SELECT COUNT(*) FROM categories WHERE status='Active'")
->fetchColumn();

$inactiveCategories = $pdo
->query("SELECT COUNT(*) FROM categories WHERE status='Inactive'")
->fetchColumn();

$totalProducts = $pdo
->query("SELECT COUNT(*) FROM products")
->fetchColumn();

$addedToday = $pdo
->query("
SELECT COUNT(*)
FROM categories
WHERE DATE(created_at)=CURDATE()
")
->fetchColumn();

/* ==========================================================
   CATEGORY LIST
========================================================== */

$categories = $pdo->query("
SELECT *
FROM categories
ORDER BY created_at DESC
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

InBill | Categories

</title>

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

<!-- Categories CSS -->

<link
rel="stylesheet"
href="categories.css">

<!-- Material Icons -->

<link
href="https://fonts.googleapis.com/icon?family=Material+Icons"
rel="stylesheet">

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

class="ib-sidebar-logo"

alt="Logo">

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

<a

href="index.php"

class="active">

<span class="material-icons">

category

</span>

<span>

Categories

</span>

</a>

<a href="../billing/index.php">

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

event_available

</span>

<span>

Attendance

</span>

</a>

<a href="../reports/index.php">

<span class="material-icons">

analytics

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

<main class="ib-main">

<header class="ib-topbar">

<h1>

Category Management

</h1>

<div class="ib-top-actions">

<span

id="notificationBtn"

class="material-icons ib-icon-btn">

notifications

</span>

<span

id="themeBtn"

class="material-icons ib-icon-btn">

dark_mode

</span>

</div>

</header>

<section class="ib-dashboard-content">

<!-- ==========================================================
     PAGE HEADER
========================================================== -->

<div class="ib-content">

<div class="ib-page-header">

<div>

<h1>

Category Management

</h1>

<p>

Manage all product categories efficiently.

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

id="exportCategories"

class="ib-secondary-btn">

<span class="material-icons">

download

</span>

Export

</button>

<button

id="addCategoryBtn"

class="ib-primary-btn">

<span class="material-icons">

add

</span>

Add Category

</button>

</div>

</div>

<!-- ==========================================================
     STATISTICS
========================================================== -->

<div class="ib-stats-grid">

<div class="ib-stat-card">

<div class="ib-stat-icon blue">

<span class="material-icons">

category

</span>

</div>

<div class="ib-stat-info">

<h2>

<?= number_format($totalCategories) ?>

</h2>

<p>

Total Categories

</p>

</div>

</div>

<div class="ib-stat-card">

<div class="ib-stat-icon green">

<span class="material-icons">

check_circle

</span>

</div>

<div class="ib-stat-info">

<h2>

<?= number_format($activeCategories) ?>

</h2>

<p>

Active Categories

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

<?= number_format($inactiveCategories) ?>

</h2>

<p>

Inactive Categories

</p>

</div>

</div>

<div class="ib-stat-card">

<div class="ib-stat-icon purple">

<span class="material-icons">

inventory_2

</span>

</div>

<div class="ib-stat-info">

<h2>

<?= number_format($totalProducts) ?>

</h2>

<p>

Products Assigned

</p>

</div>

</div>

<div class="ib-stat-card">

<div class="ib-stat-icon orange">

<span class="material-icons">

today

</span>

</div>

<div class="ib-stat-info">

<h2>

<?= number_format($addedToday) ?>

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

<h2>

Search Categories

</h2>

<p>

Search and filter category records.

</p>

</div>

<div class="ib-filter-grid">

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

id="categorySearch"

placeholder="Search Category...">

</div>

</div>

<div class="ib-form-group">

<label>

Status

</label>

<select id="statusFilter">

<option value="">

All Status

</option>

<option value="Active">

Active

</option>

<option value="Inactive">

Inactive

</option>

</select>

</div>

<div class="ib-form-group">

<label>

Sort By

</label>

<select id="sortFilter">

<option value="latest">

Latest

</option>

<option value="oldest">

Oldest

</option>

<option value="name">

Category Name

</option>

<option value="products">

Products Count

</option>

</select>

</div>

<div class="ib-form-group">

<button

id="resetFilters"

class="ib-secondary-btn">

<span class="material-icons">

restart_alt

</span>

Reset

</button>

</div>

</div>

</div>

<!-- ==========================================================
     CATEGORY TABLE
========================================================== -->

<div class="ib-table-card">

<div class="ib-table-header">

<div>

<h2>

Category List

</h2>

<p>

View and manage all categories.

</p>

</div>

</div>

<table class="ib-category-table">

<thead>

<tr>

<th>Image</th>
<th>Category</th>
<th>Description</th>
<th>Products</th>
<th>Status</th>
<th>Created</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($category = $categories->fetch(PDO::FETCH_ASSOC)): ?>

<tr>

<td>
<img
src="../../assets/images/categories/<?= htmlspecialchars($category['image']) ?>"
class="ib-table-image">
</td>

<td><?= htmlspecialchars($category["category_name"]) ?></td>

<td><?= htmlspecialchars($category["description"]) ?></td>

<td>

<?php

$count = $pdo->prepare("
SELECT COUNT(*)
FROM products
WHERE category_id=?
");

$count->execute([$category["category_id"]]);

echo $count->fetchColumn();

?>

</td>

<td>

<span class="ib-status <?= strtolower($category["status"]) ?>">

<?= $category["status"] ?>

</span>

</td>

<td>

<?= date("d M Y",strtotime($category["created_at"])) ?>

</td>

<td>

<div class="ib-action-buttons">

<button
    type="button"
    class="ib-action-btn ib-edit-btn"
    data-id="<?= $category['category_id']; ?>">

    <span class="material-icons">edit</span>

    Edit

</button>

<button
    type="button"
    class="ib-action-btn ib-delete-btn"
    data-id="<?= $category['category_id']; ?>">

    <span class="material-icons">delete</span>

    Delete

</button>

</div>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

<!-- ==========================================================
     ADD / EDIT CATEGORY MODAL
========================================================== -->

<div
id="categoryModal"
class="ib-modal">

<div class="ib-modal-content">

<div class="ib-modal-header">

<h2 id="modalTitle">

Add Category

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

id="categoryForm"

enctype="multipart/form-data">

<input

type="hidden"

id="categoryId"

name="category_id">

<div class="ib-form-grid">

<!-- Category Name -->

<div class="ib-form-group">

<label>

Category Name

</label>

<input

type="text"

id="categoryName"

name="category_name"

placeholder="Enter Category Name"

required>

</div>

<!-- Status -->

<div class="ib-form-group">

<label>

Status

</label>

<select

id="categoryStatus"

name="status"

required>

<option value="Active">

Active

</option>

<option value="Inactive">

Inactive

</option>

</select>

</div>

<!-- Description -->

<div

class="ib-form-group"

style="grid-column:1/3;">

<label>

Description

</label>

<textarea

id="categoryDescription"

name="description"

rows="5"

placeholder="Enter Category Description"

style="resize:none;padding:15px;border:1px solid var(--border);border-radius:12px;font-family:inherit;">

</textarea>

</div>

<!-- Image -->

<div

class="ib-form-group"

style="grid-column:1/3;">

<label>

Category Image

</label>

<input

type="file"

id="categoryImage"

name="category_image"

accept=".jpg,.jpeg,.png,.webp">

</div>

</div>

<div class="ib-image-preview">

<img

id="previewImage"

src="../../assets/images/default-category.png"

alt="Category Preview">

</div>

<div class="ib-modal-footer">

<button

type="button"

id="cancelCategory"

class="ib-secondary-btn">

<span class="material-icons">

close

</span>

Cancel

</button>

<button

type="submit"

id="saveCategory"

class="ib-primary-btn">

<span class="material-icons">

save

</span>

Save Category

</button>

</div>

</form>

</div>

</div>

<!-- ==========================================================
     DELETE MODAL STARTS HERE
========================================================== -->

<!-- ==========================================================
     DELETE CATEGORY MODAL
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

Delete Category

</h2>

<p>

Are you sure you want to delete this category?

<br>

This action cannot be undone.

</p>

<input

type="hidden"

id="deleteCategoryId">

<div class="ib-delete-actions">

<button

type="button"

id="cancelDelete"

class="ib-secondary-btn">

<span class="material-icons">

close

</span>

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

Processing your request...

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
     IMAGE PREVIEW MODAL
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

src="../../assets/images/default-category.png"

alt="Preview">

</div>

<!-- ==========================================================
     FLOATING ACTION BUTTON
========================================================== -->

<button

id="floatingAddButton"

class="ib-floating-button"

title="Add Category">

<span class="material-icons">

add

</span>

</button>

</div>

</section>

</main>

</div>

<!-- ==========================================================
     JAVASCRIPT
========================================================== -->

<script src="categories.js"></script>

</body>

</html>

