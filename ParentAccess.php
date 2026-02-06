<?php
/**
 * Parent Access Page
 * First-time registration and login for parents
 * PIN Requirements: 6 characters - exactly 3 letters and 3 numbers (mixed)
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db_config.php';

// Configuration
$MAX_ATTEMPTS = 5;
$LOCKOUT_MINUTES = 30;

// Check if already logged in
if (isset($_SESSION['parent_id']) && $_SESSION['logged_in']) {
    header('Location: my_children.php');
    exit;
}

// Handle AJAX login/registration request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    header('Content-Type: application/json');
    
    $whatsapp = trim($_POST['whatsapp_number'] ?? '');
    $access_code = strtoupper(trim($_POST['access_code'] ?? ''));
    $remember = isset($_POST['remember_device']);
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
    
    // Validate WhatsApp number
    if (empty($whatsapp)) {
        echo json_encode(['success' => false, 'message' => 'Please enter your WhatsApp number']);
        exit;
    }
    
    // Validate PIN
    if (empty($access_code)) {
        echo json_encode(['success' => false, 'message' => 'Please enter your access code']);
        exit;
    }
    
    // PIN must be exactly 6 characters
    if (strlen($access_code) !== 6) {
        echo json_encode(['success' => false, 'message' => 'Access code must be exactly 6 characters']);
        exit;
    }
    
    // PIN must be only letters and numbers
    if (!preg_match('/^[A-Z0-9]+$/', $access_code)) {
        echo json_encode(['success' => false, 'message' => 'Access code can only contain letters and numbers']);
        exit;
    }
    
    // PIN must have exactly 3 letters and 3 numbers
    $letter_count = preg_match_all('/[A-Z]/', $access_code);
    $number_count = preg_match_all('/[0-9]/', $access_code);
    
    if ($letter_count !== 3 || $number_count !== 3) {
        echo json_encode(['success' => false, 'message' => 'Access code must contain exactly 3 letters and 3 numbers']);
        exit;
    }
    
    try {
        // Check if parent exists
        $stmt = $pdo->prepare("SELECT id, pin_hash, failed_attempts, is_locked, locked_until, is_active FROM parents WHERE whatsapp_number = ?");
        $stmt->execute([$whatsapp]);
        $parent = $stmt->fetch();
        
        if (!$parent) {
            // ==========================================
            // FIRST-TIME REGISTRATION
            // ==========================================
            
            // Hash the PIN
            $pin_hash = password_hash($access_code, PASSWORD_DEFAULT);
            
            // Create parent record
            $stmt = $pdo->prepare("
                INSERT INTO parents (whatsapp_number, pin_hash, last_login, last_activity) 
                VALUES (?, ?, NOW(), NOW())
            ");
            $stmt->execute([$whatsapp, $pin_hash]);
            $parent_id = $pdo->lastInsertId();
            
            // Log successful registration
            $stmt = $pdo->prepare("
                INSERT INTO parent_login_attempts (whatsapp_number, status, ip_address, user_agent)
                VALUES (?, 'success', ?, ?)
            ");
            $stmt->execute([$whatsapp, $ip_address, $user_agent]);
            
            // Create session
            $_SESSION['parent_id'] = $parent_id;
            $_SESSION['whatsapp'] = $whatsapp;
            $_SESSION['logged_in'] = true;
            $_SESSION['last_activity'] = time();
            
            // Create remember token if requested
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $token_hash = password_hash($token, PASSWORD_DEFAULT);
                $expires_at = date('Y-m-d H:i:s', strtotime('+7 days'));
                
                $stmt = $pdo->prepare("
                    INSERT INTO parent_remember_tokens (parent_id, token_hash, ip_address, user_agent, expires_at)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$parent_id, $token_hash, $ip_address, $user_agent, $expires_at]);
                
                setcookie('remember_parent', $token, time() + (7 * 24 * 60 * 60), '/', '', false, true);
            }
            
            echo json_encode([
                'success' => true,
                'redirect' => 'add_child.php',
                'first_time' => true,
                'message' => 'Registration successful! Please add your child\'s information.'
            ]);
            exit;
        }
        
        // ==========================================
        // RETURNING USER LOGIN
        // ==========================================
        
        // Check if account is active
        if (!$parent['is_active']) {
            $stmt = $pdo->prepare("
                INSERT INTO parent_login_attempts (whatsapp_number, status, ip_address, user_agent, failure_reason)
                VALUES (?, 'blocked', ?, ?, 'Account deactivated')
            ");
            $stmt->execute([$whatsapp, $ip_address, $user_agent]);
            
            echo json_encode(['success' => false, 'message' => 'Your account has been deactivated. Please contact support.']);
            exit;
        }
        
        // Check if account is locked
        if ($parent['is_locked']) {
            if ($parent['locked_until'] && strtotime($parent['locked_until']) > time()) {
                $stmt = $pdo->prepare("
                    INSERT INTO parent_login_attempts (whatsapp_number, status, ip_address, user_agent, failure_reason)
                    VALUES (?, 'blocked', ?, ?, 'Account locked')
                ");
                $stmt->execute([$whatsapp, $ip_address, $user_agent]);
                
                $minutes_left = ceil((strtotime($parent['locked_until']) - time()) / 60);
                echo json_encode([
                    'success' => false,
                    'message' => "Account is locked. Please try again in {$minutes_left} minutes.",
                    'locked' => true
                ]);
                exit;
            } else {
                // Auto-unlock if lockout period has passed
                $stmt = $pdo->prepare("
                    UPDATE parents 
                    SET is_locked = 0, locked_at = NULL, locked_until = NULL, failed_attempts = 0
                    WHERE id = ?
                ");
                $stmt->execute([$parent['id']]);
            }
        }
        
        // Check failed attempts
        if ($parent['failed_attempts'] >= $MAX_ATTEMPTS) {
            $locked_until = date('Y-m-d H:i:s', strtotime("+{$LOCKOUT_MINUTES} minutes"));
            $stmt = $pdo->prepare("
                UPDATE parents 
                SET is_locked = 1, locked_at = NOW(), locked_until = ?
                WHERE id = ?
            ");
            $stmt->execute([$locked_until, $parent['id']]);
            
            $stmt = $pdo->prepare("
                INSERT INTO parent_login_attempts (whatsapp_number, status, ip_address, user_agent, failure_reason)
                VALUES (?, 'blocked', ?, ?, 'Too many failed attempts')
            ");
            $stmt->execute([$whatsapp, $ip_address, $user_agent]);
            
            echo json_encode([
                'success' => false,
                'message' => "Too many failed attempts. Account locked for {$LOCKOUT_MINUTES} minutes.",
                'locked' => true
            ]);
            exit;
        }
        
        // Verify PIN
        if (password_verify($access_code, $parent['pin_hash'])) {
            // LOGIN SUCCESSFUL
            
            // Reset failed attempts
            $stmt = $pdo->prepare("
                UPDATE parents 
                SET failed_attempts = 0, last_failed_attempt = NULL, last_login = NOW(), last_activity = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$parent['id']]);
            
            // Log success
            $stmt = $pdo->prepare("
                INSERT INTO parent_login_attempts (whatsapp_number, status, ip_address, user_agent)
                VALUES (?, 'success', ?, ?)
            ");
            $stmt->execute([$whatsapp, $ip_address, $user_agent]);
            
            // Create session
            $_SESSION['parent_id'] = $parent['id'];
            $_SESSION['whatsapp'] = $whatsapp;
            $_SESSION['logged_in'] = true;
            $_SESSION['last_activity'] = time();
            
            // Create remember token if requested
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $token_hash = password_hash($token, PASSWORD_DEFAULT);
                $expires_at = date('Y-m-d H:i:s', strtotime('+7 days'));
                
                $stmt = $pdo->prepare("
                    INSERT INTO parent_remember_tokens (parent_id, token_hash, ip_address, user_agent, expires_at)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$parent['id'], $token_hash, $ip_address, $user_agent, $expires_at]);
                
                setcookie('remember_parent', $token, time() + (7 * 24 * 60 * 60), '/', '', false, true);
            }
            
            echo json_encode([
                'success' => true,
                'redirect' => 'my_children.php',
                'first_time' => false,
                'message' => 'Login successful!'
            ]);
            exit;
            
        } else {
            // LOGIN FAILED - Incorrect PIN
            
            // Increment failed attempts
            $stmt = $pdo->prepare("
                UPDATE parents 
                SET failed_attempts = failed_attempts + 1, last_failed_attempt = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$parent['id']]);
            
            $attempts_remaining = $MAX_ATTEMPTS - ($parent['failed_attempts'] + 1);
            
            // Log failure
            $stmt = $pdo->prepare("
                INSERT INTO parent_login_attempts (whatsapp_number, status, ip_address, user_agent, failure_reason)
                VALUES (?, 'failed', ?, ?, 'Invalid PIN')
            ");
            $stmt->execute([$whatsapp, $ip_address, $user_agent]);
            
            echo json_encode([
                'success' => false,
                'message' => 'Invalid access code.',
                'attempts_remaining' => max(0, $attempts_remaining)
            ]);
            exit;
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
        exit;
    }
}

// If we get here, show the login form
require_once 'OnAllPage.php';

$pageTitleKey = 'diamond_paytuition';
$activePage   = 'pay';
$pageCss      = 'CssFiles/PageAccess.css';

ob_start();

// Set language
$lang = isset($_SESSION['language']) ? $_SESSION['language'] : 'en';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('page_title'); ?></title>
</head>
<body>
    <div class="container">
        <div class="content-wrapper">
            <!-- Header -->
            <div class="header">
                <div class="icon-wrapper">
                    <svg class="icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
                <h1><?php echo t('main_title'); ?></h1>
                <p class="subtitle"><?php echo t('subtitle'); ?></p>
            </div>

            <!-- Main Access Container -->
            <div class="access-container">
                <form id="accessForm">
                    <!-- WhatsApp Number Input -->
                    <div class="form-group">
                        <label>
                            <?php echo t('whatsapp_label'); ?> 
                            <span class="required"><?php echo t('required'); ?></span>
                        </label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <input 
                                type="tel" 
                                id="whatsappNumber" 
                                name="whatsapp_number"
                                placeholder="<?php echo t('whatsapp_placeholder'); ?>"
                                required
                            >
                        </div>
                    </div>

                    <!-- Access Code Input -->
                    <div class="form-group">
                        <label>
                            <?php echo t('access_code_label'); ?> 
                            <span class="required"><?php echo t('required'); ?></span>
                        </label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input 
                                type="text" 
                                id="accessCode" 
                                name="access_code"
                                placeholder="<?php echo t('access_code_placeholder'); ?>"
                                maxlength="6"
                                class="code-input"
                                required
                            >
                        </div>
                        
                        <!-- Real-time validation feedback -->
                        <div class="validation-feedback" id="validationFeedback" style="display: none;">
                            <div class="validation-item" id="validLength">
                                <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                                <span><?php echo t('length_label'); ?>: <span id="lengthCount">0</span>/6</span>
                            </div>
                            <div class="validation-item" id="validLetters">
                                <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                                <span><?php echo t('letters_label'); ?>: <span id="letterCount">0</span> (<?php echo t('min_letters'); ?>)</span>
                            </div>
                            <div class="validation-item" id="validNumbers">
                                <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                                <span><?php echo t('numbers_label'); ?>: <span id="numberCount">0</span> (<?php echo t('min_numbers'); ?>)</span>
                            </div>
                            <div class="validation-item" id="validChars">
                                <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                                <span><?php echo t('only_letters_numbers'); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Error Message -->
                    <div class="error-message" id="errorMessage" style="display: none;"></div>

                    <!-- Access Code Rules -->
                    <div class="info-box">
                        <h4><?php echo t('code_format_title'); ?></h4>
                        <ul>
                            <li>✓ <?php echo t('code_rule_1'); ?></li>
                            <li>✓ <?php echo t('code_rule_2'); ?></li>
                            <li>✓ <?php echo t('code_rule_3'); ?></li>
                            <li>✓ <?php echo t('code_rule_4'); ?></li>
                        </ul>
                    </div>

                    <!-- Remember Device Checkbox -->
                    <div class="checkbox-wrapper">
                        <label class="checkbox-label">
                            <input type="checkbox" id="rememberDevice" name="remember_device">
                            <span class="checkmark"></span>
                            <span class="checkbox-text"><?php echo t('remember_device'); ?></span>
                        </label>
                    </div>

                    <!-- Continue Button - PINK -->
                    <button type="submit" class="btn-continue" id="continueBtn">
                        <?php echo t('continue_btn'); ?>
                    </button>
                </form>
            </div>

            <!-- Bottom Links -->
            <div class="bottom-links">
                <a href="forgot_access_code.php" class="link-primary">
                    <svg class="link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <?php echo t('forgot_code'); ?>
                </a>
                
                <div class="links-divider">
                    <a href="contact.php" class="link-secondary">
                        <?php echo t('contact_edulion'); ?>
                    </a>
                </div>
            </div>

            <!-- Security Notice -->
            <div class="security-notice">
                <svg class="security-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <p><?php echo t('security_notice'); ?></p>
            </div>

            <!-- Info Text -->
            <div class="info-text">
                <p><?php echo t('first_time_info'); ?></p>
            </div>
        </div>
    </div>

    <script>
        const accessCodeInput = document.getElementById('accessCode');
        const validationFeedback = document.getElementById('validationFeedback');
        const errorMessage = document.getElementById('errorMessage');

        accessCodeInput.addEventListener('input', function(e) {
            let value = e.target.value.toUpperCase();
            e.target.value = value;

            if (value.length > 0) {
                validationFeedback.style.display = 'block';
                validateAccessCode(value);
            } else {
                validationFeedback.style.display = 'none';
            }
        });

        function validateAccessCode(code) {
            // Length validation (6 characters)
            const lengthValid = code.length === 6;
            document.getElementById('lengthCount').textContent = code.length;
            updateValidationItem('validLength', lengthValid);

            // Letter count validation (exactly 3 letters)
            const letterCount = (code.match(/[A-Z]/g) || []).length;
            const lettersValid = letterCount === 3;
            document.getElementById('letterCount').textContent = letterCount;
            updateValidationItem('validLetters', lettersValid);

            // Number count validation (exactly 3 numbers)
            const numberCount = (code.match(/[0-9]/g) || []).length;
            const numbersValid = numberCount === 3;
            document.getElementById('numberCount').textContent = numberCount;
            updateValidationItem('validNumbers', numbersValid);

            // Character validation (only letters and numbers)
            const charsValid = /^[A-Z0-9]*$/.test(code);
            updateValidationItem('validChars', charsValid);

            return lengthValid && lettersValid && numbersValid && charsValid;
        }

        function updateValidationItem(itemId, isValid) {
            const item = document.getElementById(itemId);
            if (isValid) {
                item.classList.add('valid');
                item.classList.remove('invalid');
            } else {
                item.classList.add('invalid');
                item.classList.remove('valid');
            }
        }

        // Form submission
        document.getElementById('accessForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const whatsapp = document.getElementById('whatsappNumber').value.trim();
            const accessCode = document.getElementById('accessCode').value.trim();
            const remember = document.getElementById('rememberDevice').checked;

            // Clear previous errors
            errorMessage.style.display = 'none';

            // Validate
            if (!whatsapp) {
                showError('<?php echo t('error_whatsapp_empty'); ?>');
                return;
            }

            if (!accessCode) {
                showError('<?php echo t('error_code_empty'); ?>');
                return;
            }

            if (!validateAccessCode(accessCode)) {
                showError('<?php echo t('error_code_format'); ?>');
                return;
            }

            // Disable button
            const btn = document.getElementById('continueBtn');
            btn.disabled = true;
            btn.textContent = 'Loading...';

            // Submit to backend
            try {
                const formData = new FormData();
                formData.append('action', 'login');
                formData.append('whatsapp_number', whatsapp);
                formData.append('access_code', accessCode);
                if (remember) formData.append('remember_device', '1');

                const response = await fetch('parent_access.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    // Redirect to appropriate page
                    window.location.href = data.redirect;
                } else {
                    let msg = data.message;
                    if (data.attempts_remaining !== undefined && data.attempts_remaining !== null) {
                        msg += ' (' + data.attempts_remaining + ' attempts remaining)';
                    }
                    showError(msg);
                    btn.disabled = false;
                    btn.textContent = '<?php echo t('continue_btn'); ?>';
                }
            } catch (error) {
                showError('An error occurred. Please try again.');
                btn.disabled = false;
                btn.textContent = '<?php echo t('continue_btn'); ?>';
            }
        });

        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
            errorMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    </script>
</body>
</html>

<?php
$pageContent = ob_get_clean();
include 'PageSetUp.php';
?>