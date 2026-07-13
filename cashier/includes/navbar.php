<?php
$relPath = $relPath ?? '';
$pageTitle = $pageTitle ?? '';
$pageSubtitle = $pageSubtitle ?? '';
?>
<header class="ib-topbar sticky-top">
	<div class="ib-top-left">
		<div>
			<h2><?php echo htmlspecialchars($pageTitle); ?></h2>
			<?php if ($pageSubtitle): ?>
				<p class="ib-subtitle"><?php echo htmlspecialchars($pageSubtitle); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<div class="ib-top-actions">
		<button id="newAction" class="ib-primary-btn" style="display:none">Action</button>
		<span id="notificationBtn" class="material-icons ib-notification-btn" title="Notifications" role="button" aria-label="Toggle notifications" aria-controls="notificationPanel" aria-expanded="false">notifications</span>
		<span id="themeBtn" class="material-icons ib-theme-btn" title="Toggle theme" role="button" aria-label="Toggle dark mode" aria-pressed="false">dark_mode</span>
		<div class="ib-top-user" style="display:flex;align-items:center;gap:10px;margin-left:12px">
			<img src="<?php echo $relPath; ?>assets/images/avatar-placeholder.png" alt="User" style="width:40px;height:40px;border-radius:50%">
			<div style="text-align:left">
				<h4 style="margin:0;font-size:14px"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Cashier'); ?></h4>
				<p style="margin:0;font-size:12px;color:var(--ib-muted)"><?php echo htmlspecialchars($_SESSION['role'] ?? 'User'); ?></p>
			</div>
		</div>
	</div>
</header>

<div id="notificationPanel" class="ib-notification-panel" aria-live="polite" aria-hidden="true" style="display:none;">
	<div class="ib-notification-panel-header">
		<h3>Notifications</h3>
	</div>
	<div class="ib-notification-panel-body">
		<p class="ib-empty-notification">No new notifications available.</p>
	</div>
</div>
