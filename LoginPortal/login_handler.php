<?php
/**
 * Login Handler for Edulion
 * Processes login requests for School Admin, Teachers, and Staff
 */

session_start();
require_once __DIR__ . '/../db_config.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Login.php');
    exit;
}

// Get and sanitize input
$role = sanitize($_POST['role'] ?? '');
$username = sanitize($_POST['username'] ?? '');
$pin = $_POST['pin'] ?? ''; // Don't sanitize PIN, just validate
$remember = isset($_POST['remember']);

// Initialize response
$response = [
    'success' => false,
    'message' => '',
    'redirect' => ''
];

try {
    // Validate role
    $validRoles = ['school_admin', 'teacher', 'staff'];
    if (!in_array($role, $validRoles)) {
        throw new Exception('Invalid role selected');
    }

    // Validate PIN format (6 chars: 3 numbers + 3 letters)
    if (!validatePin($pin)) {
        throw new Exception('Invalid PIN format');
    }

    // Process based on role
    switch ($role) {
        case 'school_admin':
            $result = loginSchoolAdmin($_POST);
            break;
        
        case 'teacher':
            $result = loginTeacher($_POST);
            break;
        
        case 'staff':
            $result = loginStaff($_POST);
            break;
    }

    if ($result['success']) {
        // Set session variables
        $_SESSION['user_id'] = $result['user_id'];
        $_SESSION['role'] = $role;
        $_SESSION['username'] = $result['username'];
        $_SESSION['full_name'] = $result['full_name'];
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();

        // Role-specific session data
        if ($role === 'school_admin') {
            $_SESSION['school_id'] = $result['school_id'];
            $_SESSION['school_name'] = $result['school_name'];
        } elseif ($role === 'teacher') {
            $_SESSION['teacher_id'] = $result['teacher_id'];
            $_SESSION['school_id'] = $result['school_id'];
        }

        // Set remember me cookie if requested
        if ($remember) {
            $token = generateRememberToken($result['user_id'], $role);
            setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', true, true);
        }

        // Log successful login
        logActivity($result['user_id'], $role, 'login', 'Successful login');

        $response['success'] = true;
        $response['message'] = 'Login successful';
        $response['redirect'] = getDashboardUrl($role);
    } else {
        throw new Exception($result['message'] ?? 'Login failed');
    }

} catch (Exception $e) {
    // Log failed login attempt
    logFailedLogin($username ?? '', $role ?? '', $_SERVER['REMOTE_ADDR']);
    
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

// Return JSON response for AJAX or redirect for form submit
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    if ($response['success']) {
        header('Location: ' . $response['redirect']);
    } else {
        $_SESSION['login_error'] = $response['message'];
        header('Location: Login.php');
    }
}
exit;

// ========================================
// ROLE-SPECIFIC LOGIN FUNCTIONS
// ========================================

/**
 * Login School Administrator
 */
function loginSchoolAdmin($data) {
    global $pdo;
    
    $whatsappPrefix = sanitize($data['whatsappPrefix'] ?? '');
    $whatsappLast4 = sanitize($data['whatsappLast4'] ?? '');
    $schoolCode = sanitize($data['schoolCode'] ?? '');
    $username = sanitize($data['username'] ?? '');
    $pin = $data['pin'] ?? '';
    
    // Validate required fields
    if (empty($whatsappLast4) || empty($username) || empty($pin)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    // Build full WhatsApp number
    $fullWhatsapp = $whatsappPrefix . $whatsappLast4;
    
    // Build query
    $sql = "SELECT sa.*, s.school_name, s.school_code 
            FROM school_admins sa
            JOIN schools s ON sa.school_id = s.id
            WHERE sa.username = ? 
            AND sa.status = 'active'";
    
    $params = [$username];
    
    // Add school code to query if provided
    if (!empty($schoolCode)) {
        $sql .= " AND s.school_code = ?";
        $params[] = $schoolCode;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin) {
        return ['success' => false, 'message' => 'Invalid credentials'];
    }
    
    // Verify WhatsApp last 4 digits
    if (substr($admin['whatsapp_number'], -4) !== $whatsappLast4) {
        return ['success' => false, 'message' => 'Invalid WhatsApp number'];
    }
    
    // Verify PIN
    if (!password_verify($pin, $admin['pin_hash'])) {
        return ['success' => false, 'message' => 'Invalid PIN'];
    }
    
    return [
        'success' => true,
        'user_id' => $admin['id'],
        'username' => $admin['username'],
        'full_name' => $admin['full_name'],
        'school_id' => $admin['school_id'],
        'school_name' => $admin['school_name']
    ];
}

/**
 * Login Teacher
 */
function loginTeacher($data) {
    global $pdo;
    
    $whatsappPrefix = sanitize($data['whatsappPrefix'] ?? '');
    $whatsappLast4 = sanitize($data['whatsappLast4'] ?? '');
    $username = sanitize($data['username'] ?? '');
    $pin = $data['pin'] ?? '';
    
    // Validate required fields
    if (empty($whatsappLast4) || empty($username) || empty($pin)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    // Build full WhatsApp number
    $fullWhatsapp = $whatsappPrefix . $whatsappLast4;
    
    // Query database
    $sql = "SELECT t.*, s.school_name 
            FROM teachers t
            LEFT JOIN schools s ON t.school_id = s.id
            WHERE t.username = ? 
            AND t.status = 'active'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$teacher) {
        return ['success' => false, 'message' => 'Invalid credentials'];
    }
    
    // Verify WhatsApp last 4 digits
    if (substr($teacher['whatsapp_number'], -4) !== $whatsappLast4) {
        return ['success' => false, 'message' => 'Invalid WhatsApp number'];
    }
    
    // Verify PIN
    if (!password_verify($pin, $teacher['pin_hash'])) {
        return ['success' => false, 'message' => 'Invalid PIN'];
    }
    
    return [
        'success' => true,
        'user_id' => $teacher['id'],
        'teacher_id' => $teacher['id'],
        'username' => $teacher['username'],
        'full_name' => $teacher['full_name'],
        'school_id' => $teacher['school_id']
    ];
}

/**
 * Login Edulion Staff
 */
function loginStaff($data) {
    global $pdo;
    
    $username = sanitize($data['username'] ?? '');
    $pin = $data['pin'] ?? '';
    
    // Validate required fields
    if (empty($username) || empty($pin)) {
        return ['success' => false, 'message' => 'Username and PIN are required'];
    }
    
    // Build email
    $email = $username . '@edulion.com';
    
    // Query database
    $sql = "SELECT * FROM staff 
            WHERE email = ? 
            AND status = 'active'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $staff = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$staff) {
        return ['success' => false, 'message' => 'Invalid credentials'];
    }
    
    // Verify PIN
    if (!password_verify($pin, $staff['pin_hash'])) {
        return ['success' => false, 'message' => 'Invalid PIN'];
    }
    
    return [
        'success' => true,
        'user_id' => $staff['id'],
        'username' => $username,
        'full_name' => $staff['full_name'],
        'email' => $email,
        'department' => $staff['department'] ?? ''
    ];
}

// ========================================
// HELPER FUNCTIONS
// ========================================

/**
 * Validate PIN format (6 chars: 3 numbers + 3 letters)
 */
function validatePin($pin) {
    if (strlen($pin) !== 6) {
        return false;
    }
    
    $numCount = preg_match_all('/[0-9]/', $pin);
    $letterCount = preg_match_all('/[A-Za-z]/', $pin);
    
    return $numCount === 3 && $letterCount === 3;
}

/**
 * Sanitize input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate remember me token
 */
function generateRememberToken($userId, $role) {
    global $pdo;
    
    $token = bin2hex(random_bytes(32));
    $tokenHash = password_hash($token, PASSWORD_DEFAULT);
    $expiry = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60)); // 30 days
    
    $sql = "INSERT INTO remember_tokens (user_id, role, token_hash, expires_at) 
            VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $role, $tokenHash, $expiry]);
    
    return $token;
}

/**
 * Get dashboard URL based on role
 */
function getDashboardUrl($role) {
    switch ($role) {
        case 'school_admin':
            return '/admin/dashboard.php';
        case 'teacher':
            return '/teacher/dashboard.php';
        case 'staff':
            return '/staff/dashboard.php';
        default:
            return '/';
    }
}

/**
 * Log activity
 */
function logActivity($userId, $role, $action, $description) {
    global $pdo;
    
    $sql = "INSERT INTO activity_logs (user_id, role, action, description, ip_address, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $role, $action, $description, $_SERVER['REMOTE_ADDR']]);
}

/**
 * Log failed login attempt
 */
function logFailedLogin($username, $role, $ipAddress) {
    global $pdo;
    
    $sql = "INSERT INTO failed_logins (username, role, ip_address, attempted_at) 
            VALUES (?, ?, ?, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $role, $ipAddress]);
}