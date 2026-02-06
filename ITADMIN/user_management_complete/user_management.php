<?php

require_once __DIR__ . '/../../db_config.php';
require_once __DIR__ . '/../translations.php';
 

// Handle filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$school_type_filter = isset($_GET['school_type']) ? trim($_GET['school_type']) : '';
$status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';
$school_filter = isset($_GET['school_id']) ? trim($_GET['school_id']) : '';

// Build query (PDO)
$sql = "SELECT sa.*, s.school_name, s.school_code, s.school_type, s.city, s.region
        FROM school_admins sa
        JOIN schools s ON sa.school_id = s.id
        WHERE 1=1";

$params = [];

if ($search !== '') {
    $sql .= " AND (sa.first_name LIKE ? OR sa.last_name LIKE ? OR s.school_name LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($school_type_filter !== '') {
    $sql .= " AND s.school_type = ?";
    $params[] = $school_type_filter;
}

if ($status_filter !== '') {
    // Expecting: active | disabled
    $isActive = ($status_filter === 'active') ? 1 : 0;
    $sql .= " AND sa.is_active = ?";
    $params[] = $isActive;
}

if ($school_filter !== '' && ctype_digit($school_filter)) {
    $sql .= " AND s.id = ?";
    $params[] = (int)$school_filter;
}

$sql .= " ORDER BY sa.first_name ASC LIMIT 100";

// Fetch admins
$admins = db_query($sql, $params);

// Get statistics
$stats = db_query_single("
    SELECT
        COUNT(*) as total,
        SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active,
        SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as disabled
    FROM school_admins
") ?? ['total' => 0, 'active' => 0, 'disabled' => 0];

// Get schools for filter
$schools = db_query("SELECT id, school_name, school_code FROM schools ORDER BY school_name");

// Get PIN resets today
$today = date('Y-m-d');
$pinRow = db_query_single(
    "SELECT COUNT(*) as count FROM pin_reset_history WHERE DATE(sent_at) = ?",
    [$today]
);
$pin_resets_today = (int)($pinRow['count'] ?? 0);

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDULION - <?php echo $lang === 'en' ? 'User Management' : 'Gestion Utilisateurs'; ?></title>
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
        .stat-card.green { border-color: #10b981; background: linear-gradient(135deg, #d1fae5, white); }
        .stat-card.blue { border-color: #2563eb; background: linear-gradient(135deg, #dbeafe, white); }
        .stat-card.red { border-color: #ef4444; background: linear-gradient(135deg, #fee2e2, white); }
        .stat-card.gold { border-color: #f59e0b; background: linear-gradient(135deg, #fef3c7, white); }
        .stat-card h4 { color: #374151; margin-bottom: 0.5rem; font-size: 14px; }
        .stat-card .number { font-size: 2rem; font-weight: bold; margin: 0.5rem 0; }
        .stat-card p { font-size: 13px; color: #6b7280; }
        
        .filters-section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .filter-box input, .filter-box select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 14px;
        }
        
        .admin-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1.5rem;
            align-items: center;
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .admin-card:hover { box-shadow: 0 4px 6px rgba(0,0,0,0.1); transform: translateY(-2px); }
        .admin-card.disabled {
            border-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2, white);
        }
        .admin-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.75rem;
            font-weight: bold;
            flex-shrink: 0;
        }
        .admin-avatar.disabled {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        .admin-info { flex: 1; }
        .admin-info h3 {
            color: #1e40af;
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: bold;
            margin-right: 0.5rem;
        }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }
        .info-item p { margin: 0; }
        .info-item .label {
            font-size: 0.75rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
        }
        .info-item .value {
            font-weight: 600;
            font-size: 0.875rem;
            color: #374151;
        }
        
        .admin-actions {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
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
        .btn-blue { background: #2563eb; color: white; }
        .btn-blue:hover { background: #1e40af; }
        .btn-gold { background: #f59e0b; color: white; }
        .btn-gold:hover { background: #d97706; }
        .btn-green { background: #10b981; color: white; }
        .btn-green:hover { background: #059669; }
        .btn-red { background: #ef4444; color: white; }
        .btn-red:hover { background: #dc2626; }
        .btn-gray { background: #6b7280; color: white; }
        .btn-gray:hover { background: #4b5563; }
        
        .disabled-notice {
            background: #fee2e2;
            padding: 0.75rem;
            border-radius: 0.5rem;
            border-left: 4px solid #ef4444;
            margin-top: 1rem;
        }
        .disabled-notice p {
            color: #991b1b;
            font-size: 0.875rem;
            margin: 0;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        @media (max-width: 1024px) {
            .stats-grid, .filters-grid, .info-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .stats-grid, .filters-grid, .info-grid { grid-template-columns: 1fr; }
            .admin-card { flex-direction: column; text-align: center; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
        }
    </style>
</head>
<body>
   <?php require_once __DIR__ . '/../ITAdmin_header.php'; ?>
 <div class="main-container">

    <?php require_once __DIR__ . '/../ITAdmin_sidebar.php'; ?>
        
        <main class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h1 style="color: #1e40af; font-size: 2rem; margin-bottom: 0.5rem;">
                        👥 <?php echo $lang === 'en' ? 'User Management' : 'Gestion Utilisateurs'; ?>
                    </h1>
                    <p style="color: #6b7280;">
                        <?php echo $lang === 'en' ? 'Manage school administrators and their access' : 'Gérer les administrateurs et leurs accès'; ?>
                    </p>
                </div>
                <a href="add_admin.php" class="btn btn-blue" style="padding: 0.75rem 1.5rem; font-size: 1rem;">
                    ➕ <?php echo $lang === 'en' ? 'Add New Admin' : 'Ajouter Admin'; ?>
                </a>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card green">
                    <h4><?php echo $lang === 'en' ? 'Total Admins' : 'Total Admins'; ?></h4>
                    <div class="number" style="color: #10b981;"><?php echo $stats['total']; ?></div>
                    <p><?php echo $lang === 'en' ? 'All registered admins' : 'Tous les admins'; ?></p>
                </div>
                <div class="stat-card blue">
                    <h4><?php echo $lang === 'en' ? 'Active Admins' : 'Admins Actifs'; ?></h4>
                    <div class="number" style="color: #2563eb;"><?php echo $stats['active']; ?></div>
                    <p>✅ <?php echo $lang === 'en' ? 'Currently active' : 'Actuellement actif'; ?></p>
                </div>
                <div class="stat-card red">
                    <h4><?php echo $lang === 'en' ? 'Disabled Admins' : 'Admins Désactivés'; ?></h4>
                    <div class="number" style="color: #ef4444;"><?php echo $stats['disabled']; ?></div>
                    <p>🚫 <?php echo $lang === 'en' ? 'Inactive accounts' : 'Comptes inactifs'; ?></p>
                </div>
                <div class="stat-card gold">
                    <h4><?php echo $lang === 'en' ? 'PIN Resets Today' : 'Réinit. PIN Aujourd\'hui'; ?></h4>
                    <div class="number" style="color: #f59e0b;"><?php echo $pin_resets_today; ?></div>
                    <p>🔐 <?php echo $lang === 'en' ? 'Temporary PINs sent' : 'PINs temporaires envoyés'; ?></p>
                </div>
            </div>

            <!-- Filters -->
            <div class="filters-section">
                <h3 style="margin-bottom: 1rem; color: #1e40af;">
                    🔍 <?php echo $lang === 'en' ? 'Search & Filters' : 'Recherche & Filtres'; ?>
                </h3>
                <form method="GET" action="">
                    <div class="filters-grid">
                        <div class="filter-box">
                            <input type="text" name="search" placeholder="<?php echo $lang === 'en' ? 'Search by name...' : 'Rechercher par nom...'; ?>" value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="filter-box">
                            <select name="school_type">
                                <option value=""><?php echo $lang === 'en' ? 'All School Types' : 'Tous les Types'; ?></option>
                                <option value="elementary" <?php echo $school_type_filter === 'elementary' ? 'selected' : ''; ?>>
                                    <?php echo $lang === 'en' ? 'Elementary' : 'Primaire'; ?>
                                </option>
                                <option value="high_school" <?php echo $school_type_filter === 'high_school' ? 'selected' : ''; ?>>
                                    <?php echo $lang === 'en' ? 'High School' : 'Lycée'; ?>
                                </option>
                                <option value="university" <?php echo $school_type_filter === 'university' ? 'selected' : ''; ?>>
                                    <?php echo $lang === 'en' ? 'University' : 'Université'; ?>
                                </option>
                            </select>
                        </div>
                        <div class="filter-box">
                            <select name="status">
                                <option value=""><?php echo $lang === 'en' ? 'All Status' : 'Tous Statuts'; ?></option>
                                <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>
                                    ✅ <?php echo $lang === 'en' ? 'Active' : 'Actif'; ?>
                                </option>
                                <option value="disabled" <?php echo $status_filter === 'disabled' ? 'selected' : ''; ?>>
                                    🚫 <?php echo $lang === 'en' ? 'Disabled' : 'Désactivé'; ?>
                                </option>
                            </select>
                        </div>
                        <div class="filter-box">
                            <select name="school_id">
                                <option value=""><?php echo $lang === 'en' ? 'All Schools' : 'Toutes Écoles'; ?></option>
                                <?php foreach ($schools as $school): ?>
                                    <option value="<?php echo $school['id']; ?>" <?php echo $school_filter == $school['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($school['school_name']); ?> (<?php echo $school['school_code']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                        <button type="submit" class="btn btn-blue"><?php echo $lang === 'en' ? 'Apply Filters' : 'Appliquer'; ?></button>
                        <a href="user_management.php" class="btn btn-gray"><?php echo $lang === 'en' ? 'Clear' : 'Effacer'; ?></a>
                    </div>
                </form>
            </div>

            <!-- Admin List -->
            <div>
                <h3 style="margin-bottom: 1rem; color: #1e40af;">
                    <?php echo $lang === 'en' ? 'School Administrators' : 'Administrateurs d\'École'; ?> (<?php echo count($admins); ?>)
                </h3>

                <?php if (empty($admins)): ?>
                    <div style="background: #f9fafb; padding: 2rem; text-align: center; border-radius: 10px;">
                        <p style="color: #6b7280; font-size: 1.125rem;">
                            <?php echo $lang === 'en' ? 'No administrators found' : 'Aucun administrateur trouvé'; ?>
                        </p>
                    </div>
                <?php else: ?>
                    <?php foreach ($admins as $admin): ?>
                        <div class="admin-card <?php echo !$admin['is_active'] ? 'disabled' : ''; ?>">
                            <div class="admin-avatar <?php echo !$admin['is_active'] ? 'disabled' : ''; ?>">
                                <?php echo strtoupper(substr($admin['first_name'], 0, 1) . substr($admin['last_name'], 0, 1)); ?>
                            </div>
                            
                            <div class="admin-info">
                                <div>
                                    <h3><?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?></h3>
                                    <div style="margin-bottom: 0.75rem;">
                                        <span class="badge <?php echo $admin['is_active'] ? 'badge-green' : 'badge-red'; ?>">
                                            <?php echo $admin['is_active'] ? '✅ ' . ($lang === 'en' ? 'Active' : 'Actif') : '🚫 ' . ($lang === 'en' ? 'Disabled' : 'Désactivé'); ?>
                                        </span>
                                        <?php if ($admin['position']): ?>
                                            <span class="badge badge-blue"><?php echo htmlspecialchars($admin['position']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="info-grid">
                                    <div class="info-item">
                                        <p class="label">🏫 <?php echo $lang === 'en' ? 'School' : 'École'; ?></p>
                                        <p class="value"><?php echo htmlspecialchars($admin['school_name']); ?></p>
                                        <p class="label" style="margin-top: 0.25rem;">
                                            <?php echo $lang === 'en' ? 'Code' : 'Code'; ?>: <?php echo $admin['school_code']; ?>
                                        </p>
                                    </div>
                                    <div class="info-item">
                                        <p class="label">📚 <?php echo $lang === 'en' ? 'School Type' : 'Type'; ?></p>
                                        <p class="value"><?php echo ucfirst(str_replace('_', ' ', $admin['school_type'])); ?></p>
                                    </div>
                                    <div class="info-item">
                                        <p class="label">📞 <?php echo $lang === 'en' ? 'Contact' : 'Contact'; ?></p>
                                        <p class="value"><?php echo htmlspecialchars($admin['phone']); ?></p>
                                        <p class="label" style="margin-top: 0.25rem;">💬 WhatsApp</p>
                                    </div>
                                    <div class="info-item">
                                        <p class="label">📧 Email</p>
                                        <p class="value"><?php echo htmlspecialchars($admin['email'] ?: 'N/A'); ?></p>
                                    </div>
                                </div>
                                
                                <?php if (!$admin['is_active']): ?>
                                    <div class="disabled-notice">
                                        <p><strong><?php echo $lang === 'en' ? 'Account Disabled' : 'Compte Désactivé'; ?>:</strong> 
                                        <?php echo $lang === 'en' ? 'This admin account has been disabled' : 'Ce compte a été désactivé'; ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="admin-actions">
                                <a href="view_admin.php?id=<?php echo $admin['id']; ?>" class="btn btn-blue">
                                    👁️ <?php echo $lang === 'en' ? 'View' : 'Voir'; ?>
                                </a>
                                <a href="edit_admin.php?id=<?php echo $admin['id']; ?>" class="btn btn-gold">
                                    ✏️ <?php echo $lang === 'en' ? 'Edit' : 'Modifier'; ?>
                                </a>
                                <a href="reset_pin.php?id=<?php echo $admin['id']; ?>" class="btn btn-green">
                                    🔐 <?php echo $lang === 'en' ? 'Reset PIN' : 'Réinit. PIN'; ?>
                                </a>
                                <?php if ($admin['is_active']): ?>
                                    <a href="disable_admin.php?id=<?php echo $admin['id']; ?>" class="btn btn-red" 
                                       onclick="return confirm('<?php echo $lang === 'en' ? 'Disable this admin?' : 'Désactiver cet admin?'; ?>')">
                                        🚫 <?php echo $lang === 'en' ? 'Disable' : 'Désactiver'; ?>
                                    </a>
                                <?php else: ?>
                                    <a href="enable_admin.php?id=<?php echo $admin['id']; ?>" class="btn btn-green">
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
