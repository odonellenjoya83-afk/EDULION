<?php
require_once 'db_config.php';
require_once 'translations.php';
$conn = getDBConnection();

// Get schools
$schools_query = "SELECT id, school_name, school_code FROM schools ORDER BY school_name";
$schools = $conn->query($schools_query)->fetch_all(MYSQLI_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_id = $_POST['school_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $whatsapp = $_POST['whatsapp'];
    $position = $_POST['position'];
    $username = $_POST['username'] ?: $whatsapp;
    $pin = $_POST['pin'];
    $pin_hash = password_hash($pin, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO school_admins (school_id, first_name, last_name, email, phone, whatsapp_number, position, username, pin_hash, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("issssssss", $school_id, $first_name, $last_name, $email, $phone, $whatsapp, $position, $username, $pin_hash);
    
    if ($stmt->execute()) {
        header('Location: user_management.php?success=added');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'Add Admin' : 'Ajouter Admin'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .form-container { max-width: 900px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        .form-field { margin-bottom: 1rem; }
        .form-field label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: #374151; }
        .form-field input, .form-field select { width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 14px; }
        .info-box { background: #dbeafe; padding: 1rem; border-radius: 0.5rem; border-left: 4px solid #2563eb; margin-bottom: 1.5rem; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; transition: all 0.2s; }
        .btn-blue { background: #2563eb; color: white; } .btn-blue:hover { background: #1e40af; }
        .btn-gray { background: #6b7280; color: white; } .btn-gray:hover { background: #4b5563; }
        .pin-input { font-size: 1.25rem; font-weight: bold; letter-spacing: 0.2rem; text-align: center; text-transform: uppercase; }
        @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
    <div class="main-container">
        <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>
        <main class="main-content">
            <h1 style="color: #1e40af; margin-bottom: 2rem;">➕ <?php echo $lang === 'en' ? 'Add New Administrator' : 'Ajouter Nouvel Administrateur'; ?></h1>

            <div class="form-container">
                <div class="info-box">
                    <h4 style="color: #1e40af; margin-bottom: 0.5rem;">🏫 <?php echo $lang === 'en' ? 'Step 1: Select School' : 'Étape 1: Sélectionner École'; ?></h4>
                </div>

                <form method="POST">
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Select School' : 'Sélectionner École'; ?> *</label>
                        <select name="school_id" required>
                            <option value="">-- <?php echo $lang === 'en' ? 'Select' : 'Sélectionner'; ?> --</option>
                            <?php foreach ($schools as $school): ?>
                                <option value="<?php echo $school['id']; ?>"><?php echo htmlspecialchars($school['school_name']); ?> (<?php echo $school['school_code']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <h3 style="margin: 2rem 0 1rem;">👤 <?php echo $lang === 'en' ? 'Admin Information' : 'Informations Admin'; ?></h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'First Name' : 'Prénom'; ?> *</label>
                            <input type="text" name="first_name" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Last Name' : 'Nom'; ?> *</label>
                            <input type="text" name="last_name" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Email' : 'Email'; ?></label>
                            <input type="email" name="email">
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Phone' : 'Téléphone'; ?> *</label>
                            <input type="tel" name="phone" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'WhatsApp (Login)' : 'WhatsApp (Connexion)'; ?> *</label>
                            <input type="tel" name="whatsapp" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Position' : 'Poste'; ?></label>
                            <select name="position">
                                <option value="Principal"><?php echo $lang === 'en' ? 'Principal' : 'Proviseur'; ?></option>
                                <option value="Director"><?php echo $lang === 'en' ? 'Director' : 'Directeur'; ?></option>
                                <option value="Administrator"><?php echo $lang === 'en' ? 'Administrator' : 'Administrateur'; ?></option>
                            </select>
                        </div>
                    </div>

                    <h3 style="margin: 2rem 0 1rem;">🔐 <?php echo $lang === 'en' ? 'Login Credentials' : 'Identifiants'; ?></h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Username (Optional)' : 'Nom Utilisateur (Optionnel)'; ?></label>
                            <input type="text" name="username">
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Temporary PIN (6 chars)' : 'PIN Temporaire (6 car.)'; ?> *</label>
                            <input type="text" name="pin" class="pin-input" maxlength="6" required id="pin">
                            <button type="button" onclick="generatePin()" class="btn btn-blue" style="width: 100%; margin-top: 0.5rem;">🎲 <?php echo $lang === 'en' ? 'Generate' : 'Générer'; ?></button>
                        </div>
                    </div>

                    <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                        <button type="submit" class="btn btn-blue" style="padding: 1rem 2rem; font-size: 1rem;">💾 <?php echo $lang === 'en' ? 'Add Admin' : 'Ajouter Admin'; ?></button>
                        <a href="user_management.php" class="btn btn-gray" style="padding: 1rem 2rem; font-size: 1rem;">❌ <?php echo $lang === 'en' ? 'Cancel' : 'Annuler'; ?></a>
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
