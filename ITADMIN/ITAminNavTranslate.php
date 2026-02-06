<?php
// ITADMIN/ITAdmin_i18n.php
// Central language + translations for ALL IT Admin pages

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supported = ['en', 'fr'];
$lang = $_SESSION['lang'] ?? 'en';
if (!in_array($lang, $supported, true)) $lang = 'en';

/**
 * If user clicks FR/EN on header, we set session and redirect back
 * to the SAME page (so it works on every page).
 */
if (isset($_GET['switch_lang'])) {
    $newLang = ($_GET['switch_lang'] === 'fr') ? 'fr' : 'en';
    $_SESSION['lang'] = $newLang;

    // Redirect back to same page without switch_lang in URL
    $self = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: {$self}");
    exit;
}

function t(string $key): string {
    global $lang;

    static $translations = [
        'en' => [
            // Header
            'dashboard_title' => 'IT Admin Dashboard',
            'logout' => 'LOGOUT',
            'translate' => 'FR',
            'messages' => 'Messages',

            // Sidebar
            'nav_overview' => 'Overview',
            'nav_system' => 'System Health',
            'nav_schools' => 'Manage Schools',
            'nav_users' => 'User Management',
            'nav_staff' => 'IT Staff',
            'nav_security' => 'Security',
            'nav_payments' => 'Payment Oversight',
            'nav_notifications' => 'Notifications',
            'nav_tickets' => 'Support Tickets',
            'nav_config' => 'Configuration',
            'nav_backups' => 'Backups',
            'nav_logs' => 'Audit Logs',
            'nav_reports' => 'Reports',

            // (Optional: add other shared keys here later)
        ],
        'fr' => [
            // Header
            'dashboard_title' => 'Tableau de Bord Admin IT',
            'logout' => 'DÉCONNEXION',
            'translate' => 'EN',
            'messages' => 'Messages',

            // Sidebar
            'nav_overview' => 'Aperçu',
            'nav_system' => 'Santé Système',
            'nav_schools' => 'Gérer Écoles',
            'nav_users' => 'Gestion Utilisateurs',
            'nav_staff' => 'Personnel IT',
            'nav_security' => 'Sécurité',
            'nav_payments' => 'Supervision Paiements',
            'nav_notifications' => 'Notifications',
            'nav_tickets' => 'Tickets Support',
            'nav_config' => 'Configuration',
            'nav_backups' => 'Sauvegardes',
            'nav_logs' => 'Journaux Audit',
            'nav_reports' => 'Rapports',

            // (Optional: add other shared keys here later)
        ],
    ];

    return $translations[$lang][$key] ?? $key;
}
