<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

// Ensure ID exists and is valid
if (!empty($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    try {
        $stmt = $pdo->prepare(
            "UPDATE notifications 
             SET is_read = 1 
             WHERE id = :id"
        );
        $stmt->execute([':id' => $id]);
    } catch (Throwable $e) {
        // Optional: log instead of showing error
        // error_log($e->getMessage());
    }
}

// Redirect back to notifications page
header('Location: notifications.php');
exit;

