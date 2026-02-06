<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';
$staff_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM it_staff WHERE id = ?");
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$staff = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'View Staff' : 'Voir Personnel'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .profile-container { max-width: 1000px; margin: 0 auto; }
        .profile-header { display: flex; gap: 1.5rem; padding: 1.5rem; background: linear-gradient(135deg, #ede9fe, white); border-radius: 10px; margin-bottom: 2rem; }
        .avatar { width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #8b5cf6, #7c3aed); display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: bold; }
        .details-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        .detail-box { background: #f9fafb; padding: 1.5rem; border-radius: 10px; }
        .detail-box h4 { color: #374151; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e5e7eb; }
        .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: bold; margin: 0.25rem; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-purple { background: #ede9fe; color: #6b21a8; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: bold; text-decoration: none; display: inline-block; margin: 0.25rem; }
        .btn-gold { background: #f59e0b; color: white; }
        .btn-green { background: #10b981; color: white; }
        .btn-gray { background: #6b7280; color: white; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
    <div class="main-container">
        <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>
        <main class="main-content">
            <h1 style="color: #7c3aed; margin-bottom: 2rem; text-align: center;">👁️ <?php echo $lang === 'en' ? 'Staff Profile' : 'Profil Personnel'; ?></h1>
            <div class="profile-container">
                <div class="profile-header">
                    <div class="avatar"><?php echo strtoupper(substr($staff['first_name'], 0, 1) . substr($staff['last_name'], 0, 1)); ?></div>
                    <div style="flex: 1;">
                        <h2 style="color: #7c3aed; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?></h2>
                        <div>
                            <span class="badge badge-green">✅ <?php echo $staff['is_active'] ? ($lang === 'en' ? 'Active' : 'Actif') : ($lang === 'en' ? 'Disabled' : 'Désactivé'); ?></span>
                            <span class="badge badge-purple"><?php echo htmlspecialchars($staff['role']); ?></span>
                        </div>
                    </div>
                </div>
                <div class="details-grid">
                    <div class="detail-box">
                        <h4>📞 <?php echo $lang === 'en' ? 'Contact' : 'Contact'; ?></h4>
                        <p><strong><?php echo $lang === 'en' ? 'Phone' : 'Tél'; ?>:</strong> <?php echo htmlspecialchars($staff['phone']); ?></p>
                        <p><strong>WhatsApp:</strong> <?php echo htmlspecialchars($staff['whatsapp']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($staff['email']); ?></p>
                    </div>
                    <div class="detail-box">
                        <h4>🆔 <?php echo $lang === 'en' ? 'Personal Info' : 'Info Personnelles'; ?></h4>
                        <p><strong>DOB:</strong> <?php echo date('M d, Y', strtotime($staff['date_of_birth'])); ?></p>
                        <p><strong>Gender:</strong> <?php echo ucfirst($staff['gender']); ?></p>
                        <p><strong>ID:</strong> <?php echo htmlspecialchars($staff['id_credential']); ?></p>
                    </div>
                </div>
                <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                    <a href="edit_staff.php?id=<?php echo $staff_id; ?>" class="btn btn-gold">✏️ <?php echo $lang === 'en' ? 'Edit' : 'Modifier'; ?></a>
                    <a href="reset_staff_pin.php?id=<?php echo $staff_id; ?>" class="btn btn-green">🔐 <?php echo $lang === 'en' ? 'Reset PIN' : 'Réinit. PIN'; ?></a>
                    <a href="it_staff_management.php" class="btn btn-gray">← <?php echo $lang === 'en' ? 'Back' : 'Retour'; ?></a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
