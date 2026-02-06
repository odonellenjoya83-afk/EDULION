<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Expect db_config.php to provide $pdo (PDO).
 * If not, fail with a clear message.
 */
if (!isset($pdo) || !($pdo instanceof PDO)) {
    die("DB Error: \$pdo not found. Your db_config.php must create a PDO instance named \$pdo.");
}

function cfg(array $map, string $key, $default = '') {
    return array_key_exists($key, $map) ? $map[$key] : $default;
}

/**
 * Load config rows
 */
$stmt = $pdo->query("SELECT * FROM platform_config ORDER BY category, display_order");
$settings_rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

$configMap = [];
foreach ($settings_rows as $r) {
    $configMap[$r['config_key']] = (string)$r['config_value'];
}

/**
 * Save changes (safe + logs)
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_config']) && isset($_POST['config']) && is_array($_POST['config'])) {

    $admin_id = (int)($_SESSION['admin_id'] ?? 1);
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $now = date('Y-m-d H:i:s');

    $checkboxKeys = [
        'enable_orange_money',
        'enable_mtn_momo',
        'require_mixed_pin',
        'maintenance_mode',
        'enable_school_self_registration'
    ];

    // normalize missing checkboxes to "0"
    foreach ($checkboxKeys as $cbKey) {
        if (!array_key_exists($cbKey, $_POST['config'])) {
            $_POST['config'][$cbKey] = '0';
        }
    }

    $pdo->beginTransaction();

    $getOld = $pdo->prepare("SELECT config_value FROM platform_config WHERE config_key = ?");
    $upd    = $pdo->prepare("UPDATE platform_config SET config_value = ? WHERE config_key = ?");
    $log    = $pdo->prepare("
        INSERT INTO config_audit_log (admin_id, config_key, old_value, new_value, ip_address, created_at)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($_POST['config'] as $key => $value) {
        $key = trim((string)$key);
        $new_value = is_array($value) ? '' : trim((string)$value);

        $getOld->execute([$key]);
        $old_value = (string)($getOld->fetchColumn() ?? '');

        $upd->execute([$new_value, $key]);
        $log->execute([$admin_id, $key, $old_value, $new_value, $ip, $now]);
    }

    $pdo->commit();

    header('Location: configuration.php?success=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang === 'en' ? 'Platform Configuration' : 'Configuration Plateforme'; ?> - EDULION</title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .config-section {
            background: #fff;
            border: 0.125rem solid #e5e7eb;
            border-left: 1rem solid #E55C84;
            border-radius: 0.625rem;
            padding: 1.75rem;
            margin-bottom: 1.75rem;
        }
        .config-section h3 {
            color: #E55C84;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 0.125rem solid #e5e7eb;
            font-size:2rem;
        }
        .config-item {
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 0.0625rem solid #f3f4f6;
        }
        .config-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .config-item h4 {
            color: #146af5ff;
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }
        .config-item p {
            font-size: 1.5rem;
            color: #323131ff;
            line-height: 1.5;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 0.85rem;
            border: 0.125rem solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 2rem;
            outline: none;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 3.75rem;
            height: 2.125rem;
        }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #d1d5db;
            transition: .25s;
            border-radius: 2rem;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 1.625rem;
            width: 1.625rem;
            left: 0.25rem;
            bottom: 0.25rem;
            background-color: white;
            transition: .25s;
            border-radius: 50%;
        }
        input:checked + .slider { background-color: #fcc200; }
        input:checked + .slider:before { transform: translateX(1.625rem); }

        .btn {
            padding: 0.85rem 1.75rem;
            border-radius: 0.6rem;
            font-weight: 700;
            cursor: pointer;
            border: none;
            font-size: 1.05rem;
        }
        .btn-primary { background: #fcc200; color: #fff; }
        .btn-secondary { background: #6b7280; color: #fff; }

        .notice-success {
            background: #d1fae5;
            border: 0.125rem solid #10b981;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
            color: #065f46;
            font-size: 1.5rem;
        }
        .notice-warning {
            background: #fef3c7;
            padding: 1rem;
            border-radius: 0.5rem;
            border-left: 0.25rem solid #f59e0b;
            margin-bottom: 1.5rem;
        }
        .notice-warning p {
            color: #92400e;
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/../../ITAdmin_header.php';?>
<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php' ?>

    <main class="main-content">
        <h1 style="color:#fcc200;font-size:3rem;margin-bottom:0.5rem;">
            ⚙️ <?php echo $lang === 'en' ? 'Platform Configuration' : 'Configuration de la Plateforme'; ?>
        </h1>
        <p style="color:#6b7280;margin-bottom:2rem;font-size:1.75rem;">
            <?php echo $lang === 'en' ? 'Manage global platform settings and behavior' : 'Gérer les paramètres globaux de la plateforme'; ?>
        </p>

        <?php if (isset($_GET['success'])): ?>
            <div class="notice-success">
                ✅ <?php echo $lang === 'en' ? 'Configuration saved successfully!' : 'Configuration enregistrée avec succès!'; ?>
            </div>
        <?php endif; ?>

        <div class="notice-warning">
            <p>
                ⚠️ <?php echo $lang === 'en'
                    ? 'WARNING: Changes affect the entire platform. All changes are automatically logged.'
                    : 'ATTENTION: Les modifications affectent toute la plateforme. Toutes les modifications sont automatiquement enregistrées.'; ?>
            </p>
        </div>

        <form method="POST" action="configuration.php">

            <div class="config-section">
                <h3>💳 <?php echo $lang === 'en' ? 'Payment Gateway Configuration' : 'Configuration Passerelles de Paiement'; ?></h3>

                <div class="config-item">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;">
                        <div style="flex:1;">
                            <h4><?php echo $lang === 'en' ? 'Enable Orange Money' : 'Activer Orange Money'; ?></h4>
                            <p><?php echo $lang === 'en' ? 'Allow payments via Orange Money mobile wallet' : 'Autoriser paiements via Orange Money'; ?></p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="config[enable_orange_money]" value="1"
                                <?php echo cfg($configMap,'enable_orange_money','1') === '1' ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

                <div class="config-item">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;">
                        <div style="flex:1;">
                            <h4><?php echo $lang === 'en' ? 'Enable MTN Mobile Money' : 'Activer MTN Mobile Money'; ?></h4>
                            <p><?php echo $lang === 'en' ? 'Allow payments via MTN MoMo' : 'Autoriser paiements via MTN MoMo'; ?></p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="config[enable_mtn_momo]" value="1"
                                <?php echo cfg($configMap,'enable_mtn_momo','1') === '1' ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

                <div class="config-item">
                    <h4><?php echo $lang === 'en' ? 'Orange Money API Key' : 'Clé API Orange Money'; ?></h4>
                    <input type="text" name="config[orange_money_api_key]"
                        value="<?php echo htmlspecialchars(cfg($configMap,'orange_money_api_key','')); ?>">
                </div>

                <div class="config-item">
                    <h4><?php echo $lang === 'en' ? 'MTN MoMo API Key' : 'Clé API MTN MoMo'; ?></h4>
                    <input type="text" name="config[mtn_momo_api_key]"
                        value="<?php echo htmlspecialchars(cfg($configMap,'mtn_momo_api_key','')); ?>">
                </div>
            </div>

            <div style="text-align:center;margin-top:2rem;">
                <button type="submit" name="save_config" class="btn btn-primary">
                    💾 <?php echo $lang === 'en' ? 'Save All Configuration' : 'Enregistrer Configuration'; ?>
                </button>
                <button type="reset" class="btn btn-secondary" style="margin-left:1rem;">
                    🔄 <?php echo $lang === 'en' ? 'Reset Changes' : 'Réinitialiser'; ?>
                </button>
            </div>

        </form>
    </main>
</div>
</body>
</html>
