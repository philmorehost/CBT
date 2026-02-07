<?php
// This should be included at the top of every page
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' . SITE_NAME : SITE_NAME; ?></title>

    <meta name="description" content="A robust and scalable platform for conducting computer-based tests.">

    <!-- PWA & Mobile Meta -->
    <link rel="manifest" href="<?php echo BASE_URL; ?>manifest.php">
    <meta name="theme-color" content="#007bff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="<?php echo SITE_NAME; ?>">
    <link rel="apple-touch-icon" href="<?php echo BASE_URL; ?>assets/img/icons/icon-152x152.png">

    <!-- Favicon -->
    <link rel="icon" href="<?php echo BASE_URL; ?>assets/img/favicon.ico" type="image/x-icon">

    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">

    <?php
    // Conditionally load landing page CSS
    if (basename($_SERVER['PHP_SELF']) == 'index.php' && !isset($_SESSION['user_id'])) {
        echo '<link rel="stylesheet" href="' . BASE_URL . 'assets/css/landing.css">';
    }
    ?>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- PWA Service Worker Registration -->
    <script src="<?php echo BASE_URL; ?>assets/js/register-sw.js"></script>
</head>
<body>

<?php if (isset($_SESSION['admin_user_id'])): ?>
    <div class="alert alert-info border-0 rounded-0 mb-0 py-2">
        <div class="container d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-info-circle-fill me-2"></i>
                You are currently logged in as <strong><?php echo htmlspecialchars($_SESSION['first_name']); ?></strong>.
            </span>
            <a href="<?php echo BASE_URL; ?>admin/return-to-admin.php" class="btn btn-sm btn-primary">
                <i class="bi bi-arrow-left-circle me-1"></i> Return to Admin
            </a>
        </div>
    </div>
<?php endif; ?>

<div class="wrapper">
    <!-- Main content will go here -->
