<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

/**
 * Helper: safe numeric
 */
function safe_int($v, $default = 0) {
    return is_numeric($v) ? (int)$v : (int)$default;
}
function safe_float($v, $default = 0.0) {
    return is_numeric($v) ? (float)$v : (float)$default;
}

/**
 * Time filter (UI only for now)
 * You can later wire the buttons to ?range=today|week|month
 */
$range = $_GET['range'] ?? 'month';

$dateWhere = "1=1";
if ($range === 'today') {
    $dateWhere = "DATE(submitted_at) = CURDATE()";
} elseif ($range === 'week') {
    $dateWhere = "submitted_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
} else { // month (default)
    $dateWhere = "submitted_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
}

/**
 * STATS (payments table assumed)
 * statuses: pending / verified / rejected (adjust to your real values if different)
 */
$stats = [
    'total_collected' => 0,
    'total_payments' => 0,
    'schools_with_payments' => 0,
    'pending_verification' => 0,
    'failed_rejected' => 0,
];

try {
    // total collected + total payments
    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) AS total_payments,
            COALESCE(SUM(CASE WHEN status = 'verified' THEN amount ELSE 0 END), 0) AS total_collected,
            COALESCE(SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END), 0) AS pending_verification,
            COALESCE(SUM(CASE WHEN status IN ('failed','rejected') THEN 1 ELSE 0 END), 0) AS failed_rejected
        FROM payments
        WHERE $dateWhere
    ");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $stats['total_payments'] = safe_int($row['total_payments'] ?? 0);
    $stats['total_collected'] = safe_float($row['total_collected'] ?? 0);
    $stats['pending_verification'] = safe_int($row['pending_verification'] ?? 0);
    $stats['failed_rejected'] = safe_int($row['failed_rejected'] ?? 0);

    // schools with payments (distinct)
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT school_id) AS schools_with_payments
        FROM payments
        WHERE $dateWhere
    ");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    $stats['schools_with_payments'] = safe_int($row['schools_with_payments'] ?? 0);

} catch (Throwable $e) {
    // Optional: error_log($e->getMessage());
}

/**
 * Payment method breakdown (adjust method values to match your DB)
 * Example methods: orange_money, mtn_momo, bank_cash
 */
$payment_methods = [
    'orange_money' => ['count' => 0, 'amount' => 0],
    'mtn_momo'     => ['count' => 0, 'amount' => 0],
    'bank_cash'    => ['count' => 0, 'amount' => 0],
];

try {
    $stmt = $pdo->prepare("
        SELECT method,
               COUNT(*) AS cnt,
               COALESCE(SUM(CASE WHEN status='verified' THEN amount ELSE 0 END), 0) AS amt
        FROM payments
        WHERE $dateWhere
        GROUP BY method
    ");
    $stmt->execute();
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $m = $r['method'] ?? '';
        if (isset($payment_methods[$m])) {
            $payment_methods[$m]['count']  = safe_int($r['cnt'] ?? 0);
            $payment_methods[$m]['amount'] = safe_float($r['amt'] ?? 0);
        }
    }
} catch (Throwable $e) {
    // Optional: error_log($e->getMessage());
}

/**
 * Table preview: latest 20 payments
 */
$payments = [];
try {
    $stmt = $pdo->prepare("
        SELECT
            p.id,
            p.submitted_at,
            p.amount,
            p.method,
            p.status,
            p.parent_name,
            p.parent_phone,
            p.student_name,
            s.school_name
        FROM payments p
        LEFT JOIN schools s ON s.id = p.school_id
        WHERE $dateWhere
        ORDER BY p.submitted_at DESC
        LIMIT 20
    ");
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    // Optional: error_log($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang === 'en' ? 'Payment Oversight' : 'Surveillance Paiements'; ?> - EDULION</title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">

    <style>
        /* Desktop-only hint (optional) */
        .desktop-only-note{
            background:#fef3c7;
            border-left:4px solid #f59e0b;
            padding:1rem;
            border-radius:0.75rem;
            margin-bottom:1.5rem;
            color:#92400e;
            font-weight:600;
        }

        .stats-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 10px; border-left: 4px solid; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stat-card.green { border-color: #10b981; background: linear-gradient(135deg, #d1fae5, white); }
        .stat-card.blue { border-color: #2563eb; background: linear-gradient(135deg, #dbeafe, white); }
        .stat-card.gold { border-color: #f59e0b; background: linear-gradient(135deg, #fef3c7, white); }
        .stat-card.red { border-color: #ef4444; background: linear-gradient(135deg, #fee2e2, white); }
        .stat-card h4 { color: #374151; margin-bottom: 0.5rem; font-size: 0.9rem; }
        .stat-card .number { font-size: 1.75rem; font-weight: bold; margin: 0.5rem 0; }

        .payment-method-card { background: white; padding: 1rem; border-radius: 8px; border: 2px solid; }
        .payment-method-card.orange { border-color: #f59e0b; }
        .payment-method-card.yellow { border-color: #eab308; }
        .payment-method-card.blue { border-color: #2563eb; }

        .btn { padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; font-size: 0.95rem; }
        .btn-green { background: #10b981; color: white; }
        .btn-blue { background: #2563eb; color: white; }
        .btn-gold { background: #f59e0b; color: white; }
        .btn-outline { background: white; color: #374151; border: 2px solid #e5e7eb; }

        .badge { padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.8rem; font-weight: bold; display: inline-block; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-gold { background: #fef3c7; color: #92400e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }

        table { width: 100%; border-collapse: collapse; background: white; }
        table th, table td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #e5e7eb; font-size: 0.95rem; }
        table th { background: #f3f4f6; font-weight: bold; }
        table tr:hover { background: #f9fafb; }

        /* No mobile breakpoint here (desktop-only) */
    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>
    <div class="main-container">
<?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">
        <h1 style="color: #059669; font-size: 2rem; margin-bottom: 0.5rem;">
            💰 <?php echo $lang === 'en' ? 'Payment Oversight' : 'Surveillance des Paiements'; ?>
        </h1>
        <p style="color: #6b7280; margin-bottom: 1rem;">
            <?php echo $lang === 'en'
                ? 'Monitor and manage all payment activities across all schools'
                : 'Surveiller et gérer toutes les activités de paiement'; ?>
        </p>

        <div class="desktop-only-note">
            🖥️ <?php echo $lang === 'en'
                ? 'This dashboard is designed for desktop/larger screens.'
                : 'Ce tableau de bord est conçu pour ordinateur/grand écran.'; ?>
        </div>

        <!-- Time Period Selector (wired to ?range=...) -->
        <div style="margin-bottom: 1.25rem; display: flex; gap: 0.75rem;">
            <a class="btn <?php echo $range==='today'?'btn-green':'btn-outline'; ?>" href="?range=today">
                <?php echo $lang === 'en' ? 'Today' : 'Aujourd\'hui'; ?>
            </a>
            <a class="btn <?php echo $range==='week'?'btn-green':'btn-outline'; ?>" href="?range=week">
                <?php echo $lang === 'en' ? 'This Week' : 'Cette Semaine'; ?>
            </a>
            <a class="btn <?php echo $range==='month'?'btn-green':'btn-outline'; ?>" href="?range=month">
                <?php echo $lang === 'en' ? 'This Month' : 'Ce Mois'; ?>
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card green">
                <h4><?php echo $lang === 'en' ? 'Total Collected' : 'Total Collecté'; ?></h4>
                <div class="number" style="color: #10b981;">
                    <?php echo number_format((float)$stats['total_collected']); ?> <span style="font-size: 1rem;">XAF</span>
                </div>
                <p style="font-size: 0.9rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Verified only' : 'Vérifiés uniquement'; ?></p>
            </div>

            <div class="stat-card blue">
                <h4><?php echo $lang === 'en' ? 'Total Payments' : 'Total Paiements'; ?></h4>
                <div class="number" style="color: #2563eb;"><?php echo (int)$stats['total_payments']; ?></div>
                <p style="font-size: 0.9rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Transactions' : 'Transactions'; ?></p>
            </div>

            <div class="stat-card blue">
                <h4><?php echo $lang === 'en' ? 'Schools with Payments' : 'Écoles avec Paiements'; ?></h4>
                <div class="number" style="color: #2563eb;"><?php echo (int)$stats['schools_with_payments']; ?></div>
                <p style="font-size: 0.9rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Unique schools' : 'Écoles uniques'; ?></p>
            </div>

            <div class="stat-card gold">
                <h4><?php echo $lang === 'en' ? 'Pending Verification' : 'En Attente Vérif.'; ?></h4>
                <div class="number" style="color: #f59e0b;"><?php echo (int)$stats['pending_verification']; ?></div>
                <p style="font-size: 0.9rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Needs review' : 'À vérifier'; ?></p>
            </div>

            <div class="stat-card red">
                <h4><?php echo $lang === 'en' ? 'Failed/Rejected' : 'Échoué/Rejeté'; ?></h4>
                <div class="number" style="color: #ef4444;"><?php echo (int)$stats['failed_rejected']; ?></div>
                <p style="font-size: 0.9rem; color: #6b7280;"><?php echo $lang === 'en' ? 'Attention required' : 'Attention requise'; ?></p>
            </div>
        </div>

        <!-- Payment Methods Breakdown -->
        <h3 style="margin: 1.75rem 0 1rem; color: #374151;">
            <?php echo $lang === 'en' ? 'Payment Methods Breakdown' : 'Répartition Modes de Paiement'; ?>
        </h3>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 2rem;">
            <div class="payment-method-card orange">
                <h4 style="color: #92400e;">🟠 Orange Money</h4>
                <p style="font-size: 1.5rem; font-weight: bold; color: #f59e0b; margin: 0.5rem 0;">
                    <?php echo number_format((float)$payment_methods['orange_money']['amount']); ?> XAF
                </p>
                <p style="font-size: 0.9rem; color: #6b7280;">
                    <?php echo (int)$payment_methods['orange_money']['count']; ?> <?php echo $lang === 'en' ? 'transactions' : 'transactions'; ?>
                </p>
            </div>

            <div class="payment-method-card yellow">
                <h4 style="color: #854d0e;">🟡 MTN MoMo</h4>
                <p style="font-size: 1.5rem; font-weight: bold; color: #eab308; margin: 0.5rem 0;">
                    <?php echo number_format((float)$payment_methods['mtn_momo']['amount']); ?> XAF
                </p>
                <p style="font-size: 0.9rem; color: #6b7280;">
                    <?php echo (int)$payment_methods['mtn_momo']['count']; ?> <?php echo $lang === 'en' ? 'transactions' : 'transactions'; ?>
                </p>
            </div>

            <div class="payment-method-card blue">
                <h4 style="color: #1e40af;">🏦 <?php echo $lang === 'en' ? 'Bank/Cash' : 'Banque/Espèces'; ?></h4>
                <p style="font-size: 1.5rem; font-weight: bold; color: #2563eb; margin: 0.5rem 0;">
                    <?php echo number_format((float)$payment_methods['bank_cash']['amount']); ?> XAF
                </p>
                <p style="font-size: 0.9rem; color: #6b7280;">
                    <?php echo (int)$payment_methods['bank_cash']['count']; ?> <?php echo $lang === 'en' ? 'transactions' : 'transactions'; ?>
                </p>
            </div>
        </div>

        <!-- Payments Table -->
        <div style="background: white; padding: 1.25rem; border-radius: 10px; border: 2px solid #e5e7eb;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="color: #059669;">
                    <?php echo $lang === 'en' ? 'Latest Payments' : 'Derniers Paiements'; ?>
                </h3>
                <div style="display:flex; gap:0.5rem;">
                    <button class="btn btn-green" type="button">📥 <?php echo $lang === 'en' ? 'Export Excel' : 'Exporter Excel'; ?></button>
                    <button class="btn btn-blue" type="button">📄 <?php echo $lang === 'en' ? 'PDF Report' : 'Rapport PDF'; ?></button>
                </div>
            </div>

            <table>
                <thead>
                <tr>
                    <th><?php echo $lang === 'en' ? 'ID' : 'ID'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Date' : 'Date'; ?></th>
                    <th><?php echo $lang === 'en' ? 'School' : 'École'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Student' : 'Étudiant'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Parent' : 'Parent'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Amount' : 'Montant'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Method' : 'Méthode'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Status' : 'Statut'; ?></th>
                    <th><?php echo $lang === 'en' ? 'Actions' : 'Actions'; ?></th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="9" style="padding: 1rem; color:#6b7280;">
                            <?php echo $lang === 'en' ? 'No payments found.' : 'Aucun paiement trouvé.'; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                        <?php
                            $status = $p['status'] ?? 'pending';
                            $statusBadge = 'badge-blue';
                            if ($status === 'verified') $statusBadge = 'badge-green';
                            if (in_array($status, ['failed','rejected'], true)) $statusBadge = 'badge-red';
                            if ($status === 'pending') $statusBadge = 'badge-gold';

                            $method = $p['method'] ?? '';
                            $methodLabel = $method;
                            if ($method === 'orange_money') $methodLabel = '🟠 Orange';
                            if ($method === 'mtn_momo') $methodLabel = '🟡 MTN';
                            if ($method === 'bank_cash') $methodLabel = '🏦 Bank/Cash';
                        ?>
                        <tr>
                            <td><strong>#<?php echo htmlspecialchars((string)$p['id']); ?></strong></td>
                            <td><?php echo htmlspecialchars(date('M d, Y H:i', strtotime($p['submitted_at'] ?? 'now'))); ?></td>
                            <td><?php echo htmlspecialchars($p['school_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($p['student_name'] ?? ''); ?></td>
                            <td>
                                <?php echo htmlspecialchars($p['parent_name'] ?? ''); ?><br>
                                <small style="color:#6b7280;"><?php echo htmlspecialchars($p['parent_phone'] ?? ''); ?></small>
                            </td>
                            <td><strong><?php echo number_format((float)($p['amount'] ?? 0)); ?> XAF</strong></td>
                            <td><span class="badge badge-gold"><?php echo htmlspecialchars($methodLabel); ?></span></td>
                            <td><span class="badge <?php echo $statusBadge; ?>"><?php echo strtoupper(htmlspecialchars($status)); ?></span></td>
                            <td>
                                <a class="btn btn-blue" style="padding:0.35rem 0.75rem;" href="payment_detail.php?id=<?php echo urlencode((string)$p['id']); ?>">
                                    👁️ <?php echo $lang === 'en' ? 'View' : 'Voir'; ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Quick Links -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 2rem;">
            <a href="school_summaries.php" style="background: white; padding: 1.5rem; border-radius: 10px; border: 2px solid #e5e7eb; text-align: center; text-decoration: none;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🏫</div>
                <h4 style="color: #059669; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'School Summaries' : 'Résumés Écoles'; ?>
                </h4>
                <p style="font-size: 0.95rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Per-school revenue' : 'Revenus par école'; ?>
                </p>
            </a>

            <a href="payment_alerts.php" style="background: white; padding: 1.5rem; border-radius: 10px; border: 2px solid #e5e7eb; text-align: center; text-decoration: none;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🚨</div>
                <h4 style="color: #059669; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'Alerts & Issues' : 'Alertes & Problèmes'; ?>
                </h4>
                <p style="font-size: 0.95rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Review issues' : 'Vérifier problèmes'; ?>
                </p>
            </a>

            <a href="payment_reports.php" style="background: white; padding: 1.5rem; border-radius: 10px; border: 2px solid #e5e7eb; text-align: center; text-decoration: none;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📊</div>
                <h4 style="color: #059669; margin-bottom: 0.5rem;">
                    <?php echo $lang === 'en' ? 'Reports' : 'Rapports'; ?>
                </h4>
                <p style="font-size: 0.95rem; color: #6b7280;">
                    <?php echo $lang === 'en' ? 'Generate reports' : 'Générer rapports'; ?>
                </p>
            </a>
        </div>

    </main>
</div>
</body>
</html>
