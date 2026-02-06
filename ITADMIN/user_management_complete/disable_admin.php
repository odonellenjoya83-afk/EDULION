<?php
require_once 'db_config.php';
$admin_id = $_GET['id'] ?? 0;
if ($admin_id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE school_admins SET is_active = 0 WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    
    // Log activity
    $stmt = $conn->prepare("INSERT INTO admin_activity_log (admin_id, action, description) VALUES (?, 'disabled', 'Admin account disabled by IT Admin')");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
}
header('Location: user_management.php?success=disabled');
exit;
?>
