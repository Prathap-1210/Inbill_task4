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
// Layout includes
$relPath = '../../';
$pageTitle = 'Bills';
$pageSubtitle = 'All generated invoices';
$extraCss = ['cashier/bills/bills.css'];
$extraJs = ['cashier/bills/bills.js'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="ib-card">
	<div class="ib-card-header">
		<h2>Recent Bills</h2>
	</div>
	<p style="color:var(--ib-muted)">Bills listing will appear here.</p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
