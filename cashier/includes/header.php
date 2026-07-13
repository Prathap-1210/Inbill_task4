<?php
// Expecting optional variables from including page:
// $relPath -> relative path prefix to project root (e.g. '../../')
// $pageTitle, $pageSubtitle
$relPath = $relPath ?? '';
$pageTitle = $pageTitle ?? 'InBill';
$pageSubtitle = $pageSubtitle ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>INBILL | <?php echo htmlspecialchars($pageTitle); ?></title>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	<link rel="stylesheet" href="<?php echo $relPath; ?>assets/css/variables.css">
	<link rel="stylesheet" href="<?php echo $relPath; ?>assets/css/global.css">
	<link rel="stylesheet" href="<?php echo $relPath; ?>assets/css/animations.css">
	<link rel="stylesheet" href="<?php echo $relPath; ?>cashier/dashboard/dashboard.css">
	<?php if (!empty($extraCss)) { foreach($extraCss as $css) { echo "<link rel=\"stylesheet\" href=\"{$relPath}{$css}\">\n"; } } ?>
</head>
<body>

<div class="ib-dashboard">

<?php include_once __DIR__ . '/sidebar.php'; ?>

<main class="ib-main">

<!-- TOPBAR -->
<?php // Navbar will be included separately ?>

<!-- PAGE CONTENT -->
<div class="ib-content">

	<div class="ib-page-header">
		<div>
			<h1><?php echo htmlspecialchars($pageTitle); ?></h1>
			<?php if ($pageSubtitle): ?>
				<p class="ib-subtitle"><?php echo htmlspecialchars($pageSubtitle); ?></p>
			<?php endif; ?>
		</div>
	</div>

