<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

// ✅ PDO helpers from db_config.php (NO $conn / mysqli)
$staff_members = db_query("SELECT * FROM it_staff ORDER BY first_name ASC");

$stats = db_query_single("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active,
        SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as disabled,
        SUM(CASE WHEN role LIKE '%admin%' OR role LIKE '%manager%' THEN 1 ELSE 0 END) as admins
    FROM it_staff
");

// Safety fallbacks
$lang = $lang ?? 'en';
$stats = $stats ?: ['total'=>0,'active'=>0,'disabled'=>0,'admins'=>0];
$staff_members = $staff_members ?: [];
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDULION - <?php echo $lang === 'en' ? 'IT Staff Management' : 'Gestion Personnel IT'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-card.purple { border-color: #8b5cf6; background: linear-gradient(135deg, #ede9fe, white); }
        .stat-card.green { border-color: #10b981; background: linear-gradient(135deg, #d1fae5, white); }
        .stat-card.red { border-color: #ef4444; background: linear-gradient(135deg, #fee2e2, white); }
        .stat-card.blue { border-color: #2563eb; background: linear-gradient(135deg, #dbeafe, white); }
        .stat-card h4 { color: #374151; margin-bottom: 0.5rem; font-size: 14px; }
        .stat-card .number { font-size: 2rem; font-weight: bold; margin: 0.5rem 0; }

        .staff-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1.5rem;
            align-items: center;
            transition: all 0.2s;
        }
        .staff-card:hover { box-shadow: 0 4px 6px rgba(0,0,0,0.1); transform: translateY(-2px); }
        .staff-card.disabled { border-color: #ef4444; background: linear-gradient(135deg, #fef2f2, white); }

        .staff-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.75rem;
            font-weight: bold;
            flex-shrink: 0;
        }
        .staff-avatar.disabled { background: linear-gradient(135deg, #ef4444, #dc2626); }

        .staff-info { flex: 1; }
        .staff-info h3 { color: #7c3aed; font-size: 1.25rem; margin-bottom: 0.5rem; }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: bold;
            margin-right: 0.5rem;
        }
        .badge-purple { background: #ede9fe; color: #6b21a8; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }
        .info-item .label { font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; }
        .info-item .value { font-weight: 600; font-size: 0.875rem; color: #374151; }

        .staff-actions { display: flex; flex-direction: column; gap: 0.5rem; }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.2s;
            font-size: 0.875rem;
        }
        .btn-purple { background: #8b5cf6; color: white; }
        .btn-purple:hover { background: #7c3aed; }
        .btn-blue { background: #2563eb; color: white; }
        .btn-blue:hover { background: #1e40af; }
        .btn-gold { background: #f59e0b; color: white; }
        .btn-gold:hover { background: #d97706; }
        .btn-green { background: #10b981; color: white; }
        .btn-green:hover { background: #059669; }
        .btn-red { background: #ef4444; color: white; }
        .btn-red:hover { background: #dc2626; }

        @media (max-width: 1024px) {
            .stats-grid, .info-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .stats-grid, .info-grid { grid-template-columns: 1fr; }
            .staff-card { flex-direction: column; }
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>

<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

    <main class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="color: #7c3aed; font-size: 2rem; margin-bottom: 0.5rem;">
                    👔 <?php echo $lang === 'en' ? 'IT Staff Management' : 'Gestion Personnel IT'; ?>
                </h1>
                <p style="color: #6b7280;">
                    <?php echo $lang === 'en'
                        ? 'Manage your internal IT team and access permissions'
                        : 'Gérer votre équipe IT et permissions'; ?>
                </p>
            </div>
            <a href="add_staff.php" class="btn btn-purple" style="padding: 0.75rem 1.5rem; font-size: 1rem;">
                ➕ <?php echo $lang === 'en' ? 'Add New Staff' : 'Ajouter Personnel'; ?>
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card purple">
                <h4><?php echo $lang === 'en' ? 'Total Staff' : 'Total Personnel'; ?></h4>
                <div class="number" style="color: #8b5cf6;"><?php echo (int)$stats['total']; ?></div>
                <p style="font-size: 13px; color: #6b7280;"><?php echo $lang === 'en' ? 'All IT team' : 'Toute l\'équipe'; ?></p>
            </div>
            <div class="stat-card green">
                <h4><?php echo $lang === 'en' ? 'Active' : 'Actif'; ?></h4>
                <div class="number" style="color: #10b981;"><?php echo (int)$stats['active']; ?></div>
                <p style="font-size: 13px; color: #6b7280;">✅ <?php echo $lang === 'en' ? 'Active' : 'Actif'; ?></p>
            </div>
            <div class="stat-card red">
                <h4><?php echo $lang === 'en' ? 'Disabled' : 'Désactivé'; ?></h4>
                <div class="number" style="color: #ef4444;"><?php echo (int)$stats['disabled']; ?></div>
                <p style="font-size: 13px; color: #6b7280;">🚫 <?php echo $lang === 'en' ? 'Inactive' : 'Inactif'; ?></p>
            </div>
            <div class="stat-card blue">
                <h4><?php echo $lang === 'en' ? 'Admins' : 'Admins'; ?></h4>
                <div class="number" style="color: #2563eb;"><?php echo (int)$stats['admins']; ?></div>
                <p style="font-size: 13px; color: #6b7280;">👑 <?php echo $lang === 'en' ? 'Admin roles' : 'Rôles admin'; ?></p>
            </div>
        </div>

        <div>
            <h3 style="margin-bottom: 1rem; color: #7c3aed;">
                <?php echo $lang === 'en' ? 'IT Team Members' : 'Membres Équipe IT'; ?> (<?php echo count($staff_members); ?>)
            </h3>

            <?php if (empty($staff_members)): ?>
                <div style="background: #f9fafb; padding: 2rem; text-align: center; border-radius: 10px;">
                    <p style="color: #6b7280;"><?php echo $lang === 'en' ? 'No staff found' : 'Aucun personnel trouvé'; ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($staff_members as $staff): ?>
                    <?php
                        $isActive = !empty($staff['is_active']);
                        $first = (string)($staff['first_name'] ?? '');
                        $last  = (string)($staff['last_name'] ?? '');
                        $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
                    ?>
                    <div class="staff-card <?php echo $isActive ? '' : 'disabled'; ?>">
                        <div class="staff-avatar <?php echo $isActive ? '' : 'disabled'; ?>">
                            <?php echo htmlspecialchars($initials); ?>
                        </div>

                        <div class="staff-info">
                            <h3><?php echo htmlspecialchars(trim($first . ' ' . $last)); ?></h3>
                            <div style="margin-bottom: 0.75rem;">
                                <span class="badge <?php echo $isActive ? 'badge-green' : 'badge-red'; ?>">
                                    <?php echo $isActive
                                        ? '✅ ' . ($lang === 'en' ? 'Active' : 'Actif')
                                        : '🚫 ' . ($lang === 'en' ? 'Disabled' : 'Désactivé'); ?>
                                </span>
                                <span class="badge badge-purple"><?php echo htmlspecialchars($staff['role'] ?? 'Staff'); ?></span>
                                <span class="badge badge-blue"><?php echo htmlspecialchars(ucfirst((string)($staff['gender'] ?? ''))); ?></span>
                            </div>

                            <div class="info-grid">
                                <div class="info-item">
                                    <p class="label">📞 <?php echo $lang === 'en' ? 'Phone' : 'Tél'; ?></p>
                                    <p class="value"><?php echo htmlspecialchars($staff['phone'] ?? ''); ?></p>
                                </div>
                                <div class="info-item">
                                    <p class="label">💬 WhatsApp</p>
                                    <p class="value"><?php echo htmlspecialchars($staff['whatsapp'] ?? ''); ?></p>
                                </div>
                                <div class="info-item">
                                    <p class="label">📧 Email</p>
                                    <p class="value"><?php echo htmlspecialchars($staff['email'] ?? ''); ?></p>
                                </div>
                                <div class="info-item">
                                    <p class="label">🔐 Username</p>
                                    <p class="value"><?php echo htmlspecialchars($staff['username'] ?? ''); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="staff-actions">
                            <a href="view_staff.php?id=<?php echo (int)$staff['id']; ?>" class="btn btn-blue">👁️ <?php echo $lang === 'en' ? 'View' : 'Voir'; ?></a>
                            <a href="edit_staff.php?id=<?php echo (int)$staff['id']; ?>" class="btn btn-gold">✏️ <?php echo $lang === 'en' ? 'Edit' : 'Modifier'; ?></a>
                            <a href="reset_staff_pin.php?id=<?php echo (int)$staff['id']; ?>" class="btn btn-green">🔐 PIN</a>

                            <?php if ($isActive): ?>
                                <a href="disable_staff.php?id=<?php echo (int)$staff['id']; ?>" class="btn btn-red"
                                   onclick="return confirm('<?php echo $lang === 'en' ? 'Disable?' : 'Désactiver?'; ?>')">
                                    🚫 <?php echo $lang === 'en' ? 'Disable' : 'Désactiver'; ?>
                                </a>
                            <?php else: ?>
                                <a href="enable_staff.php?id=<?php echo (int)$staff['id']; ?>" class="btn btn-green">
                                    ✅ <?php echo $lang === 'en' ? 'Enable' : 'Activer'; ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
