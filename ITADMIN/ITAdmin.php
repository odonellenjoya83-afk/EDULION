<?php
session_start();
require_once __DIR__ . '/../db_config.php';
require_once __DIR__ . '/translations.php';

/**
 * =========================================================
 * EDULION - IT Admin Dashboard (DB-connected)
 * Uses:
 *  - db_query(), db_query_single(), db_count() from db_config.php
 * Database:
 *  - edulion
 * =========================================================
 */

// -------------------------------
// Language (session-based)
// -------------------------------
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';

// Handle language switch
if (isset($_GET['switch_lang'])) {
    $newLang = $_GET['switch_lang'] === 'fr' ? 'fr' : 'en';
    $_SESSION['lang'] = $newLang;
    header('Location: ITAdmin.php');
    exit;
}


// -------------------------------
// Helpers
// -------------------------------
function safe_int($val, $default = 0) {
    if ($val === null) return $default;
    if (is_numeric($val)) return (int)$val;
    return $default;
}
function safe_float($val, $default = 0.0) {
    if ($val === null) return $default;
    if (is_numeric($val)) return (float)$val;
    return $default;
}
function time_ago_simple($datetimeStr) {
    if (!$datetimeStr) return '-';
    $ts = strtotime($datetimeStr);
    if (!$ts) return htmlspecialchars($datetimeStr);
    $diff = time() - $ts;
    if ($diff < 60) return $diff . " sec";
    if ($diff < 3600) return floor($diff/60) . " min";
    if ($diff < 86400) return floor($diff/3600) . " hr";
    return floor($diff/86400) . " day";
}

// -------------------------------
// LIVE DATA (from your DB schema)
// -------------------------------

// KPI 1: Active Schools (status='active')
$row = db_query_single("SELECT COUNT(*) AS c FROM schools WHERE status='active'");
$activeSchools = safe_int($row['c'] ?? 0);

// KPI 2: Total Active Users (status='active')
$row = db_query_single("SELECT COUNT(*) AS c FROM users WHERE status='active'");
$totalUsers = safe_int($row['c'] ?? 0);

// KPI 3: Today's transactions count + total verified amount
$row = db_query_single("
    SELECT
        COUNT(*) AS tx_count,
        COALESCE(
            SUM(CASE WHEN status = 'verified' THEN amount_paid ELSE 0 END),
            0
        ) AS total_amount
    FROM payments
    WHERE DATE(payment_date) = CURDATE()
");

$todayTxCount  = safe_int($row['tx_count'] ?? 0);
$todayTxAmount = safe_float($row['total_amount'] ?? 0);


// KPI 4: System uptime (from daily_statistics for today; fallback)
$row = db_query_single("
    SELECT system_uptime_percentage AS uptime
    FROM daily_statistics
    WHERE stat_date = CURDATE()
    LIMIT 1
");
$systemUptime = safe_float($row['uptime'] ?? 98.7);

// System Status: prefer view v_system_health_current if it exists
$services = [];
$viewCheck = db_query_single("SELECT COUNT(*) AS c FROM information_schema.VIEWS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='v_system_health_current'");
$hasView = safe_int($viewCheck['c'] ?? 0) > 0;

if ($hasView) {
    $services = db_query("
        SELECT service_name, status, cpu_load, memory_usage, response_time_ms, last_check
        FROM v_system_health_current
        ORDER BY service_name
    ");
} else {
    // fallback: latest per service_name from system_health
    $services = db_query("
        SELECT sh.service_name, sh.status, sh.cpu_load, sh.memory_usage, sh.response_time_ms, sh.last_check
        FROM system_health sh
        INNER JOIN (
            SELECT service_name, MAX(id) AS max_id
            FROM system_health
            GROUP BY service_name
        ) t ON t.service_name = sh.service_name AND t.max_id = sh.id
        ORDER BY sh.service_name
    ");
}

// Recent Alerts (top 3)
$alerts = db_query("
    SELECT severity, message, created_at
    FROM system_alerts
    ORDER BY created_at DESC
    LIMIT 3
");

// Active Users by role in last 24h (based on users.last_login)
$activeByRoleRows = db_query("
    SELECT user_type, COUNT(*) AS c
    FROM users
    WHERE status='active'
      AND last_login >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    GROUP BY user_type
");

$activeByRole = [
    'student' => 0,
    'teacher' => 0,
    'parent' => 0,
    'school_admin' => 0
];

foreach ($activeByRoleRows as $r) {
    $type = $r['user_type'] ?? '';
    $count = safe_int($r['c'] ?? 0);
    if (isset($activeByRole[$type])) {
        $activeByRole[$type] = $count;
    }
}

// Badges counts (messages/notifications) - optional demo from notification_delivery/platform_notifications
// If you have no data yet, it will show 0.
$notifRow = db_query_single("
    SELECT COUNT(*) AS c
    FROM notification_delivery
    WHERE delivery_status IN ('queued','sent','delivered')
");
$notifCount = safe_int($notifRow['c'] ?? 0);

$msgCount = 0; // You don't have a messages table in your schema; keep 0 for now.

// -------------------------------
// Admin display (placeholder)
// Later you can load real IT staff from staff_members/users
// -------------------------------
$adminName = 'IT Admin';
$adminRole = 'IT Administrator';
$adminInitials = 'IT';

?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDULION - <?php echo htmlspecialchars(t('dashboard_title')); ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
</head>
<body>
    <!-- TOP HEADER -->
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
            <!-- Messages Button (no table yet -> 0) -->
            <button class="icon-button messages-btn" onclick="openMessages()">
                <span class="icon">💬</span>
                <span class="badge"><?php echo (int)$msgCount; ?></span>
                <span class="btn-text"><?php echo htmlspecialchars(t('messages')); ?></span>
            </button>

            <!-- Notifications -->
            <button class="icon-button notif-btn" onclick="openNotifications()">
                <span class="icon">🔔</span>
                <span class="badge"><?php echo (int)$notifCount; ?></span>
            </button>

            <!-- Admin Profile -->
            <div class="admin-profile">
                <div class="admin-avatar"><?php echo htmlspecialchars($adminInitials); ?></div>
                <div class="admin-info">
                    <p class="admin-name"><?php echo htmlspecialchars($adminName); ?></p>
                    <p class="admin-role"><?php echo htmlspecialchars($adminRole); ?></p>
                </div>
            </div>

            <!-- Language Toggle -->
            <button class="translate-btn" onclick="switchLanguage()">
                <?php echo htmlspecialchars(t('translate')); ?>
            </button>

            <!-- Logout Button -->
            <button class="logout-btn" onclick="logout()">
                <span class="icon">🚪</span> <?php echo htmlspecialchars(t('logout')); ?>
            </button>
        </div>
    </header>

    <div class="main-container">
        <!-- SIDEBAR -->
    <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>


        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- OVERVIEW PAGE -->
            <div class="tab-content active" id="overview">
                <div class="page-header">
                    <h2><?php echo htmlspecialchars(t('overview_title')); ?></h2>
                    <button class="btn-primary" onclick="location.reload()">
                        🔄 <?php echo htmlspecialchars(t('refresh_data')); ?> (<?php echo htmlspecialchars(t('auto')); ?>)
                    </button>
                </div>

                <!-- KPI Cards -->
                <div class="kpi-grid">
                    <div class="kpi-card kpi-blue" onclick="switchTab('schools')">
                        <div class="kpi-header">
                            <span class="kpi-icon">🏫</span>
                            <span class="kpi-tag"><?php echo htmlspecialchars(t('active')); ?></span>
                        </div>
                        <p class="kpi-value"><?php echo number_format($activeSchools); ?></p>
                        <p class="kpi-label"><?php echo htmlspecialchars(t('schools')); ?></p>
                    </div>

                    <div class="kpi-card kpi-pink" onclick="switchTab('users')">
                        <div class="kpi-header">
                            <span class="kpi-icon">👥</span>
                            <span class="kpi-tag"><?php echo htmlspecialchars(t('live')); ?></span>
                        </div>
                        <p class="kpi-value"><?php echo number_format($totalUsers); ?></p>
                        <p class="kpi-label"><?php echo htmlspecialchars(t('total_users')); ?></p>
                    </div>

                    <div class="kpi-card kpi-gold" onclick="switchTab('payments')">
                        <div class="kpi-header">
                            <span class="kpi-icon">💳</span>
                            <span class="kpi-tag"><?php echo htmlspecialchars(t('today')); ?></span>
                        </div>
                        <p class="kpi-value"><?php echo number_format($todayTxCount); ?></p>
                        <p class="kpi-subtitle">XAF <?php echo number_format($todayTxAmount, 0); ?></p>
                        <p class="kpi-label"><?php echo htmlspecialchars(t('transactions')); ?></p>
                    </div>

                    <div class="kpi-card kpi-green" onclick="switchTab('system')">
                        <div class="kpi-header">
                            <span class="kpi-icon">📊</span>
                            <span class="kpi-tag"><?php echo htmlspecialchars(t('live')); ?></span>
                        </div>
                        <p class="kpi-value"><?php echo number_format($systemUptime, 1); ?>%</p>
                        <p class="kpi-label"><?php echo htmlspecialchars(t('uptime')); ?></p>
                    </div>
                </div>

                <!-- System Status -->
                <div class="card">
                    <h3 class="card-title">🖥️ <?php echo htmlspecialchars(t('system_status')); ?></h3>
                    <div class="status-grid">
                        <?php if (empty($services)): ?>
                            <div class="status-item">
                                <div class="status-left">
                                    <div class="status-dot status-yellow"></div>
                                    <span class="status-name">No system health data yet</span>
                                </div>
                                <div class="status-right">
                                    <span class="status-meta"><?php echo htmlspecialchars(t('load')); ?>: -</span>
                                    <span class="status-meta"><?php echo htmlspecialchars(t('last')); ?>: -</span>
                                    <span class="status-badge status-badge-yellow"><?php echo htmlspecialchars(t('degraded')); ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($services as $svc):
                                $status = $svc['status'] ?? 'degraded';

                                $color = 'green';
                                if ($status === 'degraded') $color = 'yellow';
                                if ($status === 'down') $color = 'red';

                                $loadText = '-';
                                if (!is_null($svc['response_time_ms'])) {
                                    $loadText = (int)$svc['response_time_ms'] . 'ms';
                                } elseif (!is_null($svc['cpu_load'])) {
                                    $loadText = number_format((float)$svc['cpu_load'], 2) . '% CPU';
                                } elseif (!is_null($svc['memory_usage'])) {
                                    $loadText = number_format((float)$svc['memory_usage'], 2) . '% MEM';
                                }

                                $lastText = time_ago_simple($svc['last_check'] ?? null);
                                $svcNameKey = $svc['service_name'] ?? '';
                            ?>
                                <div class="status-item">
                                    <div class="status-left">
                                        <div class="status-dot status-<?php echo $color; ?>"></div>
                                        <span class="status-name"><?php echo htmlspecialchars(t($svcNameKey)); ?></span>
                                    </div>
                                    <div class="status-right">
                                        <span class="status-meta"><?php echo htmlspecialchars(t('load')); ?>: <?php echo htmlspecialchars($loadText); ?></span>
                                        <span class="status-meta"><?php echo htmlspecialchars(t('last')); ?>: <?php echo htmlspecialchars($lastText); ?></span>
                                        <span class="status-badge status-badge-<?php echo $color; ?>">
                                            <?php echo htmlspecialchars(t($status)); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Two Column -->
                <div class="two-col-grid">
                    <!-- Alerts -->
                    <div class="card">
                        <h3 class="card-title">⚠️ <?php echo htmlspecialchars(t('recent_alerts')); ?></h3>
                        <div class="alert-list">
                            <?php if (empty($alerts)): ?>
                                <div class="alert-item alert-blue">
                                    <div class="alert-header">
                                        <span class="alert-severity"><?php echo htmlspecialchars(t('info')); ?></span>
                                        <span class="alert-time">-</span>
                                    </div>
                                    <p class="alert-message">No alerts yet</p>
                                    <button class="btn-small"><?php echo htmlspecialchars(t('view_details')); ?></button>
                                </div>
                            <?php else: ?>
                                <?php foreach ($alerts as $alert):
                                    $sev = $alert['severity'] ?? 'info';

                                    // map to UI color class
                                    $color = 'blue';
                                    if ($sev === 'warning') $color = 'yellow';
                                    if ($sev === 'critical') $color = 'red';

                                    $time = time_ago_simple($alert['created_at'] ?? null);
                                ?>
                                    <div class="alert-item alert-<?php echo $color; ?>">
                                        <div class="alert-header">
                                            <span class="alert-severity"><?php echo htmlspecialchars(t($sev)); ?></span>
                                            <span class="alert-time"><?php echo htmlspecialchars($time); ?></span>
                                        </div>
                                        <p class="alert-message"><?php echo htmlspecialchars($alert['message'] ?? ''); ?></p>
                                        <button class="btn-small"><?php echo htmlspecialchars(t('view_details')); ?></button>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Active Users -->
                    <div class="card">
                        <h3 class="card-title">👥 <?php echo htmlspecialchars(t('active_users')); ?></h3>
                        <p class="card-subtitle"><?php echo htmlspecialchars(t('active_24h')); ?></p>
                        <div class="user-stats">
                            <?php
                            $rows = [
                                ['label' => t('students'), 'count' => $activeByRole['student'], 'color' => 'blue'],
                                ['label' => t('teachers'), 'count' => $activeByRole['teacher'], 'color' => 'purple'],
                                ['label' => t('parents'), 'count' => $activeByRole['parent'], 'color' => 'pink'],
                                ['label' => t('school_admins'), 'count' => $activeByRole['school_admin'], 'color' => 'gold'],
                            ];
                            foreach ($rows as $r):
                            ?>
                                <div class="user-stat-item">
                                    <span class="user-role"><?php echo htmlspecialchars($r['label']); ?></span>
                                    <span class="user-count user-count-<?php echo $r['color']; ?>">
                                        <?php echo number_format((int)$r['count']); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- OTHER TABS -->
            <?php foreach (['system', 'schools', 'users', 'staff', 'security', 'payments', 'notifications', 'tickets', 'config', 'backups', 'logs', 'reports'] as $tab): ?>
                <div class="tab-content" id="<?php echo htmlspecialchars($tab); ?>">
                    <div class="placeholder">
                        <div class="placeholder-icon">🚧</div>
                        <h3><?php echo htmlspecialchars(strtoupper($tab)); ?> <?php echo htmlspecialchars(t('under_construction')); ?></h3>
                        <p><?php echo htmlspecialchars(t('detailed_management')); ?></p>
                        <p class="placeholder-note"><?php echo htmlspecialchars(t('comprehensive')); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </main>
    </div>

    <script>
    // IT Admin Dashboard JavaScript

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    function switchLanguage() {
        const currentLang = '<?php echo $lang; ?>';
        const newLang = currentLang === 'en' ? 'fr' : 'en';
        window.location.href = `ITAdmin.php?switch_lang=${newLang}`;
    }

    function logout() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = 'logout.php';
        }
    }

    function openMessages() {
        alert('Messages feature - Coming soon!');
    }

    function openNotifications() {
        alert('Notifications - Coming soon!');
    }

    function switchTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));

        const selectedTab = document.getElementById(tabName);
        if (selectedTab) selectedTab.classList.add('active');

        const selectedNav = document.querySelector(`[data-tab="${tabName}"]`);
        if (selectedNav) selectedNav.classList.add('active');

        if (window.innerWidth <= 1024) {
            document.getElementById('sidebar').classList.remove('active');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                const tabName = this.getAttribute('data-tab');
                switchTab(tabName);
            });
        });

        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.querySelector('.menu-toggle');

            if (window.innerWidth <= 1024 &&
                sidebar.classList.contains('active') &&
                !sidebar.contains(e.target) &&
                !menuToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });

        console.log('IT Admin Dashboard loaded (DB-connected)');
    });
    </script>
</body>
</html>
