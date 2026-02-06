<?php
$pageTitleKey = 'diamond_Portal';
$pageTitle    = "Portal";
$activePage   = 'Portal';

// IMPORTANT: absolute path so it works from any folder
$pageCss      = "/Edulion/CssFiles/About.css";

require_once __DIR__ . "/OnAllPage.php";

ob_start();
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('page_title'); ?></title>
    <link rel="stylesheet" href="CssFiles/Login.css">
</head>

<body>
    <main class="auth">
        <section class="auth-card">

            <!-- LEFT: FORM -->
            <div class="auth-left">
                <!-- Brand -->
                <div class="brand">
                    <h1 class="brand-title"><?php echo t('brand_name'); ?></h1>
                    <p class="brand-sub"><?php echo t('brand_subtitle'); ?></p>
                </div>

                <!-- Title -->
                <p class="subtitle"><?php echo t('subtitle'); ?></p>

                <!-- Form -->
                <form class="form" id="loginForm" action="#" method="post" novalidate>
                    
                    <!-- Role Selection -->
                    <div class="field">
                        <label for="role"><?php echo t('role_label'); ?></label>
                        <div class="input-wrap">
                            <select id="role" name="role" required>
                                <option value=""><?php echo t('select_role'); ?></option>
                                <option value="school_admin"><?php echo t('role_school_admin'); ?></option>
                                <option value="teacher"><?php echo t('role_teacher'); ?></option>
                                <option value="staff"><?php echo t('role_staff'); ?></option>
                            </select>
                        </div>
                        <small class="error" id="roleError"></small>
                    </div>

                    <!-- WhatsApp Field (for School Admin & Teachers) -->
                    <div class="field" id="whatsappField" style="display: none;">
                        <label for="whatsapp"><?php echo t('whatsapp_label'); ?></label>
                        <div class="whatsapp-group">
                            <input 
                                type="text" 
                                id="whatsappPrefix" 
                                name="whatsappPrefix" 
                                class="whatsapp-prefix"
                                placeholder="+1234567"
                                readonly
                            >
                            <input 
                                type="tel" 
                                id="whatsappLast4" 
                                name="whatsappLast4" 
                                class="whatsapp-last4"
                                placeholder="<?php echo t('last_4_digits'); ?>" 
                                maxlength="4"
                                pattern="[0-9]{4}"
                            >
                        </div>
                        <small class="error" id="whatsappError"></small>
                    </div>

                    <!-- School Code Field (for School Admin only) -->
                    <div class="field" id="schoolCodeField" style="display: none;">
                        <label for="schoolCode"><?php echo t('school_code_label'); ?></label>
                        <div class="input-wrap">
                            <input 
                                type="text" 
                                id="schoolCode" 
                                name="schoolCode" 
                                placeholder="<?php echo t('school_code_placeholder'); ?>" 
                                autocomplete="organization"
                            >
                        </div>
                        <small class="error" id="schoolCodeError"></small>
                        <small class="helper-text"><?php echo t('school_code_helper'); ?></small>
                    </div>

                    <!-- Username Field (for all roles) -->
                    <div class="field" id="usernameField" style="display: none;">
                        <label for="username"><?php echo t('username_label'); ?></label>
                        <div class="input-wrap" id="usernameWrapper">
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                placeholder="<?php echo t('username_placeholder'); ?>" 
                                autocomplete="username"
                            >
                            <span class="email-suffix" id="emailSuffix" style="display: none;">@edulion.com</span>
                        </div>
                        <small class="error" id="usernameError"></small>
                    </div>

                    <!-- PIN Field (6 digits: 3 numbers + 3 letters mixed) -->
                    <div class="field" id="pinField" style="display: none;">
                        <label for="pin"><?php echo t('pin_label'); ?></label>
                        <div class="input-wrap">
                            <input 
                                type="password" 
                                id="pin" 
                                name="pin" 
                                placeholder="<?php echo t('pin_placeholder'); ?>" 
                                maxlength="6"
                                autocomplete="current-password"
                            >
                            <button 
                                type="button" 
                                class="toggle" 
                                id="togglePin" 
                                aria-label="<?php echo t('show_aria'); ?>"
                            >
                                <?php echo t('show_btn'); ?>
                            </button>
                        </div>
                        <small class="error" id="pinError"></small>
                        <small class="helper-text"><?php echo t('pin_helper'); ?></small>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="row" id="rememberRow" style="display: none;">
                        <label class="check">
                            <input type="checkbox" id="remember" name="remember">
                            <span><?php echo t('remember_me'); ?></span>
                        </label>
                        <a class="link" href="forgot_pin.php"><?php echo t('forgot_password'); ?></a>
                    </div>

                    <!-- Login Button -->
                    <button class="btn" type="submit" id="loginBtn" disabled>
                        <?php echo t('login_btn'); ?>
                    </button>

                    <!-- Teacher Register Link -->
                    <p class="bottom">
                        <a class="link" href="TeachersRegistration.php"><?php echo t('teacher_register'); ?></a>
                    </p>
                </form>

                <!-- Footer Note -->
                <p class="footer-note">
                    <?php echo t('footer_text'); ?> 
                    <a class="link" href="terms.php"><?php echo t('terms'); ?></a> 
                    <?php echo t('and'); ?> 
                    <a class="link" href="privacy.php"><?php echo t('privacy'); ?></a>.
                </p>
            </div>

            <!-- RIGHT: IMAGE -->
            <div class="auth-right" aria-hidden="true">
                <div class="image-overlay"></div>
                <img
                    src="Pictures/loginimage.png"
                    alt="<?php echo t('img_alt'); ?>"
                    class="hero-img"
                    loading="lazy"
                >
            </div>

        </section>
    </main>

    <script>
        // Translation for JavaScript
        const translations = {
            showBtn: "<?php echo t('show_btn'); ?>",
            hideBtn: "<?php echo t('hide_btn'); ?>",
            showAria: "<?php echo t('show_aria'); ?>",
            hideAria: "<?php echo t('hide_aria'); ?>",
            errorRoleRequired: "<?php echo t('error_role_required'); ?>",
            errorWhatsappRequired: "<?php echo t('error_whatsapp_required'); ?>",
            errorWhatsappInvalid: "<?php echo t('error_whatsapp_invalid'); ?>",
            errorSchoolCodeRequired: "<?php echo t('error_school_code_required'); ?>",
            errorUsernameRequired: "<?php echo t('error_username_required'); ?>",
            errorPinRequired: "<?php echo t('error_pin_required'); ?>",
            errorPinInvalid: "<?php echo t('error_pin_invalid'); ?>",
            validationSuccess: "<?php echo t('validation_success'); ?>"
        };

        // Elements
        const form = document.getElementById('loginForm');
        const roleSelect = document.getElementById('role');
        const whatsappField = document.getElementById('whatsappField');
        const whatsappPrefix = document.getElementById('whatsappPrefix');
        const whatsappLast4 = document.getElementById('whatsappLast4');
        const schoolCodeField = document.getElementById('schoolCodeField');
        const schoolCode = document.getElementById('schoolCode');
        const usernameField = document.getElementById('usernameField');
        const username = document.getElementById('username');
        const usernameWrapper = document.getElementById('usernameWrapper');
        const emailSuffix = document.getElementById('emailSuffix');
        const pinField = document.getElementById('pinField');
        const pin = document.getElementById('pin');
        const rememberRow = document.getElementById('rememberRow');
        const loginBtn = document.getElementById('loginBtn');
        const toggleBtn = document.getElementById('togglePin');

        // Error elements
        const roleError = document.getElementById('roleError');
        const whatsappError = document.getElementById('whatsappError');
        const schoolCodeError = document.getElementById('schoolCodeError');
        const usernameError = document.getElementById('usernameError');
        const pinError = document.getElementById('pinError');

        // Load saved data from localStorage
        function loadSavedData() {
            const savedRole = localStorage.getItem('loginRole');
            const savedSchoolCode = localStorage.getItem('schoolCode');
            const savedWhatsappPrefix = localStorage.getItem('whatsappPrefix');
            const savedUsername = localStorage.getItem('username');

            if (savedRole) {
                roleSelect.value = savedRole;
                updateFormFields();
            }
            if (savedSchoolCode) {
                schoolCode.value = savedSchoolCode;
            }
            if (savedWhatsappPrefix) {
                whatsappPrefix.value = savedWhatsappPrefix;
            }
            if (savedUsername && savedRole === 'staff') {
                username.value = savedUsername;
            }
        }

        // Save data to localStorage
        function saveData() {
            const remember = document.getElementById('remember').checked;
            
            if (remember) {
                localStorage.setItem('loginRole', roleSelect.value);
                
                if (roleSelect.value === 'school_admin') {
                    localStorage.setItem('schoolCode', schoolCode.value);
                    localStorage.setItem('whatsappPrefix', whatsappPrefix.value);
                } else if (roleSelect.value === 'teacher') {
                    localStorage.setItem('whatsappPrefix', whatsappPrefix.value);
                } else if (roleSelect.value === 'staff') {
                    localStorage.setItem('username', username.value);
                }
            }
        }

        // Update form fields based on role
        function updateFormFields() {
            const role = roleSelect.value;
            
            // Hide all fields first
            whatsappField.style.display = 'none';
            schoolCodeField.style.display = 'none';
            usernameField.style.display = 'none';
            pinField.style.display = 'none';
            rememberRow.style.display = 'none';
            emailSuffix.style.display = 'none';
            usernameWrapper.classList.remove('with-suffix');
            
            // Clear required attributes
            whatsappLast4.removeAttribute('required');
            schoolCode.removeAttribute('required');
            username.removeAttribute('required');
            pin.removeAttribute('required');

            loginBtn.disabled = !role;

            if (role === 'school_admin') {
                whatsappField.style.display = 'block';
                schoolCodeField.style.display = 'block';
                usernameField.style.display = 'block';
                pinField.style.display = 'block';
                rememberRow.style.display = 'flex';
                
                whatsappLast4.setAttribute('required', 'required');
                username.setAttribute('required', 'required');
                pin.setAttribute('required', 'required');
                
                username.placeholder = translations.usernamePlaceholder || 'Enter username';
                
            } else if (role === 'teacher') {
                whatsappField.style.display = 'block';
                usernameField.style.display = 'block';
                pinField.style.display = 'block';
                rememberRow.style.display = 'flex';
                
                whatsappLast4.setAttribute('required', 'required');
                username.setAttribute('required', 'required');
                pin.setAttribute('required', 'required');
                
                username.placeholder = translations.usernamePlaceholder || 'Enter username';
                
            } else if (role === 'staff') {
                usernameField.style.display = 'block';
                pinField.style.display = 'block';
                rememberRow.style.display = 'flex';
                
                username.setAttribute('required', 'required');
                pin.setAttribute('required', 'required');
                
                emailSuffix.style.display = 'inline';
                usernameWrapper.classList.add('with-suffix');
                username.placeholder = 'username';
            }
        }

        // Set error message
        function setError(element, message) {
            element.textContent = message;
        }

        // Clear errors
        function clearErrors() {
            setError(roleError, '');
            setError(whatsappError, '');
            setError(schoolCodeError, '');
            setError(usernameError, '');
            setError(pinError, '');
        }

        // Validate PIN (6 characters: mix of 3 numbers and 3 letters)
        function isValidPin(value) {
            if (value.length !== 6) return false;
            
            const numCount = (value.match(/[0-9]/g) || []).length;
            const letterCount = (value.match(/[A-Za-z]/g) || []).length;
            
            return numCount === 3 && letterCount === 3;
        }

        // Toggle PIN visibility
        toggleBtn.addEventListener('click', () => {
            const isPassword = pin.type === 'password';
            pin.type = isPassword ? 'text' : 'password';
            toggleBtn.textContent = isPassword ? translations.hideBtn : translations.showBtn;
            toggleBtn.setAttribute('aria-label', isPassword ? translations.hideAria : translations.showAria);
        });

        // Role change event
        roleSelect.addEventListener('change', () => {
            updateFormFields();
            clearErrors();
        });

        // Form submission
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            clearErrors();

            let isValid = true;
            const role = roleSelect.value;

            // Validate Role
            if (!role) {
                setError(roleError, translations.errorRoleRequired);
                isValid = false;
            }

            // Validate based on role
            if (role === 'school_admin') {
                // Validate WhatsApp last 4 digits
                if (!whatsappLast4.value.trim()) {
                    setError(whatsappError, translations.errorWhatsappRequired);
                    isValid = false;
                } else if (whatsappLast4.value.length !== 4 || !/^[0-9]{4}$/.test(whatsappLast4.value)) {
                    setError(whatsappError, translations.errorWhatsappInvalid);
                    isValid = false;
                }

                // School code is optional (can be saved)
                
                // Validate Username
                if (!username.value.trim()) {
                    setError(usernameError, translations.errorUsernameRequired);
                    isValid = false;
                }

            } else if (role === 'teacher') {
                // Validate WhatsApp last 4 digits
                if (!whatsappLast4.value.trim()) {
                    setError(whatsappError, translations.errorWhatsappRequired);
                    isValid = false;
                } else if (whatsappLast4.value.length !== 4 || !/^[0-9]{4}$/.test(whatsappLast4.value)) {
                    setError(whatsappError, translations.errorWhatsappInvalid);
                    isValid = false;
                }

                // Validate Username
                if (!username.value.trim()) {
                    setError(usernameError, translations.errorUsernameRequired);
                    isValid = false;
                }

            } else if (role === 'staff') {
                // Validate Username
                if (!username.value.trim()) {
                    setError(usernameError, translations.errorUsernameRequired);
                    isValid = false;
                }
            }

            // Validate PIN for all roles
            if (!pin.value.trim()) {
                setError(pinError, translations.errorPinRequired);
                isValid = false;
            } else if (!isValidPin(pin.value)) {
                setError(pinError, translations.errorPinInvalid);
                isValid = false;
            }

            if (isValid) {
                saveData();
                
                // TODO: Connect to PHP backend
                alert(translations.validationSuccess + '\nRole: ' + role);
                
                // Uncomment when backend is ready:
                // form.submit();
            }
        });

        // Format WhatsApp last 4 digits
        whatsappLast4.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });

        // Format PIN (alphanumeric only)
        pin.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
        });

        // Format username for staff (lowercase, no spaces)
        username.addEventListener('input', (e) => {
            if (roleSelect.value === 'staff') {
                e.target.value = e.target.value.toLowerCase().replace(/[^a-z0-9._-]/g, '');
            }
        });

        // Initialize form
        loadSavedData();
    </script>
</body>
</html>

<?php
$pageContent = ob_get_clean();
include __DIR__ . "/PageSetUp.php";