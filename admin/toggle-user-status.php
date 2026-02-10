<?php
// admin/toggle-user-status.php
require_once __DIR__ . '/../includes/config.php';

// --- Authentication and Role Check ---
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=authrequired");
    exit;
}

// Only Super Admin (role 1) should be able to quickly toggle status from the list
if ($_SESSION['role_id'] != 1) {
    header("Location: users.php?error=permissiondenied");
    exit;
}

$user_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$user_id) {
    header("Location: users.php?error=invalidid");
    exit;
}

// Fetch current status
$stmt = $conn->prepare("SELECT status FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: users.php?error=usernotfound");
    exit;
}

// Toggle logic: active -> inactive, anything else -> active
$new_status = ($user['status'] === 'active') ? 'inactive' : 'active';

$update_stmt = $conn->prepare("UPDATE users SET status = ? WHERE user_id = ?");
$update_stmt->bind_param("si", $new_status, $user_id);

if ($update_stmt->execute()) {
    header("Location: users.php?success=statusupdated");
} else {
    header("Location: users.php?error=updatefailed");
}
$update_stmt->close();
$conn->close();
?>
