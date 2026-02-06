<?php
require_once 'db_config.php';
require_once 'translations.php';
$conn = getDBConnection();
$admin_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT sa.*, s.* FROM school_admins sa JOIN schools s ON sa.school_id = s.id WHERE sa.id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'View Admin' : 'Voir Admin'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .profile-container { max-width: 1000px; margin: 0 auto; }
        .profile-header { display: flex; gap: 1.5rem; align-items: center; padding: 1.5rem; background: linear-gradient(135deg, #dbeafe, white); border-radius: 10px; margin-bottom: 2rem; }
        .avatar { width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #2563eb, #1e40af); display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: bold; }
        .details-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        .detail-box { background: #f9fafb; padding: 1.5rem; border-radius: 10px; }
        .detail-box h4 { color: #374151; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e5e7eb; }
        .detail-box p { margin-bottom: 0.75rem; }
        .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: bold; margin-right: 0.5rem; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; margin: 0.25rem; }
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
            <h1 style="color: #1e40af; margin-bottom: 2rem; text-align: center;">👁️ <?php echo $lang === 'en' ? 'Administrator Profile' : 'Profil Administrateur'; ?></h1>
            
            <div class="profile-container">
                <div class="profile-header">
                    <div class="avatar"><?php echo strtoupper(substr($admin['first_name'], 0, 1) . substr($admin['last_name'], 0, 1)); ?></div>
                    <div style="flex: 1;">
                        <h2 style="color: #1e40af; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?></h2>
                        <div style="margin: 0.75rem 0;">
                            <span class="badge badge-green">✅ <?php echo $admin['is_active'] ? ($lang === 'en' ? 'Active' : 'Actif') : ($lang === 'en' ? 'Disabled' : 'Désactivé'); ?></span>
                            <span class="badge badge-blue"><?php echo htmlspecialchars($admin['position']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="details-grid">
                    <div class="detail-box">
                        <h4>🏫 <?php echo $lang === 'en' ? 'School Information' : 'Informations École'; ?></h4>
                        <p><strong><?php echo $lang === 'en' ? 'School Name' : 'Nom École'; ?>:</strong> <?php echo htmlspecialchars($admin['school_name']); ?></p>
                        <p><strong><?php echo $lang === 'en' ? 'School Code' : 'Code École'; ?>:</strong> <?php echo $admin['school_code']; ?></p>
                        <p><strong><?php echo $lang === 'en' ? 'School Type' : 'Type École'; ?>:</strong> <?php echo ucfirst(str_replace('_', ' ', $admin['school_type'])); ?></p>
                        <p><strong><?php echo $lang === 'en' ? 'Location' : 'Localisation'; ?>:</strong> <?php echo $admin['city'] . ', ' . $admin['region']; ?></p>
                    </div>

                    <div class="detail-box">
                        <h4>📞 <?php echo $lang === 'en' ? 'Contact Information' : 'Informations Contact'; ?></h4>
                        <p><strong><?php echo $lang === 'en' ? 'Phone' : 'Téléphone'; ?>:</strong> <?php echo htmlspecialchars($admin['phone']); ?></p>
                        <p><strong>WhatsApp:</strong> <?php echo htmlspecialchars($admin['whatsapp_number']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email'] ?: 'N/A'); ?></p>
                    </div>

                    <div class="detail-box">
                        <h4>🔐 <?php echo $lang === 'en' ? 'Login Information' : 'Informations Connexion'; ?></h4>
                        <p><strong><?php echo $lang === 'en' ? 'Username' : 'Nom Utilisateur'; ?>:</strong> <?php echo htmlspecialchars($admin['username']); ?></p>
                        <p><strong><?php echo $lang === 'en' ? 'Login Method' : 'Méthode Connexion'; ?>:</strong> WhatsApp Number</p>
                        <p><strong><?php echo $lang === 'en' ? 'PIN Resets' : 'Réinit. PIN'; ?>:</strong> <?php echo $admin['pin_reset_count']; ?> times</p>
                    </div>

                    <div class="detail-box">
                        <h4>📊 <?php echo $lang === 'en' ? 'Activity Summary' : 'Résumé Activité'; ?></h4>
                        <p><strong><?php echo $lang === 'en' ? 'Last Login' : 'Dernière Connexion'; ?>:</strong> <?php echo $admin['last_login'] ?: 'Never'; ?></p>
                        <p><strong><?php echo $lang === 'en' ? 'Account Created' : 'Compte Créé'; ?>:</strong> <?php echo date('M d, Y', strtotime($admin['created_at'])); ?></p>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                    <a href="edit_admin.php?id=<?php echo $admin_id; ?>" class="btn btn-gold">✏️ <?php echo $lang === 'en' ? 'Edit Admin' : 'Modifier Admin'; ?></a>
                    <a href="reset_pin.php?id=<?php echo $admin_id; ?>" class="btn btn-green">🔐 <?php echo $lang === 'en' ? 'Reset PIN' : 'Réinit. PIN'; ?></a>
                    <a href="user_management.php" class="btn btn-gray">← <?php echo $lang === 'en' ? 'Back to List' : 'Retour Liste'; ?></a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
