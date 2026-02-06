<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

if (!isset($pdo) || !($pdo instanceof PDO)) {
    die('Database connection ($pdo) not available. Check db_config.php.');
}

try {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE is_read = 0");
    $stmt->execute();
} catch (Throwable $e) {
    // Optional: log error instead of showing it
    // error_log($e->getMessage());
}

header("Location: notifications.php");
exit;
