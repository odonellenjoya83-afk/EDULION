<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

$staff_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($staff_id <= 0) {
    die('Invalid staff id');
}

// ✅ Load staff (PDO helper)
$staff = db_query_single(
    "SELECT id, first_name, last_name, whatsapp FROM it_staff WHERE id = ?",
    [$staff_id]
);

if (!$staff) {
    die('Staff member not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pin = strtoupper(trim($_POST['pin'] ?? ''));

    // Basic validation: 6 alphanumeric characters
    if (!preg_match('/^[A-Z0-9]{6}$/', $new_pin)) {
        header('Location: reset_staff_pin.php?id=' . $staff_id . '&error=invalid_pin');
        exit;
    }

    $pin_hash = password_hash($new_pin, PASSWORD_DEFAULT);

    // ✅ Update using PDO helper
    db_exec(
        "UPDATE it_staff SET pin_hash = ?, force_password_change = 1 WHERE id = ?",
        [$pin_hash, $staff_id]
    );

    header('Location: it_staff_management.php?success=pin_reset');
    exit;
}

$lang = $lang ?? 'en';
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang === 'en' ? 'Reset PIN' : 'Réinitialiser PIN'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .form-container { max-width: 600px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; }
        .info-box { background: #fee2e2; padding: 1rem; border-radius: 0.5rem; border-left: 4px solid #ef4444; margin-bottom: 1.5rem; }
        .form-field label { display:block; margin-bottom: .5rem; font-weight: 700; color:#374151; }
        .form-field input { width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 1.5rem; text-align: center; letter-spacing: 0.3rem; text-transform: uppercase; font-weight: bold; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-green { background: #10b981; color: white; }
        .btn-purple { background: #8b5cf6; color: white; }
        .btn-gray { background: #6b7280; color: white; }
        .btn-purple, .btn-green, .btn-gray { width:auto; }
        .btn:hover { opacity: .95; }

        .error-box { background:#fff7ed; border-left:4px solid #f59e0b; padding:1rem; border-radius:.5rem; margin-bottom:1.5rem; }
        .error-box p { margin:0; color:#92400e; font-weight:600; }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>

<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">
        <h1 style="color: #7c3aed; margin-bottom: 2rem; text-align: center;">
            🔐 <?php echo $lang === 'en' ? 'Reset Staff PIN' : 'Réinitialiser PIN Personnel'; ?>
        </h1>

        <div class="form-container">
            <?php if (!empty($_GET['error']) && $_GET['error'] === 'invalid_pin'): ?>
                <div class="error-box">
                    <p>⚠️ <?php echo $lang === 'en' ? 'PIN must be exactly 6 letters/numbers.' : 'Le PIN doit avoir exactement 6 lettres/chiffres.'; ?></p>
                </div>
            <?php endif; ?>

            <div class="info-box">
                <p style="color: #991b1b; margin:0;">
                    <strong>⚠️</strong>
                    <?php echo $lang === 'en' ? 'Resetting PIN for' : 'Réinitialiser PIN pour'; ?>
                    <strong><?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?></strong>
                </p>
            </div>

            <form method="POST" autocomplete="off">
                <div class="form-field">
                    <label for="pin"><?php echo $lang === 'en' ? 'New Temporary PIN (6 chars)' : 'Nouveau PIN Temporaire (6 car.)'; ?></label>
                    <input type="text" name="pin" id="pin" maxlength="6" required pattern="[A-Za-z0-9]{6}">
                    <button type="button" class="btn btn-purple" style="width: 100%; margin-top: 0.5rem;" onclick="generatePin()">
                        🎲 <?php echo $lang === 'en' ? 'Generate' : 'Générer'; ?>
                    </button>
                </div>

                <div style="text-align: center; margin-top: 2rem; display:flex; gap: .75rem; justify-content:center; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-green" style="padding: 1rem 2rem;">
                        📤 <?php echo $lang === 'en' ? 'Save PIN' : 'Enregistrer PIN'; ?>
                    </button>
                    <a href="it_staff_management.php" class="btn btn-gray" style="padding: 1rem 2rem;">
                        ❌ <?php echo $lang === 'en' ? 'Cancel' : 'Annuler'; ?>
                    </a>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
function generatePin() {
    const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    const numbers = '0123456789';
    let chars = [];

    // 3 letters + 3 numbers
    for (let i = 0; i < 3; i++) chars.push(letters[Math.floor(Math.random() * letters.length)]);
    for (let i = 0; i < 3; i++) chars.push(numbers[Math.floor(Math.random() * numbers.length)]);

    // shuffle
    for (let i = chars.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [chars[i], chars[j]] = [chars[j], chars[i]];
    }

    document.getElementById('pin').value = chars.join('');
}
</script>
</body>
</html>
