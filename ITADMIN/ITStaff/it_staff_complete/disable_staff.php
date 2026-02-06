<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';
$staff_id = $_GET['id'] ?? 0;
if ($staff_id) {
  
    $stmt = $conn->prepare("UPDATE it_staff SET is_active = 0 WHERE id = ?");
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
}
header('Location: it_staff_management.php?success=disabled');
exit;
?>
