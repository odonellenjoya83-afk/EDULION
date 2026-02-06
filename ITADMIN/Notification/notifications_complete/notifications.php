<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

// Expecting $pdo from db_config.php (PDO connection).
// If your db_config uses a different variable name, change $pdo below to match.
if (!isset($pdo) || !($pdo instanceof PDO)) {
    die('Database connection ($pdo) not available. Check db_config.php.');
}

/* ---------------------------
   Filters (validated)
---------------------------- */
$filter_type     = $_GET['type'] ?? 'all';
$filter_severity = $_GET['severity'] ?? 'all';
$filter_status   = $_GET['status'] ?? 'all';
$filter_time     = $_GET['time'] ?? 'all';

// Allow-lists (prevents invalid values)
$allowedTypes = [
    'all',
    'school_registration',
    'failed_login',
    'storage_warning',
    'backup_status',
    'policy_change',
    'payment_issue'
];

$allowedSeverity = ['all', 'critical', 'warning', 'info', 'success'];
$allowedStatus   = ['all', 'unread', 'read'];
$allowedTime     = ['all', 'today', '7days', '30days'];

if (!in_array($filter_type, $allowedTypes, true)) $filter_type = 'all';
if (!in_array($filter_severity, $allowedSeverity, true)) $filter_severity = 'all';
if (!in_array($filter_status, $allowedStatus, true)) $filter_status = 'all';
if (!in_array($filter_time, $allowedTime, true)) $filter_time = 'all';

/* ---------------------------
   Stats (unread by severity)
---------------------------- */
$statsSql = "
    SELECT
      SUM(CASE WHEN severity='critical' AND is_read=0 THEN 1 ELSE 0 END) AS critical,
      SUM(CASE WHEN severity='warning'  AND is_read=0 THEN 1 ELSE 0 END) AS warning,
      SUM(CASE WHEN severity='info'     AND is_read=0 THEN 1 ELSE 0 END) AS info,
      SUM(CASE WHEN severity='success'  AND is_read=0 THEN 1 ELSE 0 END) AS success
    FROM notifications
";
$statsStmt = $pdo->query($statsSql);
$stats = $statsStmt->fetch(PDO::FETCH_ASSOC) ?: ['critical'=>0,'warning'=>0,'info'=>0,'success'=>0];

/* ---------------------------
   Notifications query (PDO)
---------------------------- */
$where = [];
$params = [];

// type
if ($filter_type !== 'all') {
    $where[] = "notification_type = :type";
    $params[':type'] = $filter_type;
}

// severity
if ($filter_severity !== 'all') {
    $where[] = "severity = :severity";
    $params[':severity'] = $filter_severity;
}

// status
if ($filter_status === 'unread') {
    $where[] = "is_read = 0";
} elseif ($filter_status === 'read') {
    $where[] = "is_read = 1";
}

// time
if ($filter_time === 'today') {
    $where[] = "DATE(created_at) = CURDATE()";
} elseif ($filter_time === '7days') {
    $where[] = "created_at >= (NOW() - INTERVAL 7 DAY)";
} elseif ($filter_time === '30days') {
    $where[] = "created_at >= (NOW() - INTERVAL 30 DAY)";
}

$sql = "SELECT * FROM notifications";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY is_read ASC, created_at DESC LIMIT 20";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Helper for selected */
function sel($current, $value) {
    return ($current === $value) ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang ?? 'en'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($lang === 'en' ? 'Notifications' : 'Notifications'); ?> - EDULION</title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 10px; border-left: 4px solid; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stat-card.red { border-color: #ef4444; background: linear-gradient(135deg, #fee2e2, white); }
        .stat-card.gold { border-color: #f59e0b; background: linear-gradient(135deg, #fef3c7, white); }
        .stat-card.blue { border-color: #2563eb; background: linear-gradient(135deg, #dbeafe, white); }
        .stat-card.green { border-color: #10b981; background: linear-gradient(135deg, #d1fae5, white); }
        .stat-card h4 { color: #374151; margin-bottom: 0.5rem; font-size: 0.875rem; }
        .stat-card .number { font-size: 2rem; font-weight: bold; margin: 0.5rem 0; }

        .notification {
            background: white;
            border: 2px solid #e5e7eb;
            border-left: 4px solid;
            border-radius: 10px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: start;
            transition: all 0.2s;
        }
        .notification:hover { box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .notification.unread { background: linear-gradient(135deg, #eff6ff, white); border-left-width: 6px; }
        .notification.critical { border-left-color: #ef4444; }
        .notification.warning { border-left-color: #f59e0b; }
        .notification.info { border-left-color: #2563eb; }
        .notification.success { border-left-color: #10b981; }

        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1.25rem;
            font-size: 1.75rem;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }
        .badge-critical { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-success { background: #d1fae5; color: #065f46; }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-block;
            font-size: 1.5rem;
        }
        .btn-blue { background: #2563eb; color: white; }
        .btn-green { background: #10b981; color: white; }
        .btn-red { background: #ef4444; color: white; }
        .btn-outline { background: white; color: #374151; border: 2px solid #e5e7eb; }

        .filter-bar {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        /* Since you said IT Admin is desktop-first, we don't need mobile layout */
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>

<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">
        <h1 style="color: #2563eb; font-size: 4rem; margin-bottom: 0.5rem;">
            🔔 <?php echo ($lang === 'en' ? 'Notifications' : 'Notifications'); ?>
        </h1>
        <p style="color: #6b7280; margin-bottom: 2rem;">
            <?php echo ($lang === 'en'
                ? 'Central alert inbox for system-generated messages'
                : 'Boîte de réception centralisée pour les messages système'); ?>
        </p>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card red">
                <h4><?php echo ($lang === 'en' ? 'Critical Alerts' : 'Alertes Critiques'); ?></h4>
                <div class="number" style="color: #ef4444;"><?php echo (int)($stats['critical'] ?? 0); ?></div>
                <p style="font-size: 1.5rem; color: #6b7280;"><?php echo ($lang === 'en' ? 'Immediate attention' : 'Attention immédiate'); ?></p>
            </div>
            <div class="stat-card gold">
                <h4><?php echo ($lang === 'en' ? 'Warnings' : 'Avertissements'); ?></h4>
                <div class="number" style="color: #f59e0b;"><?php echo (int)($stats['warning'] ?? 0); ?></div>
                <p style="font-size: 1.5rem; color: #6b7280;"><?php echo ($lang === 'en' ? 'Needs review' : 'À vérifier'); ?></p>
            </div>
            <div class="stat-card blue">
                <h4><?php echo ($lang === 'en' ? 'Info Notifications' : 'Info Notifications'); ?></h4>
                <div class="number" style="color: #2563eb;"><?php echo (int)($stats['info'] ?? 0); ?></div>
                <p style="font-size: 1.5; color: #6b7280;"><?php echo ($lang === 'en' ? 'General updates' : 'Mises à jour'); ?></p>
            </div>
            <div class="stat-card green">
                <h4><?php echo ($lang === 'en' ? 'Success Messages' : 'Messages Succès'); ?></h4>
                <div class="number" style="color: #10b981;"><?php echo (int)($stats['success'] ?? 0); ?></div>
                <p style="font-size: 1.5rem; color: #6b7280;"><?php echo ($lang === 'en' ? 'Successful ops' : 'Opérations réussies'); ?></p>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-bar">
            <form method="GET" action="notifications.php">
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                            <?php echo ($lang === 'en' ? 'Filter by Type' : 'Filtrer par Type'); ?>
                        </label>
                        <select name="type" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem;font-size: 2rem;">
                            <option value="all" <?php echo sel($filter_type,'all'); ?>>
                                <?php echo ($lang === 'en' ? 'All Notifications' : 'Toutes Notifications'); ?>
                            </option>
                            <option value="school_registration" <?php echo sel($filter_type,'school_registration'); ?>>
                                <?php echo ($lang === 'en' ? 'School Registrations' : 'Inscriptions Écoles'); ?>
                            </option>
                            <option value="failed_login" <?php echo sel($filter_type,'failed_login'); ?>>
                                <?php echo ($lang === 'en' ? 'Failed Logins' : 'Échecs Connexion'); ?>
                            </option>
                            <option value="storage_warning" <?php echo sel($filter_type,'storage_warning'); ?>>
                                <?php echo ($lang === 'en' ? 'Storage Warnings' : 'Alertes Stockage'); ?>
                            </option>
                            <option value="backup_status" <?php echo sel($filter_type,'backup_status'); ?>>
                                <?php echo ($lang === 'en' ? 'Backup Status' : 'État Sauvegarde'); ?>
                            </option>
                            <option value="policy_change" <?php echo sel($filter_type,'policy_change'); ?>>
                                <?php echo ($lang === 'en' ? 'Policy Changes' : 'Changements Politique'); ?>
                            </option>
                            <option value="payment_issue" <?php echo sel($filter_type,'payment_issue'); ?>>
                                <?php echo ($lang === 'en' ? 'Payment Issues' : 'Problèmes Paiement'); ?>
                            </option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                            <?php echo ($lang === 'en' ? 'Severity' : 'Sévérité'); ?>
                        </label>
                        <select name="severity" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem;font-size: 2rem;">
                            <option value="all" <?php echo sel($filter_severity,'all'); ?>><?php echo ($lang === 'en' ? 'All Severities' : 'Toutes Sévérités'); ?></option>
                            <option value="critical" <?php echo sel($filter_severity,'critical'); ?>><?php echo ($lang === 'en' ? 'Critical' : 'Critique'); ?></option>
                            <option value="warning" <?php echo sel($filter_severity,'warning'); ?>><?php echo ($lang === 'en' ? 'Warning' : 'Avertissement'); ?></option>
                            <option value="info" <?php echo sel($filter_severity,'info'); ?>><?php echo ($lang === 'en' ? 'Info' : 'Info'); ?></option>
                            <option value="success" <?php echo sel($filter_severity,'success'); ?>><?php echo ($lang === 'en' ? 'Success' : 'Succès'); ?></option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                            <?php echo ($lang === 'en' ? 'Status' : 'Statut'); ?>
                        </label>
                        <select name="status" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem;font-size: 2rem;">
                            <option value="all" <?php echo sel($filter_status,'all'); ?>><?php echo ($lang === 'en' ? 'All' : 'Tous'); ?></option>
                            <option value="unread" <?php echo sel($filter_status,'unread'); ?>><?php echo ($lang === 'en' ? 'Unread Only' : 'Non Lus'); ?></option>
                            <option value="read" <?php echo sel($filter_status,'read'); ?>><?php echo ($lang === 'en' ? 'Read Only' : 'Lus'); ?></option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                            <?php echo ($lang === 'en' ? 'Time Period' : 'Période'); ?>
                        </label>
                        <select name="time" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem;font-size: 2rem;">
                            <option value="all" <?php echo sel($filter_time,'all'); ?>><?php echo ($lang === 'en' ? 'All Time' : 'Tout Temps'); ?></option>
                            <option value="today" <?php echo sel($filter_time,'today'); ?>><?php echo ($lang === 'en' ? 'Today' : 'Aujourd\'hui'); ?></option>
                            <option value="7days" <?php echo sel($filter_time,'7days'); ?>><?php echo ($lang === 'en' ? 'Last 7 Days' : '7 Derniers Jours'); ?></option>
                            <option value="30days" <?php echo sel($filter_time,'30days'); ?>><?php echo ($lang === 'en' ? 'Last 30 Days' : '30 Derniers Jours'); ?></option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between;">
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" class="btn btn-blue">
                            <?php echo ($lang === 'en' ? 'Apply Filters' : 'Appliquer Filtres'); ?>
                        </button>
                        <a href="notifications.php" class="btn btn-outline">
                            <?php echo ($lang === 'en' ? 'Clear Filters' : 'Effacer Filtres'); ?>
                        </a>
                    </div>

                    <div style="display: flex; gap: 0.5rem;">
                        <a href="mark_all_read.php" class="btn btn-green">
                            ✓ <?php echo ($lang === 'en' ? 'Mark All as Read' : 'Tout Marquer Lu'); ?>
                        </a>
                        <a href="clear_read.php" class="btn btn-red">
                            🗑️ <?php echo ($lang === 'en' ? 'Clear All Read' : 'Effacer Lus'); ?>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Notifications List -->
        <div>
            <h3 style="margin-bottom: 1rem; color: #374151;">
                <?php echo ($lang === 'en' ? 'Notifications' : 'Notifications'); ?> (<?php echo count($notifications); ?>)
            </h3>

            <?php if (empty($notifications)): ?>
                <div style="background: #f0fdf4; padding: 2rem; text-align: center; border-radius: 10px; border-left: 4px solid #10b981;">
                    <p style="color: #065f46; font-size: 1.125rem;">
                        ✅ <?php echo ($lang === 'en' ? 'No notifications found' : 'Aucune notification trouvée'); ?>
                    </p>
                </div>
            <?php else: ?>
                <?php foreach ($notifications as $notif): ?>
                    <?php
                        $severity = $notif['severity'] ?? 'info';
                        $isUnread = empty($notif['is_read']);
                    ?>
                    <div class="notification <?php echo htmlspecialchars($severity); ?> <?php echo $isUnread ? 'unread' : ''; ?>">
                        <div style="flex: 1;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                <h4 style="font-size: 1rem; color: #374151; margin: 0;">
                                    <?php echo htmlspecialchars($notif['title'] ?? ''); ?>
                                </h4>
                                <span class="badge badge-<?php echo htmlspecialchars($severity); ?>">
                                    <?php
                                    if ($lang === 'en') {
                                        echo strtoupper($severity);
                                    } else {
                                        $severity_fr = [
                                            'critical' => 'CRITIQUE',
                                            'warning'  => 'AVERTISSEMENT',
                                            'info'     => 'INFO',
                                            'success'  => 'SUCCÈS'
                                        ];
                                        echo $severity_fr[$severity] ?? 'INFO';
                                    }
                                    ?>
                                </span>
                            </div>

                            <p style="font-size: 0.875rem; color: #374151; margin-bottom: 0.5rem;">
                                <?php echo htmlspecialchars($notif['description'] ?? ''); ?>
                            </p>

                            <p style="font-size: 0.75rem; color: #6b7280;">
                                <strong><?php echo ($lang === 'en' ? 'Type' : 'Type'); ?>:</strong>
                                <?php echo htmlspecialchars($notif['notification_type'] ?? ''); ?>
                                &nbsp;|&nbsp;
                                <strong><?php echo ($lang === 'en' ? 'Time' : 'Heure'); ?>:</strong>
                                <?php echo !empty($notif['created_at']) ? date('M d, Y - H:i', strtotime($notif['created_at'])) : ''; ?>
                            </p>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-left: 1rem;">
                            <?php if (!empty($notif['action_link'])): ?>
                                <a href="<?php echo htmlspecialchars($notif['action_link']); ?>" class="btn btn-blue">
                                    <?php echo ($lang === 'en' ? 'View' : 'Voir'); ?>
                                </a>
                            <?php endif; ?>

                            <?php if ($isUnread && !empty($notif['id'])): ?>
                                <a href="mark_read.php?id=<?php echo (int)$notif['id']; ?>" class="btn btn-outline">
                                    <?php echo ($lang === 'en' ? 'Mark as Read' : 'Marquer Lu'); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </main>
</div>
</body>
</html>
