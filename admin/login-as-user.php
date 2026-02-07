<?php
// admin/login-as-user.php
require_once __DIR__ . '/../includes/config.php';

// --- Authentication and Role Check ---
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=authrequired");
    exit;
}

// Only Super Admin (role 1) can impersonate users
if ($_SESSION['role_id'] != 1) {
    header("Location: users.php?error=permissiondenied");
    exit;
}

$target_user_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$target_user_id) {
    header("Location: users.php?error=invalidid");
    exit;
}

// Don't impersonate yourself
if ($target_user_id == $_SESSION['user_id']) {
    header("Location: users.php?error=selfimpersonation");
    exit;
}

// Fetch target user data
$stmt = $conn->prepare("SELECT user_id, first_name, role_id FROM users WHERE user_id = ?");
$stmt->bind_param("i", $target_user_id);
$stmt->execute();
$result = $stmt->get_result();
$target_user = $result->fetch_assoc();
$stmt->close();

if (!$target_user) {
    header("Location: users.php?error=usernotfound");
    exit;
}

// Store original admin user ID in session if not already impersonating
if (!isset($_SESSION['admin_user_id'])) {
    $_SESSION['admin_user_id'] = $_SESSION['user_id'];
    $_SESSION['admin_first_name'] = $_SESSION['first_name'];
    $_SESSION['admin_role_id'] = $_SESSION['role_id'];
}

// Switch session to target user
$_SESSION['user_id'] = $target_user['user_id'];
$_SESSION['first_name'] = $target_user['first_name'];
$_SESSION['role_id'] = $target_user['role_id'];

// Redirect to dashboard (index.php will handle role-based routing)
header("Location: ../index.php");
exit;
?>
