<?php
require_once __DIR__ . '/../db_config.php';      // PDO connection + db helpers
require_once __DIR__ . '/translations.php'; 

// Get schools from database

$schools = [];
$school_types_count = [
    'elementary' => 0,
    'high_school' => 0,
    'university' => 0,
    'technical' => 0,
    'total' => 0,
    'active' => 0,
    'pending' => 0,
    'inactive' => 0
];

// Count by type and status
$query = "SELECT school_type, status, COUNT(*) as count FROM schools GROUP BY school_type, status";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if (isset($school_types_count[$row['school_type']])) {
            $school_types_count[$row['school_type']] += $row['count'];
        }
        $school_types_count[$row['status']] += $row['count'];
        $school_types_count['total'] += $row['count'];
    }
}

// Get all schools for list
$query = "SELECT * FROM schools ORDER BY school_name ASC LIMIT 10";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $schools[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDULION - <?php echo t('manage_schools', $lang); ?></title>
     <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background: #f8fafc;
            padding: 2rem;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        
        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .page-header h1 {
            font-size: 2rem;
            color: #1e40af;
        }
        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-block;
        }
        .btn-blue { background: #2563eb; color: white; }
        .btn-green { background: #10b981; color: white; }
        .lang-toggle {
            background: #1e3a8a;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            border: 2px solid white;
            cursor: pointer;
            font-weight: bold;
        }
        
        /* Category Cards */
        .section {
            margin-bottom: 2rem;
        }
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .category-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            border: 3px solid;
            cursor: pointer;
            text-align: center;
            transition: transform 0.2s;
        }
        .category-card:hover { transform: translateY(-4px); }
        .category-blue { border-color: #2563eb; background: linear-gradient(135deg, #dbeafe, white); }
        .category-pink { border-color: #e55c84; background: linear-gradient(135deg, #fce7f3, white); }
        .category-gold { border-color: #f59e0b; background: linear-gradient(135deg, #fef3c7, white); }
        .category-green { border-color: #10b981; background: linear-gradient(135deg, #d1fae5, white); }
        .category-icon { font-size: 3rem; margin-bottom: 0.5rem; }
        .category-count {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0.5rem 0;
        }
        
        /* Filter Cards */
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            padding: 1.5rem;
            background: white;
            border-radius: 10px;
        }
        .filter-box {
            padding: 1rem;
            background: #f9fafb;
            border-radius: 0.5rem;
        }
        .filter-box h4 {
            margin-bottom: 0.5rem;
            color: #374151;
        }
        .filter-box input, .filter-box select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-top: 0.5rem;
        }
        
        /* School Cards */
        .school-card {
            background: white;
            border: 2px solid #e5e7eb;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1.5rem;
        }
        .school-logo {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
        }
        .school-info {
            flex: 1;
        }
        .school-actions {
            display: flex;
            gap: 0.5rem;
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
        .badge-pink { background: #fce7f3; color: #be185d; }
        .badge-gold { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    
    <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
 <div class="main-container">

    <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>

    <main class="main-content">
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div>
                <h1>🏫 <?php echo t('manage_schools', $lang); ?></h1>
                <p style="color: #6b7280;">Oversee all registered schools</p>
            </div>
            <div class="header-actions">
                <a href="?switch_lang=<?php echo $lang === 'en' ? 'fr' : 'en'; ?>" class="lang-toggle">
                    <?php echo $lang === 'en' ? 'FR' : 'EN'; ?>
                </a>
                <a href="add_school.php" class="btn btn-blue">➕ <?php echo t('add_new_school', $lang); ?></a>
                <a href="send_announcement.php" class="btn btn-green">📢 <?php echo t('send_announcement', $lang); ?></a>
            </div>
        </div>

        <!-- Section 2: School Type Categories -->
        <div class="section">
            <div class="category-grid">
                <div class="category-card category-blue">
                    <div class="category-icon">🏫</div>
                    <h3><?php echo t('elementary', $lang); ?></h3>
                    <div class="category-count"><?php echo $school_types_count['elementary']; ?></div>
                    <p><?php echo t('schools', $lang); ?></p>
                </div>
                
                <div class="category-card category-pink">
                    <div class="category-icon">🎓</div>
                    <h3><?php echo t('high_school', $lang); ?></h3>
                    <div class="category-count"><?php echo $school_types_count['high_school']; ?></div>
                    <p><?php echo t('schools', $lang); ?></p>
                </div>
                
                <div class="category-card category-gold">
                    <div class="category-icon">🏛️</div>
                    <h3><?php echo t('university', $lang); ?></h3>
                    <div class="category-count"><?php echo $school_types_count['university']; ?></div>
                    <p><?php echo t('schools', $lang); ?></p>
                </div>
                
                <div class="category-card category-green">
                    <div class="category-icon">⚙️</div>
                    <h3><?php echo t('technical', $lang); ?></h3>
                    <div class="category-count"><?php echo $school_types_count['technical']; ?></div>
                    <p><?php echo t('schools', $lang); ?></p>
                </div>
            </div>
        </div>

        <!-- Section 3: Search & Filters -->
        <div class="section">
            <div class="filter-grid">
                <div class="filter-box">
                    <h4>🔍 <?php echo t('search_schools', $lang); ?></h4>
                    <input type="text" placeholder="<?php echo t('search', $lang); ?>...">
                </div>
                <div class="filter-box">
                    <h4>📚 <?php echo t('filter_by_type', $lang); ?></h4>
                    <select>
                        <option><?php echo t('all_school_types', $lang); ?></option>
                        <option><?php echo t('elementary', $lang); ?></option>
                        <option><?php echo t('high_school', $lang); ?></option>
                        <option><?php echo t('university', $lang); ?></option>
                        <option><?php echo t('technical', $lang); ?></option>
                    </select>
                </div>
                <div class="filter-box">
                    <h4>👤 <?php echo t('filter_by_admin', $lang); ?></h4>
                    <select>
                        <option><?php echo t('all', $lang); ?></option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 4: Schools List -->
        <div class="section">
            <h2 style="margin-bottom: 1rem;">All <?php echo t('schools', $lang); ?> (<?php echo $school_types_count['total']; ?>)</h2>
            
            <?php foreach ($schools as $school): ?>
            <div class="school-card">
                <div class="school-logo">
                    <?php echo strtoupper(substr($school['school_name'], 0, 3)); ?>
                </div>
                <div class="school-info">
                    <div style="display: flex; justify-content: space-between;">
                        <div>
                            <h3 style="color: #1e40af;"><?php echo htmlspecialchars($school['school_name']); ?></h3>
                            <div style="margin: 0.5rem 0;">
                                <span class="badge badge-pink"><?php echo ucfirst($school['school_type']); ?></span>
                                <span class="badge badge-green"><?php echo ucfirst($school['status']); ?></span>
                            </div>
                        </div>
                        <div class="school-actions">
                            <a href="view_school.php?id=<?php echo $school['id']; ?>" class="btn btn-blue">👁️ <?php echo t('view', $lang); ?></a>
                            <a href="edit_school.php?id=<?php echo $school['id']; ?>" class="btn" style="background: #f59e0b; color: white;">✏️ <?php echo t('edit', $lang); ?></a>
                            <a href="message_school.php?id=<?php echo $school['id']; ?>" class="btn btn-green">💬 <?php echo t('message', $lang); ?></a>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 1rem;">
                        <div>
                            <p style="font-size: 0.875rem; color: #6b7280;">👤 <?php echo t('school_admin', $lang); ?></p>
                            <p style="font-weight: 600;">Admin Name</p>
                        </div>
                        <div>
                            <p style="font-size: 0.875rem; color: #6b7280;">📍 <?php echo t('location', $lang); ?></p>
                            <p style="font-weight: 600;"><?php echo htmlspecialchars($school['city']); ?>, <?php echo htmlspecialchars($school['region']); ?></p>
                        </div>
                        <div>
                            <p style="font-size: 0.875rem; color: #6b7280;">📊 <?php echo t('students', $lang); ?></p>
                            <p style="font-weight: 600;"><?php echo number_format($school['current_enrollment']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
