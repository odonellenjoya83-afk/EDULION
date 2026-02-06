<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'Payment Alerts' : 'Alertes Paiements'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
</head>
<body>
   <?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>
    <div class="main-container">
<?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>
        <main class="main-content">
            <h1 style="color: #059669;">🚨 <?php echo $lang === 'en' ? 'Payment Alerts & Issues' : 'Alertes et Problèmes Paiements'; ?></h1>
            <p><?php echo $lang === 'en' ? 'Review payment issues and suspicious activity' : 'Vérifier problèmes et activité suspecte'; ?></p>
            <a href="payment_oversight.php" style="background: #6b7280; color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; display: inline-block;">
                <?php echo $lang === 'en' ? 'Back' : 'Retour'; ?>
            </a>
        </main>
    </div>
</body>
</html>
