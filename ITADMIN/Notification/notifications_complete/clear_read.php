<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

try {
    $stmt = $pdo->prepare(
        "DELETE FROM notifications WHERE is_read = 1"
    );
    $stmt->execute();
} catch (Throwable $e) {
    // Optional: log error instead of displaying it
    // error_log($e->getMessage());
}

header('Location: notifications.php');
exit;

