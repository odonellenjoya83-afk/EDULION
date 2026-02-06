<?php
// ===============================
// Bootstrap
// ===============================
require_once __DIR__ . '/../../../db_config.php';   // Edulion/db_config.php (PDO)
require_once __DIR__ . '/../../translations.php';   // ITADMIN/translations.php

$lang = $lang ?? 'en';

// ===============================
// Get recent generated reports
// ===============================
$reports = db_query(
    "SELECT id, report_type, report_title, file_path, file_size, created_at
     FROM generated_reports
     ORDER BY created_at DESC
     LIMIT 20"
);
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang === 'en' ? 'Reports' : 'Rapports'; ?> - EDULION</title>

    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">

    <style>
        .report-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            border: none;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        .btn-blue { background: #2563eb; }
        .btn-green { background: #10b981; }
        .btn:hover { opacity: .95; }

        table { width: 100%; background: white; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; }
        thead tr { background: #f3f4f6; }
        th { border-bottom: 2px solid #e5e7eb; }
        tr { border-bottom: 1px solid #e5e7eb; }
    </style>
</head>
<body>

<?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>

<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">

        <h1 style="color: #2563eb; font-size: 4rem; margin-bottom: .5rem;">
            📊 <?php echo $lang === 'en' ? 'Reports & Analytics' : 'Rapports et Analyses'; ?>
        </h1>
        <p style="color: #6b7280; margin-bottom: 2rem;">
            <?php echo $lang === 'en'
                ? 'Generate and export platform performance reports'
                : 'Générer et exporter les rapports de performance de la plateforme'; ?>
        </p>

        <!-- ===============================
             Report Generator
        ================================ -->
        <div class="report-card" style="border-left: 4px solid #2563eb;">
            <h3 style="margin-bottom: 1rem; color: #2563eb;">
                ✨ <?php echo $lang === 'en' ? 'Generate New Report' : 'Générer un Nouveau Rapport'; ?>
            </h3>

            <form method="POST" action="generate_report.php">
                <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1rem;">

                    <div>
                        <label><strong><?php echo $lang === 'en' ? 'Report Type' : 'Type de Rapport'; ?></strong></label>
                        <select name="report_type" class="input"style="font-size: 1.5rem; font-weight: 500;">
                            <option value="payment_volume"><?php echo $lang === 'en' ? 'Payment Volume by School' : 'Volume de Paiements par École'; ?></option>
                            <option value="failed_payments"><?php echo $lang === 'en' ? 'Failed Payments' : 'Paiements Échoués'; ?></option>
                            <option value="active_schools"><?php echo $lang === 'en' ? 'Most Active Schools' : 'Écoles les Plus Actives'; ?></option>
                            <option value="system_uptime"><?php echo $lang === 'en' ? 'System Uptime' : 'Disponibilité Système'; ?></option>
                            <option value="whatsapp_delivery"><?php echo $lang === 'en' ? 'WhatsApp Delivery Rate' : 'Taux Livraison WhatsApp'; ?></option>
                            <option value="sms_delivery"><?php echo $lang === 'en' ? 'SMS Delivery Rate' : 'Taux Livraison SMS'; ?></option>
                        </select>
                    </div>

                    <div>
                        <label><strong><?php echo $lang === 'en' ? 'Date Range' : 'Période'; ?></strong></label>
                        <select name="date_range" class="input"style="font-size: 1.5rem; font-weight: 500;">
                            <option value="7days"><?php echo $lang === 'en' ? 'Last 7 Days' : '7 Derniers Jours'; ?></option>
                            <option value="30days"><?php echo $lang === 'en' ? 'Last 30 Days' : '30 Derniers Jours'; ?></option>
                            <option value="this_month"><?php echo $lang === 'en' ? 'This Month' : 'Ce Mois'; ?></option>
                            <option value="custom"><?php echo $lang === 'en' ? 'Custom Range' : 'Plage Personnalisée'; ?></option>
                        </select>
                    </div>

                    <div>
                        <label><strong><?php echo $lang === 'en' ? 'Export Format' : 'Format'; ?></strong></label>
                        <select name="export_format" class="input"style="font-size: 1.5rem; font-weight: 500;">
                            <option value="pdf">PDF</option>
                            <option value="csv">CSV</option>
                            <option value="excel">Excel</option>
                        </select>
                    </div>
                </div>

                <div style="text-align:center;">
                    <button type="submit" class="btn btn-blue"style="font-size: 2rem; font-weight: 500;">
                        📊 <?php echo $lang === 'en' ? 'Generate Report' : 'Générer le Rapport'; ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- ===============================
             Recent Reports
        ================================ -->
        <h3 style="margin:2rem 0 1rem; color:#374151;">
            📋 <?php echo $lang === 'en' ? 'Recent Reports' : 'Rapports Récents'; ?>
        </h3>

        <?php if (empty($reports)): ?>
            <div class="report-card">
                <p style="color:#6b7280;">
                    <?php echo $lang === 'en' ? 'No reports generated yet.' : 'Aucun rapport généré pour le moment.'; ?>
                </p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th><?php echo $lang === 'en' ? 'Title' : 'Titre'; ?></th>
                        <th><?php echo $lang === 'en' ? 'Type' : 'Type'; ?></th>
                        <th><?php echo $lang === 'en' ? 'Generated' : 'Généré le'; ?></th>
                        <th><?php echo $lang === 'en' ? 'Size' : 'Taille'; ?></th>
                        <th><?php echo $lang === 'en' ? 'Action' : 'Action'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($report['report_title']); ?></td>
                            <td><?php echo ucfirst(str_replace('_',' ', $report['report_type'])); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($report['created_at'])); ?></td>
                            <td><?php echo round(($report['file_size'] ?? 0) / 1024, 2); ?> KB</td>
                            <td>
                                <?php if (!empty($report['file_path'])): ?>
                                    <a href="<?php echo htmlspecialchars($report['file_path']); ?>" class="btn btn-green">
                                        📥 <?php echo $lang === 'en' ? 'Download' : 'Télécharger'; ?>
                                    </a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </main>
</div>
</body>
</html>
