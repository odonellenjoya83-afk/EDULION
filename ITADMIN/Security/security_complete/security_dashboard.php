<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

// db_config.php should provide $pdo (PDO instance).
// If yours provides a function, adapt here (but you said you use PDO).
if (!isset($pdo) || !($pdo instanceof PDO)) {
    // If you have a helper function like getDBConnection(): uncomment and adjust:
    // $pdo = getDBConnection();
    die("Database connection not available.");
}

// ----------------------------
// Stats
// ----------------------------
$stats_sql = "
SELECT
  (SELECT COUNT(*) FROM login_attempts WHERE created_at >= (NOW() - INTERVAL 24 HOUR) AND status = 'failed') AS failed_logins,
  (SELECT COUNT(*) FROM login_attempts WHERE created_at >= (NOW() - INTERVAL 24 HOUR) AND status = 'success') AS successful_logins,
  (SELECT COUNT(*) FROM active_sessions WHERE is_active = 1) AS active_sessions,
  (SELECT COUNT(*) FROM security_alerts WHERE status = 'pending') AS pending_alerts
";
$stats_stmt = $pdo->query($stats_sql);
$stats = $stats_stmt ? $stats_stmt->fetch(PDO::FETCH_ASSOC) : [
    'failed_logins' => 0,
    'successful_logins' => 0,
    'active_sessions' => 0,
    'pending_alerts' => 0
];

// ----------------------------
// Alerts
// ----------------------------
$alerts_sql = "SELECT * FROM security_alerts WHERE status = 'pending' ORDER BY created_at DESC LIMIT 5";
$alerts_stmt = $pdo->query($alerts_sql);
$alerts = $alerts_stmt ? $alerts_stmt->fetchAll(PDO::FETCH_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDULION - <?php echo $lang === 'en' ? 'Security Dashboard' : 'Tableau de Bord Sécurité'; ?></title>

    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">

    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-card.red { border-color: #ef4444; background: linear-gradient(135deg, #fee2e2, white); }
        .stat-card.green { border-color: #10b981; background: linear-gradient(135deg, #d1fae5, white); }
        .stat-card.blue { border-color: #2563eb; background: linear-gradient(135deg, #dbeafe, white); }
        .stat-card.gold { border-color: #f59e0b; background: linear-gradient(135deg, #fef3c7, white); }
        .stat-card h4 { color: #374151; margin-bottom: 0.5rem; font-size: 0.875rem; }
        .stat-card .number { font-size: 2rem; font-weight: bold; margin: 0.5rem 0; }

        .alert-box {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .alert-box.danger { border-color: #ef4444; background: linear-gradient(135deg, #fee2e2, white); }
        .alert-box.warning { border-color: #f59e0b; background: linear-gradient(135deg, #fef3c7, white); }
        .alert-box.info { border-color: #2563eb; background: linear-gradient(135deg, #dbeafe, white); }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
            font-size: 0.875rem;
            white-space: nowrap;
        }
        .btn-red { background: #ef4444; color: white; }
        .btn-red:hover { background: #dc2626; }
        .btn-blue { background: #2563eb; color: white; }
        .btn-blue:hover { background: #1e40af; }
        .btn-gray { background: #6b7280; color: white; }
        .btn-gray:hover { background: #4b5563; }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }
        .quick-link {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
        }
        .quick-link:hover {
            border-color: #ef4444;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .quick-links { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .stats-grid, .quick-links { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>

<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="color: #dc2626; font-size: 2rem; margin-bottom: 0.5rem;">
                    🔒 <?php echo $lang === 'en' ? 'Security Dashboard' : 'Tableau de Bord Sécurité'; ?>
                </h1>
                <p style="color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Monitor and manage system security' : 'Surveiller et gérer la sécurité du système'; ?>
                </p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card red">
                <h4><?php echo $lang === 'en' ? 'Failed Login Attempts' : 'Tentatives Échec'; ?></h4>
                <div class="number" style="color: #ef4444;"><?php echo (int)$stats['failed_logins']; ?></div>
                <p style="font-size: 0.875rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Last 24 hours' : 'Dernières 24h'; ?></p>
            </div>

            <div class="stat-card green">
                <h4><?php echo $lang === 'en' ? 'Successful Logins' : 'Connexions Réussies'; ?></h4>
                <div class="number" style="color: #10b981;"><?php echo (int)$stats['successful_logins']; ?></div>
                <p style="font-size: 0.875rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Last 24 hours' : 'Dernières 24h'; ?></p>
            </div>

            <div class="stat-card blue">
                <h4><?php echo $lang === 'en' ? 'Active Sessions' : 'Sessions Actives'; ?></h4>
                <div class="number" style="color: #2563eb;"><?php echo (int)$stats['active_sessions']; ?></div>
                <p style="font-size: 0.875rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Currently logged in' : 'Actuellement connecté'; ?></p>
            </div>

            <div class="stat-card gold">
                <h4><?php echo $lang === 'en' ? 'Security Alerts' : 'Alertes Sécurité'; ?></h4>
                <div class="number" style="color: #f59e0b;"><?php echo (int)$stats['pending_alerts']; ?></div>
                <p style="font-size: 0.875rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Pending review' : 'En attente'; ?></p>
            </div>
        </div>

        <!-- Recent Security Alerts -->
        <div>
            <h3 style="margin-bottom: 1rem; color: #dc2626;">
                🚨 <?php echo $lang === 'en' ? 'Recent Security Alerts' : 'Alertes Sécurité Récentes'; ?>
            </h3>

            <?php if (empty($alerts)): ?>
                <div style="background: #f0fdf4; padding: 2rem; text-align: center; border-radius: 10px; border-left: 4px solid #10b981;">
                    <p style="color: #065f46; font-size: 1.125rem;">
                        ✅ <?php echo $lang === 'en' ? 'No security alerts - All systems secure' : 'Aucune alerte - Tous les systèmes sont sécurisés'; ?>
                    </p>
                </div>
            <?php else: ?>
                <?php foreach ($alerts as $alert): ?>
                    <?php
                        $severity = $alert['severity'] ?? 'info'; // danger | warning | info
                        $title = $alert['title'] ?? '';
                        $desc = $alert['description'] ?? '';
                        $created = $alert['created_at'] ?? null;

                        $label = 'ℹ️ ' . ($lang === 'en' ? 'INFO' : 'INFO');
                        if ($severity === 'danger') $label = '🚨 ' . ($lang === 'en' ? 'CRITICAL' : 'CRITIQUE');
                        if ($severity === 'warning') $label = '⚠️ ' . ($lang === 'en' ? 'WARNING' : 'AVERTISSEMENT');
                    ?>

                    <div class="alert-box <?php echo htmlspecialchars($severity); ?>">
                        <div style="flex: 1;">
                            <strong style="color: #991b1b;">
                                <?php echo $label; ?>: <?php echo htmlspecialchars($title); ?>
                            </strong>

                            <p style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                                <?php echo htmlspecialchars($desc); ?>
                            </p>

                            <p style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem;">
                                <?php echo $created ? date('M d, Y H:i', strtotime($created)) : ''; ?>
                            </p>
                        </div>

                        <div style="display: flex; gap: 0.5rem;">
                            <a href="view_alert.php?id=<?php echo (int)$alert['id']; ?>" class="btn btn-blue">
                                <?php echo $lang === 'en' ? 'View' : 'Voir'; ?>
                            </a>
                            <a href="dismiss_alert.php?id=<?php echo (int)$alert['id']; ?>" class="btn btn-gray">
                                <?php echo $lang === 'en' ? 'Dismiss' : 'Ignorer'; ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Quick Links -->
        <div class="quick-links">
            <a href="login_monitoring.php" class="quick-link">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🔐</div>
                <h4 style="color: #dc2626; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'Login Monitoring' : 'Surveillance Connexions'; ?>
                </h4>
                <p style="font-size: 0.875rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Track all login attempts' : 'Suivre toutes les tentatives'; ?>
                </p>
            </a>

            <a href="active_sessions.php" class="quick-link">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">👥</div>
                <h4 style="color: #dc2626; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'Active Sessions' : 'Sessions Actives'; ?>
                </h4>
                <p style="font-size: 0.875rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'View logged-in users' : 'Voir utilisateurs connectés'; ?>
                </p>
            </a>

            <a href="activity_logs.php" class="quick-link">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📋</div>
                <h4 style="color: #dc2626; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'Activity Logs' : 'Journaux d\'Activité'; ?>
                </h4>
                <p style="font-size: 0.875rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Audit system changes' : 'Auditer les changements'; ?>
                </p>
            </a>

            <a href="security_settings.php" class="quick-link">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">⚙️</div>
                <h4 style="color: #dc2626; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'Security Settings' : 'Paramètres Sécurité'; ?>
                </h4>
                <p style="font-size: 0.875rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Configure policies' : 'Configurer les politiques'; ?>
                </p>
            </a>

            <a href="ip_management.php" class="quick-link">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🌐</div>
                <h4 style="color: #dc2626; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'IP Management' : 'Gestion IP'; ?>
                </h4>
                <p style="font-size: 0.875rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Whitelist/Blacklist IPs' : 'Whitelist/Blacklist'; ?>
                </p>
            </a>

            <a href="blocked_accounts.php" class="quick-link">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🚫</div>
                <h4 style="color: #dc2626; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'Blocked Accounts' : 'Comptes Bloqués'; ?>
                </h4>
                <p style="font-size: 0.875rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Manage locked accounts' : 'Gérer comptes verrouillés'; ?>
                </p>
            </a>
        </div>

    </main>
</div>
</body>
</html>
