<?php
require_once 'db_config.php';
require_once 'translations.php';
// Simplified login monitoring page - add full functionality
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'Login Monitoring' : 'Surveillance Connexions'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
</head>
<body>
    <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
    <div class="main-container">
        <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>
        <main class="main-content">
            <h1 style="color: #dc2626;">🔐 <?php echo $lang === 'en' ? 'Login Monitoring' : 'Surveillance Connexions'; ?></h1>
            <p><?php echo $lang === 'en' ? 'Track all login attempts with IP, device, location' : 'Suivre toutes les tentatives avec IP, appareil, localisation'; ?></p>
            <a href="security_dashboard.php"><?php echo $lang === 'en' ? 'Back to Dashboard' : 'Retour au Tableau de Bord'; ?></a>
        </main>
    </div>
</body>
</html>
