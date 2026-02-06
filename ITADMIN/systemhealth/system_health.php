<?php
session_start();

// Database configuration (adjust these to match your db_config.php)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'edulion');

require_once __DIR__ . '/../translations.php';



// Get current language (default English)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';

// Handle language switch
if (isset($_GET['switch_lang'])) {
    $_SESSION['lang'] = $_GET['switch_lang'];
    $lang = $_GET['switch_lang'];
    header('Location: system_health.php');
    exit;
}




// ====================================
// SYSTEM METRICS FUNCTIONS
// ====================================

function getCPUUsage() {
    // Simulated for localhost - replace with real function in production
    return rand(35, 75);
}

function getMemoryUsage() {
    $mem = [];
    if (function_exists('memory_get_usage')) {
        $mem['used_mb'] = round(memory_get_usage(true) / 1024 / 1024, 2);
        $mem['total_mb'] = 16384; // Simulated 16GB
        $mem['percent'] = round(($mem['used_mb'] / $mem['total_mb']) * 100, 1);
    } else {
        $mem = ['used_mb' => 12400, 'total_mb' => 16384, 'percent' => 75.7];
    }
    return $mem;
}

function getDiskSpace() {
    $disk = [];
    if (function_exists('disk_free_space') && function_exists('disk_total_space')) {
        $total = disk_total_space("/");
        $free = disk_free_space("/");
        $used = $total - $free;
        
        $disk['used_gb'] = round($used / 1024 / 1024 / 1024, 2);
        $disk['total_gb'] = round($total / 1024 / 1024 / 1024, 2);
        $disk['free_gb'] = round($free / 1024 / 1024 / 1024, 2);
        $disk['percent'] = round(($used / $total) * 100, 1);
    } else {
        $disk = ['used_gb' => 245, 'total_gb' => 500, 'free_gb' => 255, 'percent' => 49];
    }
    return $disk;
}

function getNetworkIO() {
    // Simulated - real implementation would read from /proc/net/dev
    return [
        'upload_mbps' => rand(5, 20) . '.' . rand(0, 9),
        'download_mbps' => rand(20, 60) . '.' . rand(0, 9)
    ];
}

function getDatabaseStats() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            return [
                'connected' => false,
                'connections' => 0,
                'max_connections' => 100,
                'slow_queries' => 0,
                'queries_per_sec' => 0,
                'avg_query_time' => '0ms',
                'database_size_mb' => 0,
                'total_tables' => 0
            ];
        }
        
        // Get connection count
        $result = $conn->query("SHOW STATUS LIKE 'Threads_connected'");
        $row = $result->fetch_assoc();
        $connections = $row['Value'] ?? 1;
        
        // Get max connections
        $result = $conn->query("SHOW VARIABLES LIKE 'max_connections'");
        $row = $result->fetch_assoc();
        $max_connections = $row['Value'] ?? 151;
        
        // Get slow queries
        $result = $conn->query("SHOW STATUS LIKE 'Slow_queries'");
        $row = $result->fetch_assoc();
        $slow_queries = $row['Value'] ?? 0;
        
        // Get database size
        $result = $conn->query("
            SELECT SUM(data_length + index_length) / 1024 / 1024 AS size_mb
            FROM information_schema.tables
            WHERE table_schema = '" . DB_NAME . "'
        ");
        $row = $result->fetch_assoc();
        $db_size = round($row['size_mb'] ?? 0, 2);
        
        // Get table count
        $result = $conn->query("
            SELECT COUNT(*) as table_count
            FROM information_schema.tables
            WHERE table_schema = '" . DB_NAME . "'
        ");
        $row = $result->fetch_assoc();
        $table_count = $row['table_count'] ?? 0;
        
        $conn->close();
        
        return [
            'connected' => true,
            'connections' => $connections,
            'max_connections' => $max_connections,
            'slow_queries' => $slow_queries,
            'queries_per_sec' => rand(100, 200),
            'avg_query_time' => rand(8, 25) . 'ms',
            'database_size_mb' => $db_size,
            'total_tables' => $table_count
        ];
    } catch (Exception $e) {
        return [
            'connected' => false,
            'connections' => 0,
            'max_connections' => 100,
            'slow_queries' => 0,
            'queries_per_sec' => 0,
            'avg_query_time' => '0ms',
            'database_size_mb' => 0,
            'total_tables' => 0
        ];
    }
}

function getSystemInfo() {
    return [
        'os' => PHP_OS,
        'php_version' => phpversion(),
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'uptime' => '45 days, 12:34:56', // Simulated
        'last_reboot' => 'Jan 15, 2025' // Simulated
    ];
}

// Get all metrics
$cpu = getCPUUsage();
$memory = getMemoryUsage();
$disk = getDiskSpace();
$network = getNetworkIO();
$db_stats = getDatabaseStats();
$sys_info = getSystemInfo();

// Internal Services Status
$internal_services = [
    ['name' => t('web_server'), 'status' => 'operational', 'uptime' => '99.9%', 'response' => '45ms'],
    ['name' => t('database'), 'status' => $db_stats['connected'] ? 'operational' : 'down', 'uptime' => '99.8%', 'response' => '12ms'],
    ['name' => t('redis_cache'), 'status' => 'degraded', 'uptime' => '98.2%', 'response' => '8ms'],
    ['name' => t('php_fpm'), 'status' => 'operational', 'uptime' => '99.9%', 'response' => '15ms'],
    ['name' => t('mail_server'), 'status' => 'operational', 'uptime' => '97.5%', 'response' => '120ms'],
    ['name' => t('backup_service'), 'status' => 'down', 'uptime' => '95.1%', 'response' => 'N/A'],
];

// External Services Status
$external_services = [
    ['name' => t('payment_gateway'), 'status' => 'operational', 'uptime' => '99.5%', 'response' => '234ms'],
    ['name' => t('sms_provider'), 'status' => 'operational', 'uptime' => '98.9%', 'response' => '450ms'],
    ['name' => t('whatsapp_api'), 'status' => 'operational', 'uptime' => '99.2%', 'response' => '310ms'],
    ['name' => t('cloud_storage'), 'status' => 'operational', 'uptime' => '99.9%', 'response' => '89ms'],
    ['name' => t('cdn_service'), 'status' => 'operational', 'uptime' => '99.8%', 'response' => '45ms'],
    ['name' => t('email_service'), 'status' => 'degraded', 'uptime' => '97.8%', 'response' => '890ms'],
];

// Sample system logs
$system_logs = [
    ['severity' => 'critical', 'message' => 'Database connection pool exhausted', 'time' => '2 min ago'],
    ['severity' => 'warning', 'message' => 'High memory usage detected (85%)', 'time' => '15 min ago'],
    ['severity' => 'info', 'message' => 'Backup completed successfully', 'time' => '1 hour ago'],
    ['severity' => 'warning', 'message' => 'Slow query detected: SELECT * FROM users', 'time' => '2 hours ago'],
    ['severity' => 'info', 'message' => 'Cache cleared by admin user', 'time' => '3 hours ago'],
];

// Active alerts
$active_alerts = [
    ['severity' => 'critical', 'message' => 'Backup service is down', 'count' => 1],
    ['severity' => 'warning', 'message' => 'Redis cache performance degraded', 'count' => 1],
    ['severity' => 'warning', 'message' => 'Email service slow response time', 'count' => 1],
];

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDULION - <?php echo t('page_title'); ?></title>
     <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        /* ============================================
           SYSTEM HEALTH PAGE CSS
           Based on EDULION IT Admin Design System
           ============================================ */
        :root {
            --blue: #2563eb;
            --blue-dark: #1e40af;
            --blue-light: #dbeafe;
            --pink: #e55c84;
            --pink-light: #fce7f3;
            --gold: #f59e0b;
            --gold-light: #fef3c7;
            --green: #10b981;
            --green-light: #d1fae5;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-600: #4b5563;
            --gray-800: #1f2937;
            --red: #ef4444;
            --red-light: #fee2e2;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            font-size: 2rem;
            background: #f8fafc;
            color: #1f2937;
            padding: 2rem;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .page-title-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, #1e3a8a, #e55c84);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .lang-toggle {
            background: #1e3a8a;
            border: 2px solid white;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            font-size: 1rem;
            min-width: 3rem;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        
        .lang-toggle:hover {
            background: #e55c84;
            transform: translateY(-2px);
        }
        
        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn-refresh {
            background: #2563eb;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: bold;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-refresh:hover {
            background: #1e40af;
            transform: translateY(-2px);
        }
        
        .last-updated {
            color: #6b7280;
            font-size: 1.5rem;
        }
        
        /* KPI Metrics Grid */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .kpi-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            border: 2px solid;
        }
        
        .kpi-card:hover {
            transform: translateY(-4px);
        }
        
        .kpi-blue {
            border-color: var(--blue);
            background: linear-gradient(135deg, #dbeafe 0%, #ffffff 100%);
        }
        
        .kpi-pink {
            border-color: var(--pink);
            background: linear-gradient(135deg, #fce7f3 0%, #ffffff 100%);
        }
        
        .kpi-gold {
            border-color: var(--gold);
            background: linear-gradient(135deg, #fef3c7 0%, #ffffff 100%);
        }
        
        .kpi-green {
            border-color: var(--green);
            background: linear-gradient(135deg, #d1fae5 0%, #ffffff 100%);
        }
        
        .kpi-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .kpi-icon {
            font-size: 2.5rem;
        }
        
        .kpi-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .kpi-value {
            font-size: 2.5rem;
            font-weight: 900;
            margin: 0.5rem 0;
        }
        
        .kpi-blue .kpi-value { color: var(--blue-dark); }
        .kpi-pink .kpi-value { color: var(--pink); }
        .kpi-gold .kpi-value { color: var(--gold); }
        .kpi-green .kpi-value { color: var(--green); }
        
        .kpi-subtitle {
            font-size: 1.875rem;
            color: #6b7280;
        }
        
        .kpi-progress {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 0.5rem;
        }
        
        .kpi-progress-bar {
            height: 100%;
            transition: width 0.3s ease;
        }
        
        .kpi-blue .kpi-progress-bar { background: var(--blue); }
        .kpi-pink .kpi-progress-bar { background: var(--pink); }
        .kpi-gold .kpi-progress-bar { background: var(--gold); }
        .kpi-green .kpi-progress-bar { background: var(--green); }
        
        /* Card */
        .card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border: 2px solid #e5e7eb;
        }
        
        .card-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #1f2937;
        }
        
        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .service-list {
            display: grid;
            gap: 0.75rem;
        }
        
        .service-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 0.5rem;
            border-left: 4px solid;
        }
        
        .service-item.operational {
            border-left-color: var(--green);
        }
        
        .service-item.degraded {
            border-left-color: var(--gold);
        }
        
        .service-item.down {
            border-left-color: var(--red);
        }
        
        .service-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .status-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        .status-dot.green { background: var(--green); }
        .status-dot.yellow { background: var(--gold); }
        .status-dot.red { background: var(--red); }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .service-name {
            font-weight: 600;
        }
        
        .service-right {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .service-meta {
            font-size: 1.5rem;
            color: #6b7280;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .status-badge.operational {
            background: var(--green-light);
            color: #065f46;
        }
        
        .status-badge.degraded {
            background: var(--gold-light);
            color: #92400e;
        }
        
        .status-badge.down {
            background: var(--red-light);
            color: #991b1b;
        }
        
        /* Database Stats */
        .db-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .stat-box {
            background: #f9fafb;
            padding: 1.5rem;
            border-radius: 0.5rem;
            border-left: 4px solid var(--blue);
        }
        
        .stat-label {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }
        
        .stat-value {
            font-size: 1.75rem;
            font-weight: bold;
            color: #1f2937;
        }
        
        .stat-subtitle {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }
        
        /* Logs & Alerts */
        .two-col-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
        }
        
        .log-item {
            padding: 1rem;
            border-radius: 0.5rem;
            border-left: 4px solid;
            margin-bottom: 0.75rem;
        }
        
        .log-item.critical {
            background: var(--red-light);
            border-left-color: var(--red);
        }
        
        .log-item.warning {
            background: var(--gold-light);
            border-left-color: var(--gold);
        }
        
        .log-item.info {
            background: var(--blue-light);
            border-left-color: var(--blue);
        }
        
        .log-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .log-severity {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 1rem;
        }
        
        .log-time {
            font-size: 1rem;
            color: #6b7280;
        }
        
        .log-message {
            font-size: 1rem;
        }
        
        .alert-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 0.5rem;
            margin-bottom: 0.75rem;
        }
        
        .alert-count {
            font-size: 1.5rem;
            font-weight: bold;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }
        
        .alert-count.critical {
            background: var(--red-light);
            color: #991b1b;
        }
        
        .alert-count.warning {
            background: var(--gold-light);
            color: #92400e;
        }
        
        /* Quick Actions */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .action-btn {
            padding: 1.5rem;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 600;
            font-size: 1.5rem;
        }
        
        .action-btn:hover {
            border-color: var(--blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .action-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        /* System Info */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .info-box {
            background: #f9fafb;
            padding: 1.5rem;
            border-radius: 0.5rem;
        }
        
        .info-title {
            font-weight: bold;
            margin-bottom: 1rem;
            color: var(--blue-dark);
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #6b7280;
            font-size: 1.5rem;
        }
        
        .info-value {
            font-weight: 600;
            font-size: 1rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .page-header h1 {
                font-size: 1.75rem;
            }
            
            .kpi-grid {
                grid-template-columns: 1fr;
            }
            
            .services-grid,
            .two-col-grid,
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
        
        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <?php require_once __DIR__ . '/../ITAdmin_header.php'; ?>
 <div class="main-container">

    <?php require_once __DIR__ . '/../ITAdmin_sidebar.php'; ?>

    <main class="main-content">

        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-title-section">
                    <h1>🖥️ <?php echo t('page_title'); ?></h1>

                    <a href="?switch_lang=<?php echo $lang === 'en' ? 'fr' : 'en'; ?>" class="lang-toggle">
                        <?php echo $lang === 'en' ? 'FR' : 'EN'; ?>
                    </a>
                </div>

                <div class="header-actions">
                    <span class="last-updated">
                        <?php echo t('last_updated'); ?>:
                        <strong id="lastUpdate"><?php echo date('H:i:s'); ?></strong>
                    </span>

                    <button class="btn-refresh" onclick="refreshData()">
                        🔄 <?php echo t('refresh'); ?> (<?php echo t('auto'); ?>)
                    </button>
                </div>
            </div>

        <!-- Real-Time Metrics -->
        <div class="kpi-grid">
            <!-- CPU Usage -->
            <div class="kpi-card kpi-blue">
                <div class="kpi-header">
                    <span class="kpi-icon">💻</span>
                    <span class="kpi-label"><?php echo t('cpu_usage'); ?></span>
                </div>
                <div class="kpi-value" id="cpuValue"><?php echo $cpu; ?>%</div>
                <div class="kpi-progress">
                    <div class="kpi-progress-bar" style="width: <?php echo $cpu; ?>%"></div>
                </div>
            </div>

            <!-- Memory Usage -->
            <div class="kpi-card kpi-pink">
                <div class="kpi-header">
                    <span class="kpi-icon">🧠</span>
                    <span class="kpi-label"><?php echo t('memory_usage'); ?></span>
                </div>
                <div class="kpi-value" id="memValue"><?php echo $memory['percent']; ?>%</div>
                <div class="kpi-subtitle">
                    <?php echo $memory['used_mb']; ?> MB / <?php echo $memory['total_mb']; ?> MB
                </div>
                <div class="kpi-progress">
                    <div class="kpi-progress-bar" style="width: <?php echo $memory['percent']; ?>%"></div>
                </div>
            </div>

            <!-- Disk Space -->
            <div class="kpi-card kpi-gold">
                <div class="kpi-header">
                    <span class="kpi-icon">💾</span>
                    <span class="kpi-label"><?php echo t('disk_space'); ?></span>
                </div>
                <div class="kpi-value" id="diskValue"><?php echo $disk['percent']; ?>%</div>
                <div class="kpi-subtitle">
                    <?php echo $disk['used_gb']; ?> GB / <?php echo $disk['total_gb']; ?> GB
                </div>
                <div class="kpi-progress">
                    <div class="kpi-progress-bar" style="width: <?php echo $disk['percent']; ?>%"></div>
                </div>
            </div>

            <!-- Network I/O -->
            <div class="kpi-card kpi-green">
                <div class="kpi-header">
                    <span class="kpi-icon">🌐</span>
                    <span class="kpi-label"><?php echo t('network_io'); ?></span>
                </div>
                <div class="kpi-subtitle">
                    ⬆️ <?php echo t('upload'); ?>: <strong id="uploadValue"><?php echo $network['upload_mbps']; ?> MB/s</strong>
                </div>
                <div class="kpi-subtitle">
                    ⬇️ <?php echo t('download'); ?>: <strong id="downloadValue"><?php echo $network['download_mbps']; ?> MB/s</strong>
                </div>
            </div>
        </div>

        <!-- Services Status -->
        <div class="card">
            <h3 class="card-title">🔧 <?php echo t('services_status'); ?></h3>
            <div class="services-grid">
                <!-- Internal Services -->
                <div>
                    <h4 style="margin-bottom: 1rem; color: #6b7280;"><?php echo t('internal_services'); ?></h4>
                    <div class="service-list">
                        <?php foreach ($internal_services as $service): ?>
                            <div class="service-item <?php echo $service['status']; ?>">
                                <div class="service-left">
                                    <div class="status-dot <?php 
                                        echo $service['status'] === 'operational' ? 'green' : 
                                            ($service['status'] === 'degraded' ? 'yellow' : 'red'); 
                                    ?>"></div>
                                    <span class="service-name"><?php echo $service['name']; ?></span>
                                </div>
                                <div class="service-right">
                                    <span class="service-meta"><?php echo t('uptime'); ?>: <?php echo $service['uptime']; ?></span>
                                    <span class="service-meta"><?php echo $service['response']; ?></span>
                                    <span class="status-badge <?php echo $service['status']; ?>">
                                        <?php echo t($service['status']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- External Services -->
                <div>
                    <h4 style="margin-bottom: 1rem; color: #6b7280;"><?php echo t('external_services'); ?></h4>
                    <div class="service-list">
                        <?php foreach ($external_services as $service): ?>
                            <div class="service-item <?php echo $service['status']; ?>">
                                <div class="service-left">
                                    <div class="status-dot <?php 
                                        echo $service['status'] === 'operational' ? 'green' : 
                                            ($service['status'] === 'degraded' ? 'yellow' : 'red'); 
                                    ?>"></div>
                                    <span class="service-name"><?php echo $service['name']; ?></span>
                                </div>
                                <div class="service-right">
                                    <span class="service-meta"><?php echo t('uptime'); ?>: <?php echo $service['uptime']; ?></span>
                                    <span class="service-meta"><?php echo $service['response']; ?></span>
                                    <span class="status-badge <?php echo $service['status']; ?>">
                                        <?php echo t($service['status']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Database Performance -->
        <div class="card">
            <h3 class="card-title">🗄️ <?php echo t('database_performance'); ?></h3>
            <div class="db-stats-grid">
                <div class="stat-box">
                    <div class="stat-label"><?php echo t('active_connections'); ?></div>
                    <div class="stat-value"><?php echo $db_stats['connections']; ?>/<?php echo $db_stats['max_connections']; ?></div>
                    <div class="stat-subtitle"><?php echo t('connection_pool'); ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label"><?php echo t('queries_per_sec'); ?></div>
                    <div class="stat-value"><?php echo $db_stats['queries_per_sec']; ?></div>
                    <div class="stat-subtitle"><?php echo t('avg_query_time'); ?>: <?php echo $db_stats['avg_query_time']; ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label"><?php echo t('slow_queries'); ?></div>
                    <div class="stat-value"><?php echo $db_stats['slow_queries']; ?></div>
                    <div class="stat-subtitle"><?php echo t('last_check'); ?>: <?php echo t('last'); ?> 1 min</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label"><?php echo t('database_size'); ?></div>
                    <div class="stat-value"><?php echo $db_stats['database_size_mb']; ?> MB</div>
                    <div class="stat-subtitle"><?php echo t('total_tables'); ?>: <?php echo $db_stats['total_tables']; ?></div>
                </div>
            </div>
        </div>

        <!-- Logs & Alerts -->
        <div class="two-col-grid">
            <!-- System Logs -->
            <div class="card">
                <h3 class="card-title">📝 <?php echo t('system_logs'); ?></h3>
                <?php if (empty($system_logs)): ?>
                    <p style="color: #6b7280;"><?php echo t('no_logs'); ?></p>
                <?php else: ?>
                    <?php foreach ($system_logs as $log): ?>
                        <div class="log-item <?php echo $log['severity']; ?>">
                            <div class="log-header">
                                <span class="log-severity"><?php echo t($log['severity']); ?></span>
                                <span class="log-time"><?php echo $log['time']; ?></span>
                            </div>
                            <div class="log-message"><?php echo $log['message']; ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Active Alerts -->
            <div class="card">
                <h3 class="card-title">🔔 <?php echo t('active_alerts'); ?></h3>
                <?php if (empty($active_alerts)): ?>
                    <p style="color: #6b7280;"><?php echo t('no_alerts'); ?></p>
                <?php else: ?>
                    <?php foreach ($active_alerts as $alert): ?>
                        <div class="alert-summary">
                            <div>
                                <div style="font-weight: 600; margin-bottom: 0.25rem;">
                                    <?php echo $alert['message']; ?>
                                </div>
                                <div style="font-size: 0.75rem; color: #6b7280;">
                                    <?php echo t($alert['severity']); ?>
                                </div>
                            </div>
                            <div class="alert-count <?php echo $alert['severity']; ?>">
                                <?php echo $alert['count']; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <h3 class="card-title">⚡ <?php echo t('quick_actions'); ?></h3>
            <div class="actions-grid">
                <button class="action-btn" onclick="alert('Restart Services - Coming soon!')">
                    <div class="action-icon">🔄</div>
                    <?php echo t('restart_services'); ?>
                </button>
                <button class="action-btn" onclick="alert('Clear Cache - Coming soon!')">
                    <div class="action-icon">🧹</div>
                    <?php echo t('clear_cache'); ?>
                </button>
                <button class="action-btn" onclick="alert('Generate Report - Coming soon!')">
                    <div class="action-icon">📊</div>
                    <?php echo t('generate_report'); ?>
                </button>
                <button class="action-btn" onclick="alert('Configure Alerts - Coming soon!')">
                    <div class="action-icon">🔔</div>
                    <?php echo t('configure_alerts'); ?>
                </button>
            </div>
        </div>

        <!-- System Information -->
        <div class="card">
            <h3 class="card-title">ℹ️ <?php echo t('system_information'); ?></h3>
            <div class="info-grid">
                <!-- Server Details -->
                <div class="info-box">
                    <div class="info-title"><?php echo t('server_details'); ?></div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('operating_system'); ?></span>
                        <span class="info-value"><?php echo $sys_info['os']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('server_uptime'); ?></span>
                        <span class="info-value"><?php echo $sys_info['uptime']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('last_reboot'); ?></span>
                        <span class="info-value"><?php echo $sys_info['last_reboot']; ?></span>
                    </div>
                </div>

                <!-- Software Versions -->
                <div class="info-box">
                    <div class="info-title"><?php echo t('software_versions'); ?></div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('php_version'); ?></span>
                        <span class="info-value"><?php echo $sys_info['php_version']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('mysql_version'); ?></span>
                        <span class="info-value">8.0.35</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('web_server_version'); ?></span>
                        <span class="info-value"><?php echo $sys_info['server_software']; ?></span>
                    </div>
                </div>

                <!-- Security Status -->
                <div class="info-box">
                    <div class="info-title"><?php echo t('security_status'); ?></div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('ssl_certificate'); ?></span>
                        <span class="info-value" style="color: var(--green);">
                            ✅ <?php echo t('valid'); ?> (89 <?php echo t('days_left'); ?>)
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('firewall_status'); ?></span>
                        <span class="info-value" style="color: var(--green);">
                            ✅ <?php echo t('active'); ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"><?php echo t('failed_logins'); ?></span>
                        <span class="info-value">12</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-refresh every 30 seconds
        let autoRefreshInterval;

        function startAutoRefresh() {
            autoRefreshInterval = setInterval(() => {
                refreshData();
            }, 30000); // 30 seconds
        }

        function refreshData() {
            // Update timestamp
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { hour12: false });
            document.getElementById('lastUpdate').textContent = timeString;

            // Simulate data updates (in production, this would be an AJAX call)
            updateMetrics();
        }

        function updateMetrics() {
            // Simulate CPU update
            const newCpu = Math.floor(Math.random() * (75 - 35 + 1)) + 35;
            const cpuElement = document.getElementById('cpuValue');
            if (cpuElement) {
                cpuElement.textContent = newCpu + '%';
                const progressBar = cpuElement.parentElement.querySelector('.kpi-progress-bar');
                if (progressBar) {
                    progressBar.style.width = newCpu + '%';
                }
            }

            // Simulate Network I/O update
            const newUpload = (Math.random() * (20 - 5) + 5).toFixed(1);
            const newDownload = (Math.random() * (60 - 20) + 20).toFixed(1);
            
            const uploadElement = document.getElementById('uploadValue');
            if (uploadElement) {
                uploadElement.textContent = newUpload + ' MB/s';
            }
            
            const downloadElement = document.getElementById('downloadValue');
            if (downloadElement) {
                downloadElement.textContent = newDownload + ' MB/s';
            }

            console.log('Metrics updated at ' + new Date().toLocaleTimeString());
        }

        // Start auto-refresh on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('System Health page loaded');
            startAutoRefresh();
        });

        // Clean up interval on page unload
        window.addEventListener('beforeunload', function() {
            if (autoRefreshInterval) {
                clearInterval(autoRefreshInterval);
            }
        });
    </script>
</body>
</html>