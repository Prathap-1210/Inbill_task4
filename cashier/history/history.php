<?php

session_start();

$userRole = strtolower(trim((string)($_SESSION['role'] ?? '')));

if (!isset($_SESSION['user_id']) || $userRole !== 'cashier') {
	header("Location: ../../authentication/login/login.html");
	exit();
}

require_once "../../backend/config/database.php";

$db = new Database();
$conn = $db->connect();

?>
<?php
// History page refactor to includes
session_start();

$userRole = strtolower(trim((string)($_SESSION['role'] ?? '')));

if (!isset($_SESSION['user_id']) || $userRole !== 'cashier') {
	header("Location: ../../authentication/login/login.html");
	exit();
}

require_once "../../backend/config/database.php";

$db = new Database();
$conn = $db->connect();

$relPath = '../../';
$pageTitle = 'History';
$pageSubtitle = 'Sales and activity logs';
$extraCss = ['cashier/history/history.css'];
$extraJs = ['cashier/history/history.js'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="ib-card">
	<div class="ib-card-header">
		<h2>Recent Activity</h2>
	</div>
	<p style="color:var(--ib-muted)">History UI will be implemented here.</p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>