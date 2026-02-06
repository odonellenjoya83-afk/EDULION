<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';
$staff_id = $_GET['id'] ?? 0;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE it_staff SET first_name=?, last_name=?, gender=?, phone=?, whatsapp=?, email=?, role=?, access_modules=? WHERE id=?");
    $access = isset($_POST['access_modules']) ? implode(',', $_POST['access_modules']) : '';
    $stmt->bind_param("ssssssssi", $_POST['first_name'], $_POST['last_name'], $_POST['gender'], $_POST['phone'], $_POST['whatsapp'], $_POST['email'], $_POST['role'], $access, $staff_id);
    if ($stmt->execute()) {
        header('Location: it_staff_management.php?success=updated');
        exit;
    }
}

$stmt = $conn->prepare("SELECT * FROM it_staff WHERE id = ?");
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$staff = $stmt->get_result()->fetch_assoc();
$access_array = explode(',', $staff['access_modules']);
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'Edit Staff' : 'Modifier Personnel'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .form-container { max-width: 900px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        .form-field label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        .form-field input, .form-field select { width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-purple { background: #8b5cf6; color: white; } .btn-gray { background: #6b7280; color: white; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
    <div class="main-container">
        <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>
        <main class="main-content">
            <h1 style="color: #7c3aed; margin-bottom: 2rem;">✏️ <?php echo $lang === 'en' ? 'Edit Staff Member' : 'Modifier Personnel'; ?></h1>
            <div class="form-container">
                <form method="POST">
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'First Name' : 'Prénom'; ?></label>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($staff['first_name']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Last Name' : 'Nom'; ?></label>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($staff['last_name']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Gender' : 'Genre'; ?></label>
                            <select name="gender" required>
                                <option value="male" <?php echo $staff['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo $staff['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Phone' : 'Téléphone'; ?></label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($staff['phone']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label>WhatsApp</label>
                            <input type="tel" name="whatsapp" value="<?php echo htmlspecialchars($staff['whatsapp']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($staff['email']); ?>" required>
                        </div>
                        <div class="form-field">
                            <label>Role</label>
                            <input type="text" name="role" value="<?php echo htmlspecialchars($staff['role']); ?>">
                        </div>
                    </div>
                    <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                        <button type="submit" class="btn btn-purple">💾 <?php echo $lang === 'en' ? 'Save Changes' : 'Enregistrer'; ?></button>
                        <a href="it_staff_management.php" class="btn btn-gray">❌ <?php echo $lang === 'en' ? 'Cancel' : 'Annuler'; ?></a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
