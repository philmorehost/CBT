<?php
// admin/return-to-admin.php
require_once __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Switch back to original admin account
$_SESSION['user_id'] = $_SESSION['admin_user_id'];
$_SESSION['first_name'] = $_SESSION['admin_first_name'];
$_SESSION['role_id'] = $_SESSION['admin_role_id'];

// Clear impersonation data
unset($_SESSION['admin_user_id']);
unset($_SESSION['admin_first_name']);
unset($_SESSION['admin_role_id']);

header("Location: users.php");
exit;
?>
