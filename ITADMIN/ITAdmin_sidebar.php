<?php
// ITAdmin_sidebar.php

$currentPage = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)); // safer than PHP_SELF

// sidebar items (KEEP icons + order exactly)
$navItems = [
    ['icon' => '📊', 'key' => 'nav_overview',       'href' => 'ITAdmin.php'],
    ['icon' => '🖥️', 'key' => 'nav_system',         'href' => 'systemhealth/system_health.php'],
    ['icon' => '👥', 'key' => 'nav_users',          'href' => 'user_management_complete/user_management.php'],
    ['icon' => '⚙️', 'key' => 'nav_staff',          'href' => 'ITStaff/it_staff_complete/it_staff_management.php'],
    ['icon' => '🛡️', 'key' => 'nav_security',       'href' => 'Security/security_complete/security_dashboard.php'],
    ['icon' => '💳', 'key' => 'nav_payments',       'href' => 'PaymentOversight/payment_oversight_complete/payment_oversight.php'],
    ['icon' => '🔔', 'key' => 'nav_notifications',  'href' => 'Notification/notifications_complete/notifications.php'],
    ['icon' => '📧', 'key' => 'nav_tickets',        'href' => 'Ticket/support_complete/support.php'],
    ['icon' => '⚙️', 'key' => 'nav_config',         'href' => 'Configuration/configuration_complete/configuration.php'],
    ['icon' => '💾', 'key' => 'nav_backups',        'href' => 'Backups/backups_complete/backups.php'],
    ['icon' => '📄', 'key' => 'nav_logs',           'href' => 'Audit_logs/audit_logs_complete/audit_logs.php'],
    ['icon' => '📈', 'key' => 'nav_reports',        'href' => 'reports/reports_complete/reports.php'],
];

/**
 * Active tab helper:
 * - compares current request path vs each sidebar link path (works for subfolders)
 */
function is_active_sidebar_item(string $itemHref, string $currentPath): bool
{
    $itemPath = '/Edulion/ITADMIN/' . ltrim($itemHref, '/');

    // exact match OR currentPath ends with itemPath
    if ($currentPath === $itemPath) return true;

    // handle cases like /Edulion/ITADMIN/Ticket/support_complete/support.php?x=1
    return str_ends_with($currentPath, $itemPath);
}

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
?>

<!-- Sidebar CSS: match your ITAdmin.css look WITHOUT creating a new css file -->
<style>
/* ===== SIDEBAR (matches your ITAdmin.css nav-item styles) ===== */
.sidebar{
    width:25rem;
    background:#fff;
    border-right:1px solid #e5e7eb;
    height:calc(100vh - 5rem);
    overflow-y:auto;
    transition:transform .3s;
    padding:0; /* keep clean (sidebar-nav has padding) */
}
.sidebar-nav{padding:1rem;}

.nav-item{
    width:100%;
    display:flex;
    align-items:center;
    gap:1rem;
    padding:.75rem 1rem;
    margin-bottom:.5rem;
    border:2px solid transparent;
    background:transparent;
    border-radius:.5rem;
    cursor:pointer;
    font-weight:600;
    font-size:1.75rem;
    color:#374151;
    transition:all .2s;
    text-align:left;
    text-decoration:none;
}

/* prevent purple/visited link color */
.nav-item:visited{color:#374151;}

.nav-item:hover{background:#f9fafb;}

.nav-item.active{
    background:#eff6ff;
    color:#E55C84;
    border-color:#3b82f6;
}

.nav-item.disabled{
    opacity:.5;
    pointer-events:none;
    cursor:not-allowed;
}

.nav-icon{font-size:2.25rem;}
</style>

<aside class="sidebar" id="sidebar">
    <nav class="sidebar-nav">
        <?php foreach ($navItems as $item): ?>
            <?php
                $isDisabled = !empty($item['disabled']);
                $href = $isDisabled ? '#' : ('/Edulion/ITADMIN/' . ltrim($item['href'], '/'));
                $isActive = (!$isDisabled && is_active_sidebar_item($item['href'], $currentPath));
            ?>
            <a href="<?php echo htmlspecialchars($href); ?>"
               class="nav-item<?php echo $isActive ? ' active' : ''; ?><?php echo $isDisabled ? ' disabled' : ''; ?>">
                <span class="nav-icon"><?php echo $item['icon']; ?></span>
                <span class="nav-label"><?php echo htmlspecialchars(t($item['key'])); ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>
