-- =========================================================
-- EDULION - CLEAN MASTER SCHEMA (Single Database: edulion)
-- Works for: IT Admin pages + Support Tickets + Reports
-- Charset: utf8mb4
-- =========================================================

CREATE DATABASE IF NOT EXISTS edulion
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE edulion;

SET FOREIGN_KEY_CHECKS = 0;

-- =========================================================
-- 1) SCHOOLS
-- =========================================================
CREATE TABLE IF NOT EXISTS schools (
  id INT AUTO_INCREMENT PRIMARY KEY,
  school_code VARCHAR(20) NOT NULL UNIQUE,
  school_name VARCHAR(255) NOT NULL,

  -- Keep this enum aligned with your UI filters if needed
  school_type ENUM('elementary','college','high_school','technical','university','formation','maternelle','primary','secondary') NOT NULL,

  email VARCHAR(255) NULL,
  phone VARCHAR(20) NULL,
  city VARCHAR(100) NOT NULL,
  region VARCHAR(100) NOT NULL,

  status ENUM('pending','active','inactive','suspended','deactivated') DEFAULT 'pending',
  current_enrollment INT DEFAULT 0,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_status (status),
  INDEX idx_region (region),
  INDEX idx_type (school_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 2) USERS (Unified, used by Support Tickets joins)
-- Your PHP joins: u.full_name, u.role
-- =========================================================
CREATE TABLE IF NOT EXISTS users (
    ALTER TABLE users
ADD COLUMN user_type VARCHAR(50) NOT NULL DEFAULT 'school_admin';

  id INT AUTO_INCREMENT PRIMARY KEY,
  school_id INT NULL,

  first_name VARCHAR(100) NOT NULL,
  last_name  VARCHAR(100) NOT NULL,

  -- Support pages read u.full_name, so we keep it as a generated column
  full_name VARCHAR(255) GENERATED ALWAYS AS (CONCAT(first_name, ' ', last_name)) STORED,

  role ENUM('it_admin','it_staff','school_admin','teacher','parent','student','support_agent') NOT NULL DEFAULT 'school_admin',
  email VARCHAR(255) NULL,
  phone VARCHAR(30) NULL,
  whatsapp_number VARCHAR(30) NULL,

  status ENUM('active','inactive','blocked','locked','pending') DEFAULT 'active',
  last_login TIMESTAMP NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT fk_users_school
    FOREIGN KEY (school_id) REFERENCES schools(id)
    ON DELETE SET NULL,

  INDEX idx_school (school_id),
  INDEX idx_role (role),
  INDEX idx_status (status),
  INDEX idx_email (email),
  INDEX idx_phone (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 3) SCHOOL ADMINS (Your user_management page uses this)
-- =========================================================
CREATE TABLE IF NOT EXISTS school_admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  school_id INT NOT NULL,

  first_name VARCHAR(100) NOT NULL,
  last_name  VARCHAR(100) NOT NULL,
  email VARCHAR(255) NULL,
  phone VARCHAR(20) NOT NULL,
  whatsapp_number VARCHAR(20) NOT NULL,
  national_id VARCHAR(50) NULL,
  position VARCHAR(100) NULL,

  username VARCHAR(100) NULL,
  password_hash VARCHAR(255) NULL,
  pin_hash VARCHAR(255) NOT NULL,

  force_password_change BOOLEAN DEFAULT TRUE,
  two_factor_enabled BOOLEAN DEFAULT FALSE,

  is_active BOOLEAN DEFAULT TRUE,
  last_login TIMESTAMP NULL,

  pin_reset_count INT DEFAULT 0,
  last_pin_reset TIMESTAMP NULL,

  admin_notes TEXT NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  created_by INT NULL,

  CONSTRAINT fk_school_admins_school
    FOREIGN KEY (school_id) REFERENCES schools(id)
    ON DELETE CASCADE,

  INDEX idx_school_id (school_id),
  INDEX idx_whatsapp (whatsapp_number),
  INDEX idx_active (is_active),
  INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pin_reset_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,

  temporary_pin VARCHAR(10) NOT NULL,
  sent_via ENUM('whatsapp','sms','email') NOT NULL,
  sent_to VARCHAR(255) NOT NULL,

  sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  expires_at TIMESTAMP NOT NULL,

  used BOOLEAN DEFAULT FALSE,
  used_at TIMESTAMP NULL,
  reset_by INT NULL,

  CONSTRAINT fk_pin_reset_admin
    FOREIGN KEY (admin_id) REFERENCES school_admins(id)
    ON DELETE CASCADE,

  INDEX idx_admin_id (admin_id),
  INDEX idx_expires (expires_at),
  INDEX idx_used (used)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_activity_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  action VARCHAR(100) NOT NULL,
  description TEXT NULL,
  performed_by INT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_admin_activity_admin
    FOREIGN KEY (admin_id) REFERENCES school_admins(id)
    ON DELETE CASCADE,

  INDEX idx_admin_id (admin_id),
  INDEX idx_action (action),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 4) IT STAFF (Optional but useful for IT staff module)
-- =========================================================
CREATE TABLE IF NOT EXISTS it_staff (
  id INT AUTO_INCREMENT PRIMARY KEY,

  first_name VARCHAR(100) NOT NULL,
  last_name  VARCHAR(100) NOT NULL,
  gender ENUM('male','female','other') NULL,
  date_of_birth DATE NULL,

  id_credential VARCHAR(50) NULL,
  id_type ENUM('national_id','passport','driver_license') DEFAULT 'national_id',

  phone VARCHAR(20) NULL,
  whatsapp VARCHAR(20) NULL,
  email VARCHAR(255) NULL,

  username VARCHAR(100) NOT NULL UNIQUE,
  pin_hash VARCHAR(255) NOT NULL,
  force_password_change BOOLEAN DEFAULT TRUE,

  role VARCHAR(100) NULL,
  access_modules TEXT NULL,

  is_active BOOLEAN DEFAULT TRUE,
  last_login TIMESTAMP NULL,

  notes TEXT NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_active (is_active),
  INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS it_staff_activity_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  staff_id INT NOT NULL,
  action VARCHAR(100) NOT NULL,
  description TEXT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_it_staff_activity
    FOREIGN KEY (staff_id) REFERENCES it_staff(id)
    ON DELETE CASCADE,

  INDEX idx_staff_id (staff_id),
  INDEX idx_action (action),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 5) PLATFORM CONFIG
-- =========================================================
CREATE TABLE IF NOT EXISTS platform_config (
  id INT AUTO_INCREMENT PRIMARY KEY,
  config_key VARCHAR(100) NOT NULL UNIQUE,
  config_value TEXT NULL,
  category VARCHAR(50) NOT NULL,
  data_type ENUM('boolean','string','integer','json') DEFAULT 'string',
  display_order INT DEFAULT 0,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS config_audit_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NULL,
  config_key VARCHAR(100) NOT NULL,
  old_value TEXT NULL,
  new_value TEXT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_admin (admin_id),
  INDEX idx_key (config_key),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 6) BACKUPS
-- =========================================================
CREATE TABLE IF NOT EXISTS backup_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  backup_type ENUM('full','database','files','receipts') NOT NULL,
  backup_size BIGINT NULL,
  backup_location VARCHAR(255) NULL,
  status ENUM('success','failed','in_progress') DEFAULT 'in_progress',
  error_message TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_status (status),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 7) AUDIT LOGS
-- =========================================================
CREATE TABLE IF NOT EXISTS audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NULL,
  action VARCHAR(100) NOT NULL,
  entity_type VARCHAR(50) NULL,
  entity_id INT NULL,
  description TEXT NOT NULL,
  ip_address VARCHAR(45) NULL,
  device_info VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_admin (admin_id),
  INDEX idx_action (action),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 8) NOTIFICATIONS
-- =========================================================
CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,

  notification_type ENUM(
    'school_registration','failed_login','storage_warning','backup_status',
    'policy_change','payment_issue','system_update','user_management'
  ) NOT NULL,

  severity ENUM('critical','warning','info','success') NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,

  related_entity_type VARCHAR(50) NULL,
  related_entity_id INT NULL,

  action_link VARCHAR(255) NULL,
  action_label VARCHAR(100) NULL,

  is_read BOOLEAN DEFAULT FALSE,
  read_at TIMESTAMP NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_type (notification_type),
  INDEX idx_severity (severity),
  INDEX idx_read (is_read),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 9) PAYMENT OVERSIGHT (Legacy-style used in your database.sql)
-- =========================================================
CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  payment_id VARCHAR(20) UNIQUE NOT NULL,

  school_id INT NOT NULL,
  student_id INT NOT NULL,
  student_name VARCHAR(255) NOT NULL,
  parent_id INT NOT NULL,
  parent_name VARCHAR(255) NOT NULL,
  parent_whatsapp VARCHAR(20) NOT NULL,

  amount_expected DECIMAL(15,2) NOT NULL,
  amount_paid DECIMAL(15,2) NOT NULL,
  amount_difference DECIMAL(15,2) AS (amount_expected - amount_paid) STORED,

  payment_method ENUM('orange_money','mtn_momo','bank_transfer','cash') NOT NULL,
  transaction_reference VARCHAR(100) NOT NULL,

  proof_screenshot VARCHAR(255) NULL,
  proof_uploaded_at TIMESTAMP NULL,

  status ENUM('pending','verified','rejected') DEFAULT 'pending',
  verified_by_school_admin INT NULL,
  verified_by_it_admin INT NULL,
  verification_date TIMESTAMP NULL,
  rejection_reason TEXT NULL,

  school_admin_notes TEXT NULL,
  it_admin_notes TEXT NULL,

  payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT fk_payments_school
    FOREIGN KEY (school_id) REFERENCES schools(id)
    ON DELETE CASCADE,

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

  alert_type ENUM('duplicate_reference','amount_mismatch','pending_too_long','missing_proof','suspicious_pattern') NOT NULL,
  severity ENUM('info','warning','critical') NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,

  payment_id INT NULL,
  related_payment_ids JSON NULL,
  detected_pattern JSON NULL,
  affected_user VARCHAR(255) NULL,

  status ENUM('pending','investigating','resolved','dismissed') DEFAULT 'pending',
  resolved_by INT NULL,
  resolved_at TIMESTAMP NULL,
  resolution_notes TEXT NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_payment_alerts_payment
    FOREIGN KEY (payment_id) REFERENCES payments(id)
    ON DELETE SET NULL,

  INDEX idx_alert_type (alert_type),
  INDEX idx_severity (severity),
  INDEX idx_status (status),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_verification_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  payment_id INT NOT NULL,

  previous_status ENUM('pending','verified','rejected') NULL,
  new_status ENUM('pending','verified','rejected') NOT NULL,

  verified_by INT NOT NULL,
  verifier_type ENUM('school_admin','it_admin') NOT NULL,
  verification_notes TEXT NULL,

  verified_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_payment_verify_payment
    FOREIGN KEY (payment_id) REFERENCES payments(id)
    ON DELETE CASCADE,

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

  total_collected DECIMAL(15,2) DEFAULT 0,
  pending_amount DECIMAL(15,2) DEFAULT 0,

  last_payment_date TIMESTAMP NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT fk_school_payment_summary_school
    FOREIGN KEY (school_id) REFERENCES schools(id)
    ON DELETE CASCADE,

  INDEX idx_school (school_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 10) REPORTS (Generated Reports)
-- =========================================================
CREATE TABLE IF NOT EXISTS generated_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  report_type VARCHAR(100) NOT NULL,
  report_title VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NULL,
  file_size BIGINT NULL,
  generated_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_type (report_type),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 11) SUPPORT / HELP DESK (Tickets) - matches your support.php
-- Tables used:
--   support_tickets t
--   users u ON t.user_id = u.id
--   schools s ON t.school_id = s.id
-- =========================================================
CREATE TABLE IF NOT EXISTS support_tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,

  user_id INT NOT NULL,
  school_id INT NULL,

  subject VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,

  category ENUM('payment','login','data_error','whatsapp','other') NOT NULL DEFAULT 'other',
  priority ENUM('urgent','high','normal','low') NOT NULL DEFAULT 'normal',
  status ENUM('open','in_progress','resolved') NOT NULL DEFAULT 'open',

  assigned_to INT NULL,
  resolved_at TIMESTAMP NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT fk_ticket_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE,

  CONSTRAINT fk_ticket_school
    FOREIGN KEY (school_id) REFERENCES schools(id)
    ON DELETE SET NULL,

  INDEX idx_status (status),
  INDEX idx_priority (priority),
  INDEX idx_category (category),
  INDEX idx_created (created_at),
  INDEX idx_school (school_id),
  INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ticket_replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  is_internal_note BOOLEAN DEFAULT FALSE,
  attachments JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_reply_ticket
    FOREIGN KEY (ticket_id) REFERENCES support_tickets(id)
    ON DELETE CASCADE,

  CONSTRAINT fk_reply_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE,

  INDEX idx_ticket (ticket_id),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ticket_attachments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  file_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(500) NOT NULL,
  file_size INT NULL,
  uploaded_by INT NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_attach_ticket
    FOREIGN KEY (ticket_id) REFERENCES support_tickets(id)
    ON DELETE CASCADE,

  CONSTRAINT fk_attach_user
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
    ON DELETE CASCADE,

  INDEX idx_ticket (ticket_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 12) OPTIONAL: Parent Authentication (if you still want it)
-- Note: this is separate from users(role='parent') on purpose.
-- =========================================================
CREATE TABLE IF NOT EXISTS parents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  whatsapp_number VARCHAR(20) UNIQUE NOT NULL,
  pin_hash VARCHAR(255) NOT NULL,

  first_name VARCHAR(100) NULL,
  last_name VARCHAR(100) NULL,
  email VARCHAR(255) NULL,

  status ENUM('active','blocked','pending_verification') DEFAULT 'active',

  failed_login_attempts INT DEFAULT 0,
  last_failed_attempt TIMESTAMP NULL,
  account_locked_until TIMESTAMP NULL,

  remember_token VARCHAR(255) NULL,
  remember_token_expires TIMESTAMP NULL,

  last_login TIMESTAMP NULL,
  last_login_ip VARCHAR(45) NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_whatsapp (whatsapp_number),
  INDEX idx_status (status),
  INDEX idx_remember_token (remember_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS parent_login_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  parent_id INT NULL,
  whatsapp_number VARCHAR(20) NOT NULL,
  pin_entered VARCHAR(10) NULL,
  login_successful BOOLEAN NOT NULL,

  failure_reason ENUM('invalid_pin','invalid_whatsapp','account_locked','too_many_attempts','invalid_format') NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,
  device_fingerprint VARCHAR(255) NULL,

  attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_parent_login_parent
    FOREIGN KEY (parent_id) REFERENCES parents(id)
    ON DELETE SET NULL,

  INDEX idx_parent (parent_id),
  INDEX idx_whatsapp (whatsapp_number),
  INDEX idx_success (login_successful),
  INDEX idx_attempted (attempted_at),
  INDEX idx_whatsapp_time (whatsapp_number, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS parent_sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  parent_id INT NOT NULL,
  session_token VARCHAR(255) UNIQUE NOT NULL,

  device_fingerprint VARCHAR(255) NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,

  is_remembered_device BOOLEAN DEFAULT FALSE,
  last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  expires_at TIMESTAMP NOT NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_parent_sessions_parent
    FOREIGN KEY (parent_id) REFERENCES parents(id)
    ON DELETE CASCADE,

  INDEX idx_parent (parent_id),
  INDEX idx_token (session_token),
  INDEX idx_expires (expires_at),
  INDEX idx_parent_active (parent_id, expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Done
SELECT 'edulion schema created/updated successfully' AS status;

----daily_statistics
CREATE TABLE IF NOT EXISTS daily_statistics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stat_date DATE UNIQUE NOT NULL,

    total_schools INT DEFAULT 0,
    active_schools INT DEFAULT 0,
    total_users INT DEFAULT 0,

    total_transactions INT DEFAULT 0,
    transaction_amount_xaf DECIMAL(15,2) DEFAULT 0,

    new_tickets_opened INT DEFAULT 0,
    tickets_resolved INT DEFAULT 0,

    system_uptime_percentage DECIMAL(5,2) DEFAULT 100.00,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_stat_date (stat_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--system_health
CREATE TABLE IF NOT EXISTS system_health (
    id INT AUTO_INCREMENT PRIMARY KEY,

    service_name VARCHAR(100) NOT NULL,
    status ENUM('operational','degraded','down') NOT NULL DEFAULT 'operational',

    cpu_load DECIMAL(5,2),
    memory_usage DECIMAL(5,2),
    response_time_ms INT,

    last_check TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_service (service_name),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--system_alerts
CREATE TABLE IF NOT EXISTS system_alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,

    severity ENUM('info','warning','critical') NOT NULL,
    message TEXT NOT NULL,
    details TEXT,

    service_affected VARCHAR(100),

    acknowledged TINYINT(1) DEFAULT 0,
    acknowledged_by INT,
    acknowledged_at TIMESTAMP NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_severity (severity),
    INDEX idx_acknowledged (acknowledged)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

---notification_delivery
CREATE TABLE IF NOT EXISTS notification_delivery (
    id INT AUTO_INCREMENT PRIMARY KEY,

    notification_id INT NOT NULL,
    user_id INT NOT NULL,

    channel ENUM('in_app','email','whatsapp','sms') NOT NULL,
    delivery_status ENUM('queued','sent','delivered','failed','read') DEFAULT 'queued',

    sent_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    read_at TIMESTAMP NULL,

    failure_reason TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_notification (notification_id),
    INDEX idx_user (user_id),
    INDEX idx_status (delivery_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



