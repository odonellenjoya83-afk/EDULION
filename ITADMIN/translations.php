<?php
// C:\Xampp\htdocs\Edulion\ITADMIN\translations.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['lang'] ?? 'en';

// Switch language (ONE button for all ITADMIN pages)
if (isset($_GET['switch_lang'])) {
    $newLang = ($_GET['switch_lang'] === 'fr') ? 'fr' : 'en';
    $_SESSION['lang'] = $newLang;

    // Redirect back to same page WITHOUT params
    $current = strtok($_SERVER["REQUEST_URI"], '?');
    header("Location: $current");
    exit;
}

/**
 * Translation helper
 * Usage: echo t('nav_overview');
 */
function t($key) {
    $lang = $_SESSION['lang'] ?? 'en';

    $T = [

        // =========================================================
        // IT ADMIN HEADER + SIDEBAR (GLOBAL)
        // =========================================================
        'en' => [
            'dashboard_title' => 'IT Admin Dashboard',
            'logout' => 'LOGOUT',
            'translate' => 'FR',
            'messages' => 'Messages',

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

            'overview_title' => 'Platform Overview',
            'refresh_data' => 'Refresh Data',
            'auto' => 'Auto: 5min',

            'schools' => 'Schools',
            'total_users' => 'Total Users',
            'transactions' => "Today's Transactions",
            'uptime' => 'System Uptime',

            'active' => 'Active',
            'live' => 'Live',
            'today' => 'Today',

            'system_status' => 'System Status',
            'api_server' => 'API Server',
            'database' => 'Database',
            'payment_gateway' => 'Payment Gateway',
            'file_storage' => 'File Storage',
            'whatsapp_sms' => 'WhatsApp/SMS',
            'background_jobs' => 'Background Jobs',

            'operational' => 'Operational',
            'degraded' => 'Degraded',
            'down' => 'Down',

            'load' => 'Load',
            'last' => 'Last',

            'recent_alerts' => 'Recent Alerts',
            'active_users' => 'Active Users',
            'active_24h' => 'Active in last 24 hours',
            'students' => 'Students',
            'teachers' => 'Teachers',
            'parents' => 'Parents',
            'school_admins' => 'School Admins',

            'view_details' => 'View details',

            'critical' => 'Critical',
            'warning' => 'Warning',
            'info' => 'Info',
        ],

        'fr' => [
            'dashboard_title' => 'Tableau de Bord Admin IT',
            'logout' => 'DÉCONNEXION',
            'translate' => 'EN',
            'messages' => 'Messages',

            'nav_overview' => 'Aperçu',
            'nav_system' => 'Santé Système',
            'nav_schools' => 'Gérer les Écoles',
            'nav_users' => 'Gestion Utilisateurs',
            'nav_staff' => 'Personnel IT',
            'nav_security' => 'Sécurité',
            'nav_payments' => 'Supervision Paiements',
            'nav_notifications' => 'Notifications',
            'nav_tickets' => 'Tickets Support',
            'nav_config' => 'Configuration',
            'nav_backups' => 'Sauvegardes',
            'nav_logs' => "Journaux d'Audit",
            'nav_reports' => 'Rapports',
                    //overview//
            'overview_title' => "Vue d'ensemble Plateforme",
            'refresh_data' => 'Actualiser Données',
            'auto' => 'Auto: 5min',

            'schools' => 'Écoles',
            'total_users' => 'Utilisateurs Totaux',
            'transactions' => "Transactions Aujourd'hui",
            'uptime' => 'Disponibilité Système',

            'active' => 'Actif',
            'live' => 'En Direct',
            'today' => "Aujourd'hui",
              //system Heath//
            'system_status' => 'État Système',
            'api_server' => 'Serveur API',
            'database' => 'Base de Données',
            'payment_gateway' => 'Passerelle Paiement',
            'file_storage' => 'Stockage Fichiers',
            'whatsapp_sms' => 'WhatsApp/SMS',
            'background_jobs' => 'Tâches de Fond',

            'operational' => 'Opérationnel',
            'degraded' => 'Dégradé',
            'down' => 'Hors service',

            'load' => 'Charge',
            'last' => 'Dernier',

            'recent_alerts' => 'Alertes Récentes',
            'active_users' => 'Utilisateurs Actifs',
            'active_24h' => 'Actifs dernières 24h',
            'students' => 'Élèves',
            'teachers' => 'Enseignants',
            'parents' => 'Parents',
            'school_admins' => "Admins d'École",

            'view_details' => 'Voir détails',

            'critical' => 'Critique',
            'warning' => 'Avertissement',
            'info' => 'Info',
        ],
    ];

    return $T[$lang][$key] ?? $key;
}
