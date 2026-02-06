<?php
require_once 'db_config.php';
require_once 'translations.php';
$conn = getDBConnection();
$admin_id = $_GET['id'] ?? 0;

// Get admin data
$stmt = $conn->prepare("SELECT sa.*, s.school_name FROM school_admins sa JOIN schools s ON sa.school_id = s.id WHERE sa.id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pin = $_POST['pin'];
    $pin_hash = password_hash($new_pin, PASSWORD_DEFAULT);
    $expires_at = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    // Update PIN
    $stmt = $conn->prepare("UPDATE school_admins SET pin_hash=?, force_password_change=1, pin_reset_count=pin_reset_count+1 WHERE id=?");
    $stmt->bind_param("si", $pin_hash, $admin_id);
    $stmt->execute();
    
    // Log reset
    $stmt = $conn->prepare("INSERT INTO pin_reset_history (admin_id, temporary_pin, sent_via, sent_to, expires_at) VALUES (?, ?, ?, ?, ?)");
    $sent_via = 'whatsapp';
    $stmt->bind_param("issss", $admin_id, $new_pin, $sent_via, $admin['whatsapp_number'], $expires_at);
    $stmt->execute();
    
    header('Location: user_management.php?success=pin_reset');
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'Reset PIN' : 'Réinitialiser PIN'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .form-container { max-width: 700px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; }
        .info-box { background: #fee2e2; padding: 1rem; border-radius: 0.5rem; border-left: 4px solid #ef4444; margin-bottom: 1.5rem; }
        .admin-box { background: #f9fafb; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
        .form-field label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        .form-field input { width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; }
        .pin-input { font-size: 1.5rem; font-weight: bold; letter-spacing: 0.3rem; text-align: center; text-transform: uppercase; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-green { background: #10b981; color: white; } .btn-blue { background: #2563eb; color: white; } .btn-gray { background: #6b7280; color: white; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
    <div class="main-container">
        <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>
        <main class="main-content">
            <h1 style="color: #1e40af; margin-bottom: 2rem; text-align: center;">🔐 <?php echo $lang === 'en' ? 'Reset Admin PIN' : 'Réinitialiser PIN Admin'; ?></h1>
            <div class="form-container">
                <div class="info-box">
                    <h4 style="color: #991b1b; margin-bottom: 0.5rem;">⚠️ <?php echo $lang === 'en' ? 'PIN Reset Request' : 'Demande Réinit. PIN'; ?></h4>
                    <p style="color: #991b1b; font-size: 0.875rem;">
                        <?php echo $lang === 'en' ? 'You are about to send a temporary PIN to' : 'Vous allez envoyer un PIN temporaire à'; ?> 
                        <strong><?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?></strong>
                    </p>
                </div>
                
                <div class="admin-box">
                    <h4 style="margin-bottom: 0.75rem;"><?php echo $lang === 'en' ? 'Administrator Details' : 'Détails Administrateur'; ?>:</h4>
                    <p><strong><?php echo $lang === 'en' ? 'Name' : 'Nom'; ?>:</strong> <?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?></p>
                    <p><strong><?php echo $lang === 'en' ? 'WhatsApp' : 'WhatsApp'; ?>:</strong> <?php echo htmlspecialchars($admin['whatsapp_number']); ?></p>
                    <p><strong><?php echo $lang === 'en' ? 'School' : 'École'; ?>:</strong> <?php echo htmlspecialchars($admin['school_name']); ?></p>
                </div>

                <form method="POST">
                    <h4 style="margin-bottom: 1rem;"><?php echo $lang === 'en' ? 'Generate Temporary PIN' : 'Générer PIN Temporaire'; ?></h4>
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Temporary PIN (6 characters)' : 'PIN Temporaire (6 caractères)'; ?></label>
                        <input type="text" name="pin" class="pin-input" maxlength="6" required id="pin">
                        <button type="button" onclick="generatePin()" class="btn btn-blue" style="width: 100%; margin-top: 0.5rem;">
                            🎲 <?php echo $lang === 'en' ? 'Auto-Generate' : 'Générer Auto'; ?>
                        </button>
                    </div>

                    <div style="background: #fef3c7; padding: 1rem; border-radius: 0.5rem; margin: 1.5rem 0; border-left: 4px solid #f59e0b;">
                        <p style="color: #92400e; font-size: 0.875rem;">
                            <strong>ℹ️ <?php echo $lang === 'en' ? 'Important' : 'Important'; ?>:</strong> 
                            <?php echo $lang === 'en' ? 'Admin must change this PIN immediately. PIN expires in 24 hours.' : 'Admin doit changer ce PIN immédiatement. PIN expire dans 24 heures.'; ?>
                        </p>
                    </div>

                    <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                        <button type="submit" class="btn btn-green" style="padding: 1rem 2rem;">📤 <?php echo $lang === 'en' ? 'Send Temporary PIN' : 'Envoyer PIN Temporaire'; ?></button>
                        <a href="user_management.php" class="btn btn-gray" style="padding: 1rem 2rem;">❌ <?php echo $lang === 'en' ? 'Cancel' : 'Annuler'; ?></a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script>
        function generatePin() {
            const letters = 'abcdefghijklmnopqrstuvwxyz';
            const numbers = '0123456789';
            let chars = [];
            for (let i = 0; i < 3; i++) chars.push(letters[Math.floor(Math.random() * letters.length)]);
            for (let i = 0; i < 3; i++) chars.push(numbers[Math.floor(Math.random() * numbers.length)]);
            for (let i = chars.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [chars[i], chars[j]] = [chars[j], chars[i]];
            }
            const pin = chars.join('');
            const first = pin.substring(0, 3), last = pin.substring(3, 6);
            if ((/^[a-z]{3}$/.test(first) && /^[0-9]{3}$/.test(last)) || (/^[0-9]{3}$/.test(first) && /^[a-z]{3}$/.test(last))) {
                return generatePin();
            }
            document.getElementById('pin').value = pin.toUpperCase();
        }
    </script>
</body>
</html>
