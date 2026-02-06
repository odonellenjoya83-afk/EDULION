<?php
$msgCount      = $msgCount ?? 0;
$notifCount    = $notifCount ?? 0;

$adminName     = $adminName ?? 'IT Admin';
$adminRole     = $adminRole ?? 'IT Administrator';
$adminInitials = $adminInitials ?? 'IT';



?>

<header class="top-header">
    <div class="header-left">
        <button class="menu-toggle" onclick="toggleSidebar()">☰</button>

        <div class="logo-section">
            <div class="logo-text">
                <h1>EDULION</h1>
                <p><?php echo htmlspecialchars(t('dashboard_title')); ?></p>
            </div>
        </div>
    </div>

    <div class="header-right">
        <button class="icon-button messages-btn" onclick="openMessages()">
            <span class="icon">💬</span>
            <span class="badge"><?php echo (int)$msgCount; ?></span>
            <span class="btn-text"><?php echo htmlspecialchars(t('messages')); ?></span>
        </button>

        <button class="icon-button notif-btn" onclick="openNotifications()">
            <span class="icon">🔔</span>
            <span class="badge"><?php echo (int)$notifCount; ?></span>
        </button>

        <div class="admin-profile">
            <div class="admin-avatar"><?php echo htmlspecialchars($adminInitials); ?></div>
            <div class="admin-info">
                <p class="admin-name"><?php echo htmlspecialchars($adminName); ?></p>
                <p class="admin-role"><?php echo htmlspecialchars($adminRole); ?></p>
            </div>
        </div>

       <a class="translate-btn" href="?switch_lang=<?php echo ($_SESSION['lang'] ?? 'en') === 'en' ? 'fr' : 'en'; ?>">
    <?php echo t('translate'); ?>
</a>


        <button class="logout-btn" onclick="logout()">
            <span class="icon">🚪</span> <?php echo htmlspecialchars(t('logout')); ?>
        </button>
    </div>
</header>
