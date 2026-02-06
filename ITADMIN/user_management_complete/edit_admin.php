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
    // Update admin
    $stmt = $conn->prepare("UPDATE school_admins SET first_name=?, last_name=?, email=?, phone=?, whatsapp_number=?, position=? WHERE id=?");
    $stmt->bind_param("ssssssi", $_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['phone'], $_POST['whatsapp'], $_POST['position'], $admin_id);
    $stmt->execute();
    header('Location: user_management.php?success=updated');
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'Edit Admin' : 'Modifier Admin'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .form-container { max-width: 900px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        .form-field label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        .form-field input, .form-field select { width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-blue { background: #2563eb; color: white; } .btn-gray { background: #6b7280; color: white; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
    <div class="main-container">
        <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>
        <main class="main-content">
            <h1 style="color: #1e40af; margin-bottom: 2rem;">✏️ <?php echo $lang === 'en' ? 'Edit Administrator' : 'Modifier Administrateur'; ?></h1>
            <div class="form-container">
                <form method="POST">
                    <h3 style="margin-bottom: 1rem;">👤 <?php echo $lang === 'en' ? 'Admin Information' : 'Informations Admin'; ?></h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'First Name' : 'Prénom'; ?> *</label>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($admin['first_name']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Last Name' : 'Nom'; ?> *</label>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($admin['last_name']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Email' : 'Email'; ?></label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>">
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Phone' : 'Téléphone'; ?> *</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($admin['phone']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'WhatsApp' : 'WhatsApp'; ?> *</label>
                            <input type="tel" name="whatsapp" value="<?php echo htmlspecialchars($admin['whatsapp_number']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Position' : 'Poste'; ?></label>
                            <select name="position">
                                <option value="Principal" <?php echo $admin['position'] === 'Principal' ? 'selected' : ''; ?>>Principal</option>
                                <option value="Director" <?php echo $admin['position'] === 'Director' ? 'selected' : ''; ?>>Director</option>
                                <option value="Administrator" <?php echo $admin['position'] === 'Administrator' ? 'selected' : ''; ?>>Administrator</option>
                            </select>
                        </div>
                    </div>
                    <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                        <button type="submit" class="btn btn-blue">💾 <?php echo $lang === 'en' ? 'Save Changes' : 'Enregistrer'; ?></button>
                        <a href="user_management.php" class="btn btn-gray">❌ <?php echo $lang === 'en' ? 'Cancel' : 'Annuler'; ?></a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
