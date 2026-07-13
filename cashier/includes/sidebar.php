<?php
$relPath = $relPath ?? '';
?>
<!-- SIDEBAR -->
<aside class="ib-sidebar">
	<div class="ib-sidebar-header">
		<img src="<?php echo $relPath; ?>assets/logo/logo.png" alt="InBill Logo" class="ib-sidebar-logo">
	</div>
	<div class="ib-sidebar-scroll">
		<nav class="ib-sidebar-menu">
			<a href="<?php echo $relPath; ?>cashier/dashboard/dashboard.php" class="">
				<span class="material-icons">dashboard</span>
				<span>Dashboard</span>
			</a>
			<a href="<?php echo $relPath; ?>cashier/billing/billing.php">
				<span class="material-icons">receipt_long</span>
				<span>Billing</span>
			</a>
			<a href="<?php echo $relPath; ?>cashier/inventory/index.php">
				<span class="material-icons">inventory_2</span>
				<span>Products</span>
			</a>
			<a href="<?php echo $relPath; ?>cashier/categories/index.php">
				<span class="material-icons">category</span>
				<span>Categories</span>
			</a>
			<a href="<?php echo $relPath; ?>cashier/low_stock/index.php">
				<span class="material-icons">warning</span>
				<span>Low Stock</span>
			</a>
			<a href="<?php echo $relPath; ?>cashier/history/history.php">
				<span class="material-icons">history</span>
				<span>History</span>
			</a>
			<a href="<?php echo $relPath; ?>cashier/reports/index.php">
				<span class="material-icons">bar_chart</span>
				<span>Reports</span>
			</a>
			<a href="<?php echo $relPath; ?>cashier/profile/profile.php">
				<span class="material-icons">person</span>
				<span>Profile</span>
			</a>
			<a href="<?php echo $relPath; ?>cashier/settings/index.php">
				<span class="material-icons">settings</span>
				<span>Settings</span>
			</a>
		</nav>
	</div>
	<div class="ib-sidebar-user">
		<img src="<?php echo $relPath; ?>assets/images/avatar-placeholder.png" alt="User">
		<div class="ib-user-info">
			<h4><?php echo htmlspecialchars($_SESSION['username'] ?? 'Cashier'); ?></h4>
			<p><?php echo htmlspecialchars($_SESSION['role'] ?? 'User'); ?></p>
			<span class="ib-online-status"><span class="ib-status-dot"></span> Online</span>
		</div>
	</div>
</aside>
