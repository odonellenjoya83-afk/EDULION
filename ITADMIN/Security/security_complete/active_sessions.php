<?php
require_once 'db_config.php';
require_once 'translations.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'Active Sessions' : 'Sessions Actives'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
</head>
<body>
    <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
    <div class="main-container">
        <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>
        <main class="main-content">
            <h1 style="color: #dc2626;">👥 <?php echo $lang === 'en' ? 'Active Sessions' : 'Sessions Actives'; ?></h1>
            <p><?php echo $lang === 'en' ? 'View all logged-in users and force logout' : 'Voir tous les utilisateurs connectés et forcer la déconnexion'; ?></p>
            <a href="security_dashboard.php"><?php echo $lang === 'en' ? 'Back' : 'Retour'; ?></a>
        </main>
    </div>
</body>
</html>
