<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

// Get backup history
$backups = db_query("
    SELECT backup_type, backup_size, backup_location, status, created_at
    FROM backup_history
    ORDER BY created_at DESC
    LIMIT 20
");

// Latest backup
$latest = $backups[0] ?? null;
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EDULION - <?php echo $lang === 'en' ? 'Backups' : 'Sauvegardes'; ?></title>

    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">

    <style>
        .backup-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            border: none;
            color: white;
        }

        .btn-green { background: #10b981; }
        .btn-blue  { background: #2563eb; }

        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-failed  { background: #fee2e2; color: #991b1b; }

        table th,
        table td {
            padding: 0.75rem;
            font-size: 0.95rem;
        }

        @media (max-width: 900px) {
            .status-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</head>

<body>
<?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>

<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">

        <h1 style="color:#10b981; font-size:2rem; margin-bottom:0.5rem;">
            💾 <?php echo $lang === 'en' ? 'Backup Management' : 'Gestion des Sauvegardes'; ?>
        </h1>

        <p style="color:#6b7280; font-size:1rem; margin-bottom:2rem;">
            <?php echo $lang === 'en'
                ? 'Monitor and manage system backups'
                : 'Surveiller et gérer les sauvegardes système'; ?>
        </p>

        <!-- Latest Backup -->
        <div class="backup-card" style="border-left:4px solid #10b981;">
            <h3 style="margin-bottom:1rem; color:#10b981; font-size:1.25rem;">
                📊 <?php echo $lang === 'en' ? 'Latest Backup Status' : 'Dernier État Sauvegarde'; ?>
            </h3>

            <?php if ($latest): ?>
                <div class="status-grid" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:1.25rem;">
                    <div>
                        <p style="font-size:0.9rem; color:#6b7280;">
                            <?php echo $lang === 'en' ? 'Last Backup' : 'Dernière Sauvegarde'; ?>
                        </p>
                        <p style="font-weight:600; font-size:1rem;">
                            <?php echo date('M d, Y H:i', strtotime($latest['created_at'])); ?>
                        </p>
                    </div>

                    <div>
                        <p style="font-size:0.9rem; color:#6b7280;">
                            <?php echo $lang === 'en' ? 'Backup Size' : 'Taille Sauvegarde'; ?>
                        </p>
                        <p style="font-weight:600; font-size:1rem;">
                            <?php echo round($latest['backup_size'] / (1024 ** 3), 2); ?> GB
                        </p>
                    </div>

                    <div>
                        <p style="font-size:0.9rem; color:#6b7280;">
                            <?php echo $lang === 'en' ? 'Status' : 'Statut'; ?>
                        </p>
                        <span class="badge <?php echo $latest['status'] === 'success' ? 'badge-success' : 'badge-failed'; ?>">
                            <?php echo strtoupper($latest['status']); ?>
                        </span>
                    </div>
                </div>
            <?php else: ?>
                <p style="font-size:1rem; color:#6b7280;">
                    <?php echo $lang === 'en' ? 'No backups found' : 'Aucune sauvegarde trouvée'; ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Actions -->
        <div style="text-align:center; margin:2.5rem 0;">
            <button class="btn btn-green">
                ▶️ <?php echo $lang === 'en' ? 'Trigger Manual Backup' : 'Déclencher Sauvegarde Manuelle'; ?>
            </button>

            <button class="btn btn-blue" style="margin-left:1rem;">
                📥 <?php echo $lang === 'en' ? 'Download Latest Backup' : 'Télécharger Dernière Sauvegarde'; ?>
            </button>
        </div>

        <!-- History -->
        <h3 style="margin:2rem 0 1rem; color:#374151; font-size:1.25rem;">
            📋 <?php echo $lang === 'en' ? 'Backup History' : 'Historique Sauvegardes'; ?>
        </h3>

        <table style="width:100%; background:white; border-collapse:collapse;">
            <thead>
                <tr style="background:#f3f4f6;">
                    <th><?php echo $lang === 'en' ? 'Date / Time' : 'Date / Heure'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Type' : 'Type'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Size' : 'Taille'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Location' : 'Emplacement'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Status' : 'Statut'; ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($backups as $backup): ?>
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <td><?php echo date('M d, Y H:i', strtotime($backup['created_at'])); ?></td>
                        <td><?php echo ucfirst($backup['backup_type']); ?></td>
                        <td><?php echo round($backup['backup_size'] / (1024 ** 3), 2); ?> GB</td>
                        <td><?php echo htmlspecialchars($backup['backup_location']); ?></td>
                        <td>
                            <span class="badge <?php echo $backup['status'] === 'success' ? 'badge-success' : 'badge-failed'; ?>">
                                <?php echo strtoupper($backup['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>
</div>
</body>
</html>
