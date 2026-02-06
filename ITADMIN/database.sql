-- ========================================
-- EDULION Complete Database Schema (IT Admin)
-- Single-file combined database.sql
-- Includes: Schools, User Mgmt, Backups, Audit Logs, Config, IT Staff,
-- Notifications, Payment Oversight, Security
-- ========================================

CREATE DATABASE IF NOT EXISTS edulion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE edulion;

-- ========================================
-- SECTION 1: SCHOOLS TABLE
-- ========================================

CREATE TABLE IF NOT EXISTS schools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_code VARCHAR(10) UNIQUE NOT NULL,
    school_name VARCHAR(255) NOT NULL,
    school_type ENUM('elementary', 'college', 'high_school', 'technical', 'university', 'formation', 'maternelle') NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL,
    region VARCHAR(100) NOT NULL,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
    current_enrollment INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO schools (id, school_code, school_name, school_type, email, phone, city, region, status, current_enrollment) VALUES
(1, '1001', 'Lycée Bilingue de Yaoundé', 'high_school', 'lycee@yaounde.cm', '+237677123456', 'Yaoundé', 'Centre', 'active', 1245),
(2, '1002', 'École Primaire Bastos', 'elementary', 'ecole@bastos.cm', '+237699876543', 'Yaoundé', 'Centre', 'active', 387),
(3, '1003', 'Université de Douala', 'university', 'contact@univ-dla.cm', '+237699555777', 'Douala', 'Littoral', 'pending', 8921)
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 2: USER MANAGEMENT TABLES
-- ========================================

CREATE TABLE IF NOT EXISTS school_admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,

    -- Personal Information
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20) NOT NULL,
    whatsapp_number VARCHAR(20) NOT NULL,
    national_id VARCHAR(50),
    position VARCHAR(100),

    -- Login Credentials
    username VARCHAR(100),
    password_hash VARCHAR(255),
    pin_hash VARCHAR(255) NOT NULL,
    force_password_change BOOLEAN DEFAULT TRUE,
    two_factor_enabled BOOLEAN DEFAULT FALSE,

    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    pin_reset_count INT DEFAULT 0,
    last_pin_reset TIMESTAMP NULL,

    -- Notes
    admin_notes TEXT,

    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,

    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    INDEX idx_school_id (school_id),
    INDEX idx_whatsapp (whatsapp_number),
    INDEX idx_active (is_active),
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pin_reset_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    temporary_pin VARCHAR(10) NOT NULL,
    sent_via ENUM('whatsapp', 'sms', 'email') NOT NULL,
    sent_to VARCHAR(255) NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    used_at TIMESTAMP NULL,
    reset_by INT,

    FOREIGN KEY (admin_id) REFERENCES school_admins(id) ON DELETE CASCADE,
    INDEX idx_admin_id (admin_id),
    INDEX idx_expires (expires_at),
    INDEX idx_used (used)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    performed_by INT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (admin_id) REFERENCES school_admins(id) ON DELETE CASCADE,
    INDEX idx_admin_id (admin_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO school_admins (school_id, first_name, last_name, email, phone, whatsapp_number, position, username, pin_hash, is_active) VALUES
(1, 'Jean', 'Mbarga', 'jean.mbarga@edu.cm', '+237677123456', '+237677123456', 'Principal', 'jmbarga', '$2y$10$abcdefghijklmnopqrstuvwxyz12345678901234567890123456', 1),
(2, 'Marie', 'Nguema', 'marie.nguema@edu.cm', '+237699876543', '+237699876543', 'Director', 'mnguema', '$2y$10$abcdefghijklmnopqrstuvwxyz12345678901234567890123456', 0),
(3, 'Paul', 'Ekindi', 'paul.ekindi@univ-dla.cm', '+237699555777', '+237699555777', 'Dean', 'pekindi', '$2y$10$abcdefghijklmnopqrstuvwxyz12345678901234567890123456', 1)
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO pin_reset_history (admin_id, temporary_pin, sent_via, sent_to, expires_at) VALUES
(1, 'a3b9c2', 'whatsapp', '+237677123456', DATE_ADD(NOW(), INTERVAL 24 HOUR)),
(2, 'm4n7b3', 'whatsapp', '+237699876543', DATE_ADD(NOW(), INTERVAL 24 HOUR))
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO admin_activity_log (admin_id, action, description, ip_address) VALUES
(1, 'login', 'Admin logged in successfully', '192.168.1.1'),
(2, 'disabled', 'Admin account disabled by IT Admin', '192.168.1.1'),
(3, 'pin_reset', 'PIN reset requested by IT Admin', '192.168.1.1')
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 3: BACKUP HISTORY
-- ========================================

CREATE TABLE IF NOT EXISTS backup_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    backup_type ENUM('full', 'database', 'files', 'receipts') NOT NULL,
    backup_size BIGINT,
    backup_location VARCHAR(255),
    status ENUM('success', 'failed', 'in_progress') DEFAULT 'in_progress',
    error_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO backup_history (backup_type, backup_size, backup_location, status) VALUES
('full', 41258291200, '/backups/edulion-full-2026-02-05.tar.gz', 'success'),
('database', 38200000000, '/backups/edulion-db-2026-02-05.sql.gz', 'success'),
('files', 3058291200, '/backups/edulion-files-2026-02-05.tar.gz', 'success')
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 4: AUDIT LOGS
-- ========================================

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT,
    description TEXT NOT NULL,
    ip_address VARCHAR(45),
    device_info VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin (admin_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO audit_logs (admin_id, action, entity_type, entity_id, description, ip_address, device_info) VALUES
(1, 'admin_login', 'admin', 1, 'IT Admin logged in successfully', '192.168.1.100', 'Chrome on Windows'),
(1, 'school_approval', 'school', 45, 'Approved school registration for École Secondaire de Bamenda', '192.168.1.100', 'Chrome on Windows'),
(1, 'config_update', 'config', NULL, 'Updated platform configuration: enable_orange_money changed from 0 to 1', '192.168.1.100', 'Chrome on Windows'),
(1, 'payment_status_change', 'payment', 892, 'Changed payment PAY-2025-0892 status from pending to verified', '192.168.1.100', 'Chrome on Windows')
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 5: PLATFORM CONFIGURATION
-- ========================================

CREATE TABLE IF NOT EXISTS platform_config (
    id INT AUTO_INCREMENT PRIMARY KEY,
    config_key VARCHAR(100) UNIQUE NOT NULL,
    config_value TEXT,
    category VARCHAR(50) NOT NULL,
    data_type ENUM('boolean', 'string', 'integer', 'json') DEFAULT 'string',
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS config_audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    config_key VARCHAR(100) NOT NULL,
    old_value TEXT,
    new_value TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin (admin_id),
    INDEX idx_key (config_key),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO platform_config (config_key, config_value, category, data_type, display_order) VALUES
('enable_orange_money', '1', 'payment_gateways', 'boolean', 1),
('enable_mtn_momo', '1', 'payment_gateways', 'boolean', 2),
('orange_money_api_key', '', 'payment_gateways', 'string', 3),
('mtn_momo_api_key', '', 'payment_gateways', 'string', 4),
('whatsapp_api_key', '', 'communication', 'string', 1),
('sms_api_key', '', 'communication', 'string', 2),
('default_language', 'en', 'localization', 'string', 1),
('session_timeout', '30', 'security', 'integer', 1),
('min_pin_length', '6', 'security', 'integer', 2),
('require_mixed_pin', '1', 'security', 'boolean', 3),
('maintenance_mode', '0', 'features', 'boolean', 1),
('enable_school_self_registration', '1', 'features', 'boolean', 2),
('enable_payment_notifications', '1', 'features', 'boolean', 3)
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 6: IT STAFF MANAGEMENT
-- ========================================

CREATE TABLE IF NOT EXISTS it_staff (
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Personal Information
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    date_of_birth DATE NOT NULL,
    id_credential VARCHAR(50) NOT NULL,
    id_type ENUM('national_id', 'passport', 'driver_license') DEFAULT 'national_id',

    -- Contact Information
    phone VARCHAR(20) NOT NULL,
    whatsapp VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    alt_phone VARCHAR(20),
    address TEXT,

    -- Mobile Money (for salary payment)
    mobile_money_provider VARCHAR(50),
    mobile_money_number VARCHAR(20),

    -- Login Credentials
    username VARCHAR(100) NOT NULL UNIQUE,
    pin_hash VARCHAR(255) NOT NULL,
    force_password_change BOOLEAN DEFAULT TRUE,

    -- Role & Access
    role VARCHAR(100),
    access_modules TEXT,

    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,

    -- Notes
    notes TEXT,

    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_username (username),
    INDEX idx_active (is_active),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS it_staff_activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (staff_id) REFERENCES it_staff(id) ON DELETE CASCADE,
    INDEX idx_staff_id (staff_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO it_staff (first_name, last_name, gender, date_of_birth, id_credential, id_type, phone, whatsapp, email, username, pin_hash, role, access_modules, mobile_money_provider, mobile_money_number, is_active) VALUES
('John', 'Doe', 'male', '1990-01-15', 'CM123456789', 'national_id', '+237677999888', '+237677999888', 'john.doe@edulion.cm', 'jdoe', '$2y$10$example', 'Super Admin', 'dashboard,schools,users,staff,payments,reports,settings,logs,support,billing', 'Orange Money', '+237677999888', 1),
('Sarah', 'Martin', 'female', '1992-03-22', 'CM987654321', 'national_id', '+237699888777', '+237699888777', 'sarah.m@edulion.cm', 'smartin', '$2y$10$example', 'IT Manager', 'dashboard,schools,users,payments,reports,support,logs', 'MTN MoMo', '+237699888777', 1),
('Peter', 'Kamga', 'male', '1988-07-10', 'CM555666777', 'national_id', '+237655444333', '+237655444333', 'peter.k@edulion.cm', 'pkamga', '$2y$10$example', 'Technical Support', 'dashboard,schools,users,reports,support', 'Orange Money', '+237655444333', 0)
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 7: NOTIFICATIONS
-- ========================================

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,

    notification_type ENUM('school_registration', 'failed_login', 'storage_warning', 'backup_status', 'policy_change', 'payment_issue', 'system_update', 'user_management') NOT NULL,
    severity ENUM('critical', 'warning', 'info', 'success') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,

    related_entity_type VARCHAR(50),
    related_entity_id INT,

    action_link VARCHAR(255),
    action_label VARCHAR(100),

    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_type (notification_type),
    INDEX idx_severity (severity),
    INDEX idx_read (is_read),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO notifications (notification_type, severity, title, description, action_link, action_label, is_read) VALUES
('school_registration', 'critical', 'New School Registration Pending Approval', 'École Secondaire de Bamenda has submitted a registration application and is awaiting IT Admin approval.', 'view_school_application.php?id=45', 'View Application', 0),
('failed_login', 'critical', 'Multiple Failed Login Attempts Detected', 'School Admin account (admin@lycee-yaoundé.cm) has 12 failed login attempts in the last 30 minutes. Account has been auto-locked.', 'security_control.php?view=login_attempts', 'View Security Log', 0),
('failed_login', 'critical', 'Account Locked Due to Failed Attempts', 'Parent account (+237 677 999 888) has been locked after 15 consecutive failed login attempts. Possible brute force attack.', 'security_control.php?user=parent_12345', 'View User Security', 0),

('storage_warning', 'warning', 'Low Storage Warning - Database Server', 'Database storage is at 85% capacity (42.5 GB of 50 GB used). Consider archiving old data or upgrading storage.', 'system_settings.php?tab=storage', 'View Storage', 0),
('payment_issue', 'warning', 'Payment Confirmation Synced Late', 'Payment PAY-2025-0892 from Orange Money was synced 48 hours late. Possible API delay or network issue.', 'payment_oversight.php?id=PAY-2025-0892', 'View Payment', 0),
('storage_warning', 'warning', 'Backup Storage Running Low', 'Backup directory is at 78% capacity. Consider moving older backups to archive storage.', 'system_settings.php?tab=backups', 'Manage Backups', 0),
('payment_issue', 'warning', 'Duplicate Transaction Reference Detected', 'Transaction reference OM-2025-XYZ789 has been used in two different payments. Investigate immediately.', 'payment_oversight.php?alert=duplicate', 'Investigate', 0),
('failed_login', 'warning', 'Unusual Login Location Detected', 'IT Admin account logged in from Nigeria (usual location: Cameroon). 2FA verification required.', 'security_control.php?tab=activity_log', 'View Activity', 0),

('policy_change', 'info', 'Security Policy Changes Applied', 'PIN minimum length updated from 4 to 6 characters. Auto-logout timeout changed from 30 to 15 minutes. Changes affect all users platform-wide.', 'security_settings.php', 'View Settings', 0),
('system_update', 'info', 'System Update Available - EduLion v2.3.1', 'A new system update is available with bug fixes and security improvements. Update can be scheduled during maintenance window.', 'system_updates.php', 'View Details', 0),
('user_management', 'info', 'New School Admin Account Created', 'School Admin Marie Nguema has been added to École Primaire Bastos. Login credentials sent via WhatsApp to +237 699 876 543.', 'user_management.php?user=admin_892', 'View User', 0),
('policy_change', 'info', 'Payment Verification Policy Updated', 'All payments above 500,000 XAF now require IT Admin verification in addition to School Admin approval.', 'payment_oversight.php?tab=settings', 'View Policy', 0),
('system_update', 'info', 'Scheduled Maintenance Window', 'System maintenance scheduled for February 10, 2026 from 02:00-04:00 AM. Platform will be unavailable during this time.', 'system_settings.php?tab=maintenance', 'View Schedule', 0),

('backup_status', 'success', 'Daily Backup Completed Successfully', 'Automated daily backup completed. Database size: 38.2 GB. Backup location: /backups/edulion-2026-02-05.sql.gz', 'system_settings.php?tab=backups', 'View Backups', 0),
('school_registration', 'success', 'School Successfully Activated', 'Lycée Moderne de Douala has been activated and can now access the platform. Welcome email sent to admin.', 'manage_schools.php?school=school_78', 'View School', 1),
('payment_issue', 'success', 'Bulk Payment Verification Completed', '45 pending payments have been verified and approved. Total amount: 6,750,000 XAF.', 'payment_oversight.php?tab=verified', 'View Payments', 1),
('backup_status', 'success', 'Weekly Full Backup Completed', 'Weekly full system backup completed successfully. Size: 45.8 GB. All data verified and encrypted.', 'system_settings.php?tab=backups', 'View Backup', 1),
('system_update', 'success', 'System Update Installed Successfully', 'EduLion v2.2.9 has been installed successfully. All systems operating normally. No errors detected.', 'system_updates.php?version=2.2.9', 'View Update Log', 1),
('user_management', 'success', 'Bulk User Import Completed', '150 parent accounts have been imported successfully from Excel file. Welcome messages sent via WhatsApp.', 'user_management.php?tab=imports', 'View Import Log', 1),
('payment_issue', 'success', 'Payment Reconciliation Complete', 'Monthly payment reconciliation completed. All transactions verified. Total: 48.5M XAF across 2,134 payments.', 'payment_oversight.php?tab=reconciliation', 'View Report', 1),

('backup_status', 'info', 'Monthly Report Generated', 'December 2025 financial report has been generated and is ready for download. Report includes all schools and payment data.', 'reports.php?report=monthly_dec_2025', 'Download Report', 1)
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 8: PAYMENT OVERSIGHT
-- ========================================

CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_id VARCHAR(20) UNIQUE NOT NULL,

    school_id INT NOT NULL,
    student_id INT NOT NULL,
    student_name VARCHAR(255) NOT NULL,
    parent_id INT NOT NULL,
    parent_name VARCHAR(255) NOT NULL,
    parent_whatsapp VARCHAR(20) NOT NULL,

    amount_expected DECIMAL(15, 2) NOT NULL,
    amount_paid DECIMAL(15, 2) NOT NULL,
    amount_difference DECIMAL(15, 2) AS (amount_expected - amount_paid) STORED,
    payment_method ENUM('orange_money', 'mtn_momo', 'bank_transfer', 'cash') NOT NULL,
    transaction_reference VARCHAR(100) NOT NULL,

    proof_screenshot VARCHAR(255),
    proof_uploaded_at TIMESTAMP NULL,

    status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    verified_by_school_admin INT,
    verified_by_it_admin INT,
    verification_date TIMESTAMP NULL,
    rejection_reason TEXT,

    school_admin_notes TEXT,
    it_admin_notes TEXT,

    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_school (school_id),
    INDEX idx_student (student_id),
    INDEX idx_parent (parent_id),
    INDEX idx_status (status),
    INDEX idx_payment_method (payment_method),
    INDEX idx_payment_date (payment_date),
    INDEX idx_transaction_ref (transaction_reference)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alert_type ENUM('duplicate_reference', 'amount_mismatch', 'pending_too_long', 'missing_proof', 'suspicious_pattern') NOT NULL,
    severity ENUM('info', 'warning', 'critical') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,

    payment_id INT,
    related_payment_ids JSON,

    detected_pattern JSON,
    affected_user VARCHAR(255),

    status ENUM('pending', 'investigating', 'resolved', 'dismissed') DEFAULT 'pending',
    resolved_by INT,
    resolved_at TIMESTAMP NULL,
    resolution_notes TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_alert_type (alert_type),
    INDEX idx_severity (severity),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_verification_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_id INT NOT NULL,

    previous_status ENUM('pending', 'verified', 'rejected'),
    new_status ENUM('pending', 'verified', 'rejected') NOT NULL,

    verified_by INT NOT NULL,
    verifier_type ENUM('school_admin', 'it_admin') NOT NULL,
    verification_notes TEXT,

    verified_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE,
    INDEX idx_payment (payment_id),
    INDEX idx_verifier (verified_by),
    INDEX idx_verified_at (verified_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS school_payment_summary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL UNIQUE,

    total_payments INT DEFAULT 0,
    pending_payments INT DEFAULT 0,
    verified_payments INT DEFAULT 0,
    rejected_payments INT DEFAULT 0,

    total_collected DECIMAL(15, 2) DEFAULT 0,
    pending_amount DECIMAL(15, 2) DEFAULT 0,

    last_payment_date TIMESTAMP NULL,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    INDEX idx_school (school_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO payments (payment_id, school_id, student_id, student_name, parent_id, parent_name, parent_whatsapp, amount_expected, amount_paid, payment_method, transaction_reference, status) VALUES
('PAY-2025-0347', 1, 1001, 'Jean Dupont', 2001, 'Marie Dupont', '+237677999888', 150000, 150000, 'orange_money', 'OM-2025-ABC123', 'pending'),
('PAY-2025-0346', 2, 1002, 'Alice Kamga', 2002, 'Paul Kamga', '+237699777666', 75000, 75000, 'mtn_momo', 'MTN-2025-XYZ789', 'verified'),
('PAY-2025-0345', 3, 1003, 'Marc Essono', 2003, 'Julie Essono', '+237655444333', 120000, 120000, 'orange_money', 'OM-2025-DEF456', 'rejected')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO payment_alerts (alert_type, severity, title, description, payment_id, status) VALUES
('duplicate_reference', 'critical', 'Duplicate Transaction Reference', 'Transaction reference OM-2025-ABC999 used in 2 different payments', 1, 'pending'),
('amount_mismatch', 'warning', 'Amount Mismatch', 'Payment amount (80,000 XAF) does not match expected tuition (100,000 XAF)', 2, 'pending'),
('pending_too_long', 'warning', 'Payment Pending Too Long', 'Payment has been pending for 72+ hours without verification', 3, 'pending')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO school_payment_summary (school_id, total_payments, pending_payments, verified_payments, total_collected, last_payment_date) VALUES
(1, 78, 5, 73, 3250000, NOW()),
(2, 52, 12, 40, 1875000, NOW()),
(3, 61, 3, 58, 2100000, NOW())
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 9: SECURITY MANAGEMENT
-- ========================================

CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    user_type ENUM('it_staff', 'school_admin', 'parent', 'student') NOT NULL,
    status ENUM('success', 'failed', 'blocked') NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    device_type VARCHAR(50),
    browser VARCHAR(50),
    os VARCHAR(50),
    location_country VARCHAR(100),
    location_city VARCHAR(100),
    location_lat DECIMAL(10, 8),
    location_lng DECIMAL(11, 8),
    failure_reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_username (username),
    INDEX idx_status (status),
    INDEX idx_ip (ip_address),
    INDEX idx_created (created_at),
    INDEX idx_user_type (user_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS active_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_type ENUM('it_staff', 'school_admin', 'parent', 'student') NOT NULL,
    session_id VARCHAR(255) NOT NULL UNIQUE,
    ip_address VARCHAR(45) NOT NULL,
    device_type VARCHAR(50),
    browser VARCHAR(50),
    os VARCHAR(50),
    location_country VARCHAR(100),
    location_city VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    login_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    logout_at TIMESTAMP NULL,

    INDEX idx_user_id (user_id),
    INDEX idx_session (session_id),
    INDEX idx_active (is_active),
    INDEX idx_user_type (user_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS security_alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alert_type ENUM('failed_login', 'unusual_location', 'new_device', 'account_locked', 'suspicious_activity', 'system_change') NOT NULL,
    severity ENUM('info', 'warning', 'danger') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_id INT,
    user_type VARCHAR(50),
    status ENUM('pending', 'reviewed', 'dismissed') DEFAULT 'pending',
    reviewed_by INT,
    reviewed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_alert_type (alert_type),
    INDEX idx_severity (severity),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_type VARCHAR(50) NOT NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT,
    description TEXT,
    old_value TEXT,
    new_value TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_entity (entity_type, entity_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS security_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type VARCHAR(50),
    description TEXT,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ip_access_control (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    ip_range VARCHAR(50),
    access_type ENUM('whitelist', 'blacklist') NOT NULL,
    reason TEXT,
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,

    INDEX idx_ip (ip_address),
    INDEX idx_type (access_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS locked_accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_type VARCHAR(50) NOT NULL,
    username VARCHAR(100),
    lock_reason ENUM('failed_attempts', 'suspicious_activity', 'manual') NOT NULL,
    failed_attempts INT DEFAULT 0,
    locked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    locked_by INT,
    unlock_at TIMESTAMP NULL,
    unlocked_by INT,
    is_locked BOOLEAN DEFAULT TRUE,

    INDEX idx_user (user_id, user_type),
    INDEX idx_locked (is_locked)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO security_settings (setting_key, setting_value, setting_type, description) VALUES
('pin_min_length', '6', 'integer', 'Minimum PIN length'),
('pin_require_mixed', '1', 'boolean', 'Require mixed letters and numbers'),
('max_failed_attempts', '5', 'integer', 'Max failed login attempts before lockout'),
('lockout_duration', '30', 'integer', 'Account lockout duration in minutes'),
('session_timeout', '30', 'integer', 'Auto-logout after inactivity in minutes'),
('enable_2fa', '0', 'boolean', 'Enable 2FA system-wide'),
('enable_2fa_staff', '1', 'boolean', 'Require 2FA for IT staff'),
('alert_failed_logins', '1', 'boolean', 'Alert on multiple failed logins'),
('alert_unusual_location', '1', 'boolean', 'Alert on unusual location login'),
('alert_email', 'security@edulion.cm', 'string', 'Security alert email')
ON DUPLICATE KEY UPDATE setting_key=setting_key;

INSERT INTO login_attempts (username, user_type, status, ip_address, device_type, browser, os, location_country, location_city) VALUES
('jdoe', 'it_staff', 'success', '197.234.123.45', 'Mobile', 'Safari', 'iOS', 'Cameroon', 'Douala'),
('unknown', 'school_admin', 'failed', '192.168.1.100', 'Desktop', 'Chrome', 'Windows', 'Cameroon', 'Yaoundé'),
('parent@gmail.com', 'parent', 'blocked', '105.66.137.22', 'Mobile', 'Chrome', 'Android', 'Cameroon', 'Bamenda')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO security_alerts (alert_type, severity, title, description, ip_address, status) VALUES
('failed_login', 'danger', 'Multiple Failed Login Attempts', '15 failed login attempts from IP 192.168.1.100 in 5 minutes', '192.168.1.100', 'pending'),
('unusual_location', 'warning', 'Unusual Location Login', 'Admin "jdoe" logged in from Lagos, Nigeria (New Location)', '155.212.89.14', 'pending')
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 10: REPORTS (Generated Reports)
-- ========================================

CREATE TABLE IF NOT EXISTS generated_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_type VARCHAR(100) NOT NULL,
    report_title VARCHAR(255) NOT NULL,
    file_path VARCHAR(255),
    file_size BIGINT,
    generated_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type (report_type),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO generated_reports (report_type, report_title, file_path, file_size, generated_by) VALUES
('payment_volume', 'Payment Volume by School - February 2026', '/reports/payment-volume-2026-02.pdf', 245678, 1),
('failed_payments', 'Failed Payments Analysis - January 2026', '/reports/failed-payments-2026-01.pdf', 189234, 1),
('active_schools', 'Most Active Schools - Q4 2025', '/reports/active-schools-q4-2025.pdf', 312456, 1)
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- SECTION 11: SUPPORT / HELP DESK (Tickets)
-- Needed for support.php
-- ========================================

-- Minimal Users table (required because support.php joins users)
-- If you later build a full users system, we can replace this with your real users table.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('it_admin', 'it_staff', 'school_admin', 'teacher', 'parent', 'student') NOT NULL DEFAULT 'school_admin',
    email VARCHAR(255),
    phone VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_name (full_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Support Tickets table
CREATE TABLE IF NOT EXISTS support_tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,
    school_id INT NULL,

    subject VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,

    category ENUM('payment', 'login', 'data_error', 'whatsapp', 'other') NOT NULL DEFAULT 'other',
    priority ENUM('urgent', 'high', 'normal', 'low') NOT NULL DEFAULT 'normal',
    status ENUM('open', 'in_progress', 'resolved') NOT NULL DEFAULT 'open',

    assigned_to INT NULL, -- can later point to it_staff.id or users.id depending on your design
    resolved_at TIMESTAMP NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Foreign Keys
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE SET NULL,

    INDEX idx_status (status),
    INDEX idx_priority (priority),
    INDEX idx_category (category),
    INDEX idx_created (created_at),
    INDEX idx_school (school_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Users (to match your joins)
INSERT INTO users (id, full_name, role, email, phone) VALUES
(1, 'IT Admin', 'it_admin', 'itadmin@edulion.cm', '+237600000001'),
(2, 'Marie Nguema', 'school_admin', 'marie.nguema@edu.cm', '+237699876543'),
(3, 'Paul Kamga', 'parent', 'paul.kamga@gmail.com', '+237699777666')
ON DUPLICATE KEY UPDATE id=id;

-- Sample Tickets
INSERT INTO support_tickets (id, user_id, school_id, subject, description, category, priority, status) VALUES
(1, 2, 2, 'Cannot verify payment', 'We received the Orange Money confirmation code but the payment still shows pending. Please verify.', 'payment', 'high', 'open'),
(2, 3, 1, 'Account locked after PIN attempts', 'My WhatsApp login is locked after multiple PIN attempts. I need to reset my PIN.', 'login', 'urgent', 'in_progress'),
(3, 2, 2, 'Wrong student assigned to payment', 'Payment was recorded under another student. Please correct the student_id and payment record.', 'data_error', 'normal', 'resolved')
ON DUPLICATE KEY UPDATE id=id;

-- ========================================
-- ADD PARENT TABLES TO EDULION DATABASE
-- Run this in phpMyAdmin to add parent authentication
-- ========================================

USE edulion;

-- ========================================
-- PARENTS TABLE
-- ========================================
CREATE TABLE IF NOT EXISTS parents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Contact Information
    whatsapp_number VARCHAR(20) UNIQUE NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(255),
    
    -- Personal Information
    full_name VARCHAR(255),
    
    -- Login Credentials (6-character PIN: 3 letters + 3 numbers)
    pin_hash VARCHAR(255) NOT NULL,
    force_pin_change BOOLEAN DEFAULT FALSE,
    
    -- Security
    failed_attempts INT DEFAULT 0,
    last_failed_attempt TIMESTAMP NULL,
    is_locked BOOLEAN DEFAULT FALSE,
    locked_at TIMESTAMP NULL,
    locked_until TIMESTAMP NULL,
    
    -- Session Management
    last_login TIMESTAMP NULL,
    last_activity TIMESTAMP NULL,
    
    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_whatsapp (whatsapp_number),
    INDEX idx_active (is_active),
    INDEX idx_locked (is_locked)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- PARENT REMEMBER TOKENS (For "Remember Device")
-- ========================================
CREATE TABLE IF NOT EXISTS parent_remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE,
    INDEX idx_parent (parent_id),
    INDEX idx_token (token_hash),
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- PARENT LOGIN ATTEMPTS LOG
-- ========================================
CREATE TABLE IF NOT EXISTS parent_login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    whatsapp_number VARCHAR(20) NOT NULL,
    status ENUM('success', 'failed', 'blocked') NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    failure_reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_whatsapp (whatsapp_number),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- STUDENTS TABLE (if not exists)
-- Link to schools and parents
-- ========================================
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    
    -- Student Information
    student_code VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    
    -- Class Information
    class_level VARCHAR(50),
    class_section VARCHAR(50),
    
    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    INDEX idx_school (school_id),
    INDEX idx_code (student_code),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- PARENT-CHILDREN RELATIONSHIP TABLE
-- Links parents to their children (students)
-- ========================================
CREATE TABLE IF NOT EXISTS parent_children (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    student_id INT NOT NULL,
    school_id INT NOT NULL,
    
    -- Relationship Information
    relationship ENUM('mother', 'father', 'guardian', 'other') DEFAULT 'guardian',
    is_primary_contact BOOLEAN DEFAULT FALSE,
    
    -- Timestamps
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    INDEX idx_parent (parent_id),
    INDEX idx_student (student_id),
    INDEX idx_school (school_id),
    UNIQUE KEY unique_parent_student (parent_id, student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- COMPLETE!
-- Tables added successfully
-- ========================================

-- ========================================
-- EDULION LOGIN SYSTEM - DATABASE SCHEMA
-- ========================================

-- Schools table
CREATE TABLE IF NOT EXISTS schools (
    id INT PRIMARY KEY AUTO_INCREMENT,
    school_name VARCHAR(255) NOT NULL,
    school_code VARCHAR(50) UNIQUE NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_school_code (school_code),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- School Administrators table
CREATE TABLE IF NOT EXISTS school_admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    school_id INT NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    whatsapp_number VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    pin_hash VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    INDEX idx_username (username),
    INDEX idx_whatsapp (whatsapp_number),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Teachers table
CREATE TABLE IF NOT EXISTS teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    school_id INT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    whatsapp_number VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    pin_hash VARCHAR(255) NOT NULL,
    subject VARCHAR(100),
    qualification VARCHAR(255),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE SET NULL,
    INDEX idx_username (username),
    INDEX idx_whatsapp (whatsapp_number),
    INDEX idx_school (school_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Edulion Staff table
CREATE TABLE IF NOT EXISTS staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    pin_hash VARCHAR(255) NOT NULL,
    department VARCHAR(100),
    position VARCHAR(100),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Remember tokens for "Remember Me" functionality
CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    role ENUM('school_admin', 'teacher', 'staff') NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_token (token_hash),
    INDEX idx_user_role (user_id, role),
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity logs
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    role ENUM('school_admin', 'teacher', 'staff', 'student') NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_role (user_id, role),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Failed login attempts (for security monitoring)
CREATE TABLE IF NOT EXISTS failed_logins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100),
    role VARCHAR(50),
    ip_address VARCHAR(45),
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ip (ip_address),
    INDEX idx_username (username),
    INDEX idx_attempted (attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- SAMPLE DATA FOR TESTING
-- ========================================

-- Insert sample school
INSERT INTO schools (school_name, school_code, address, phone, email) VALUES
('Demo High School', 'DHS001', '123 Education Street, Learning City', '+1234567890', 'info@demohigh.edu');

-- Insert sample school admin
-- Username: admin001
-- WhatsApp: +12345671234
-- PIN: A1B2C3 (hashed)
INSERT INTO school_admins (school_id, username, full_name, whatsapp_number, pin_hash) VALUES
(1, 'admin001', 'John Administrator', '+12345671234', '$2y$10$YourHashedPinHere');

-- Insert sample teacher
-- Username: teacher001
-- WhatsApp: +12345675678
-- PIN: X1Y2Z3 (hashed)
INSERT INTO teachers (school_id, username, full_name, whatsapp_number, email, subject, pin_hash) VALUES
(1, 'teacher001', 'Jane Teacher', '+12345675678', 'jane@demohigh.edu', 'Mathematics', '$2y$10$YourHashedPinHere');

-- Insert sample staff
-- Username: john.doe@edulion.com
-- PIN: M1N2O3 (hashed)
INSERT INTO staff (username, email, full_name, department, position, pin_hash) VALUES
('john.doe', 'john.doe@edulion.com', 'John Doe', 'IT Support', 'System Administrator', '$2y$10$YourHashedPinHere');

-- ========================================
-- STORED PROCEDURES
-- ========================================

-- Clean up expired remember tokens
DELIMITER //
CREATE PROCEDURE cleanup_expired_tokens()
BEGIN
    DELETE FROM remember_tokens WHERE expires_at < NOW();
END //
DELIMITER ;

-- Clean up old failed login attempts (keep last 30 days)
DELIMITER //
CREATE PROCEDURE cleanup_old_failed_logins()
BEGIN
    DELETE FROM failed_logins WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
END //
DELIMITER ;

-- ========================================
-- EVENTS FOR AUTOMATIC CLEANUP
-- ========================================

-- Run token cleanup daily at 2 AM
CREATE EVENT IF NOT EXISTS cleanup_tokens_event
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE + INTERVAL 2 HOUR
DO CALL cleanup_expired_tokens();

-- Run failed logins cleanup weekly
CREATE EVENT IF NOT EXISTS cleanup_failed_logins_event
ON SCHEDULE EVERY 1 WEEK
STARTS CURRENT_DATE + INTERVAL 3 HOUR
DO CALL cleanup_old_failed_logins();

-- ========================================
-- NOTES
-- ========================================
/*
PIN FORMAT: 6 characters containing exactly 3 numbers and 3 letters (mixed)
Examples: A1B2C3, X9Y8Z7, 1A2B3C

To hash a PIN in PHP:
$pin = 'A1B2C3';
$hash = password_hash($pin, PASSWORD_DEFAULT);

To verify a PIN in PHP:
password_verify($inputPin, $storedHash);

WhatsApp Storage:
- Store full WhatsApp number with country code (e.g., +12345671234)
- During login, only last 4 digits are required
- First part can be saved on device for convenience
*/


-- ========================================
-- END OF FILE
-- ========================================
