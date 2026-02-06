<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

// Filters
$filter_action = $_GET['action'] ?? 'all';
$filter_time   = $_GET['time'] ?? 'all';

// Build query safely (PDO)
$sql = "SELECT id, admin_id, action, entity_type, entity_id, description, ip_address, device_info, created_at
        FROM audit_logs
        WHERE 1=1";

$params = [];

if ($filter_action !== 'all') {
    $sql .= " AND action = :action";
    $params['action'] = $filter_action;
}

if ($filter_time === '7days') {
    $sql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
} elseif ($filter_time === '30days') {
    $sql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
}

$sql .= " ORDER BY created_at DESC LIMIT 50";

// Fetch logs
$logs = db_query($sql, $params);
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDULION - <?php echo $lang === 'en' ? 'Audit Logs' : 'Journaux d\'Audit'; ?></title>

    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">

    <style>
        .log-entry {
            background: white;
            border: 2px solid #e5e7eb;
            border-left: 4px solid #ef4444;
            border-radius: 10px;
            padding: 1.25rem;
            margin-bottom: 1rem;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .badge-critical { background: #fee2e2; color: #991b1b; }
        .badge-warning  { background: #fef3c7; color: #92400e; }
        .badge-info     { background: #dbeafe; color: #1e40af; }

        /* If you want bigger dropdown fonts */
        .input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 1.05rem;
            font-weight: 500;
            background: white;
        }

        .btn-danger {
            width: 100%;
            padding: 0.75rem;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .filter-grid { grid-template-columns: 1fr !important; }
            .meta-grid { grid-template-columns: 1fr 1fr !important; }
        }
    </style>
</head>

<body>
<?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>

<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">

        <h1 style="color:#ef4444; font-size:3rem; margin-bottom:0.5rem;">
            📋 <?php echo $lang === 'en' ? 'Audit Logs' : 'Journaux d\'Audit'; ?>
        </h1>
        <p style="color:#6b7280; margin-bottom:2rem;">
            <?php echo $lang === 'en'
                ? 'Chronological list of sensitive platform actions (Read-Only)'
                : 'Liste chronologique des actions sensibles (Lecture seule)'; ?>
        </p>

        <div style="background:#fee2e2; padding:1rem; border-radius:0.5rem; border-left:4px solid #ef4444; margin-bottom:1.5rem;">
            <p style="color:#991b1b; font-weight:600; margin:0;">
                🔒 <?php echo $lang === 'en'
                    ? 'READ-ONLY: Logs cannot be edited or deleted by anyone'
                    : 'LECTURE SEULE: Les journaux ne peuvent être modifiés ou supprimés'; ?>
            </p>
        </div>

        <!-- Filters -->
        <form method="GET" style="background:white; padding:1.5rem; border-radius:10px; border:2px solid #e5e7eb; margin-bottom:1.5rem;">
            <div class="filter-grid" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:1rem;">

                <div>
                    <label style="display:block; font-weight:600;font-size:2rem; margin-bottom:0.5rem;">
                        <?php echo $lang === 'en' ? 'Filter by Action' : 'Filtrer par Action'; ?>
                    </label>

                    <select name="action" class="input"style="font-size: 1.5rem; font-weight: 500;">
                        <option value="all" <?php echo $filter_action === 'all' ? 'selected' : ''; ?>>
                            <?php echo $lang === 'en' ? 'All Actions' : 'Toutes Actions'; ?>
                        </option>

                        <?php
                        $actions = [
                            'admin_login' => ($lang === 'en' ? 'Admin Login' : 'Connexion Admin'),
                            'password_reset' => ($lang === 'en' ? 'Password Reset' : 'Réinit. Mot de Passe'),
                            'school_approval' => ($lang === 'en' ? 'School Approval' : 'Approbation École'),
                            'payment_status_change' => ($lang === 'en' ? 'Payment Status Change' : 'Changement Statut Paiement'),
                            'config_update' => ($lang === 'en' ? 'Config Update' : 'Mise à Jour Config'),
                        ];
                        foreach ($actions as $val => $label) {
                            $selected = ($filter_action === $val) ? 'selected' : '';
                            echo "<option value=\"" . htmlspecialchars($val) . "\" $selected>" . htmlspecialchars($label) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-weight:600; margin-bottom:0.5rem;">
                        <?php echo $lang === 'en' ? 'Time Period' : 'Période'; ?>
                    </label>

                    <select name="time" class="input"style="font-size: 1.5rem; font-weight: 500;">
                        <option value="all" <?php echo $filter_time === 'all' ? 'selected' : ''; ?>>
                            <?php echo $lang === 'en' ? 'All Time' : 'Tout Temps'; ?>
                        </option>
                        <option value="7days" <?php echo $filter_time === '7days' ? 'selected' : ''; ?>>
                            <?php echo $lang === 'en' ? 'Last 7 Days' : '7 Derniers Jours'; ?>
                        </option>
                        <option value="30days" <?php echo $filter_time === '30days' ? 'selected' : ''; ?>>
                            <?php echo $lang === 'en' ? 'Last 30 Days' : '30 Derniers Jours'; ?>
                        </option>
                    </select>
                </div>

                <div style="display:flex; align-items:flex-end;">
                    <button type="submit" class="btn-danger"style="font-size: 1.5rem; font-weight: 500;">
                        <?php echo $lang === 'en' ? 'Apply Filters' : 'Appliquer Filtres'; ?>
                    </button>
                </div>

            </div>
        </form>

        <!-- Audit Log Entries -->
        <h3 style="margin-bottom:1rem; color:#374151;">
            <?php echo $lang === 'en' ? 'Recent Activity' : 'Activité Récente'; ?> (<?php echo count($logs); ?>)
        </h3>

        <?php if (empty($logs)): ?>
            <div style="background:#f9fafb; padding:2rem; border-radius:10px; border:2px solid #e5e7eb; text-align:center;">
                <p style="margin:0; color:#6b7280;">
                    <?php echo $lang === 'en' ? 'No logs found for this filter.' : 'Aucun journal trouvé pour ce filtre.'; ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($logs as $log): ?>
                <?php
                $entityType = $log['entity_type'] ?: 'SYSTEM';
                ?>
                <div class="log-entry">
                    <div style="display:flex; justify-content:space-between; align-items:start; gap:1rem; margin-bottom:0.5rem;">
                        <h4 style="color:#991b1b; font-size:1.5rem; margin:0;">
                            <?php echo htmlspecialchars($log['action']); ?>
                        </h4>
                        <span class="badge badge-critical"><?php echo htmlspecialchars(strtoupper($entityType)); ?></span>
                    </div>

                    <p style="font-size:2rem; color:#374151; margin:0 0 0.75rem 0;">
                        <?php echo htmlspecialchars($log['description']); ?>
                    </p>

                    <div class="meta-grid" style="font-size:1.5rem; color:#6b7280; display:grid; grid-template-columns: repeat(4, 1fr); gap:1rem;">
                        <div><strong><?php echo $lang === 'en' ? 'Who' : 'Qui'; ?>:</strong> Admin ID <?php echo safe_int($log['admin_id']); ?></div>
                        <div><strong><?php echo $lang === 'en' ? 'When' : 'Quand'; ?>:</strong> <?php echo date('M d, Y H:i', strtotime($log['created_at'])); ?></div>
                        <div><strong><?php echo $lang === 'en' ? 'IP' : 'IP'; ?>:</strong> <?php echo htmlspecialchars($log['ip_address'] ?? ''); ?></div>
                        <div><strong><?php echo $lang === 'en' ? 'Device' : 'Appareil'; ?>:</strong> <?php echo htmlspecialchars($log['device_info'] ?: 'N/A'); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </main>
</div>
</body>
</html>
