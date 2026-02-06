<?php
$pageTitleKey = 'diamond_Portal';
$pageTitle    = "Portal";
$activePage   = 'Portal';

// IMPORTANT: absolute path so it works from any folder
$pageCss      = "/Edulion/CssFiles/About.css";

require_once __DIR__ . "/OnAllPage.php";

ob_start();
?><!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('login.page_title'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="LoginStudent.css">
</head>
<body>
    <?php
    // Include translations
    require_once 'Translations.php';
    ?>

    <div class="login-container">
        <!-- Logo Section -->
        <div class="logo-section">
            <div class="logo">🎓</div>
            <div class="logo-text"><?php echo __('login.app_name'); ?></div>
            <div class="logo-subtitle"><?php echo __('login.app_subtitle'); ?></div>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <!-- Login Form -->
            <div id="loginForm">
                <div class="login-header">
                    <h1 class="login-title"><?php echo __('login.title'); ?></h1>
                    <p class="login-subtitle"><?php echo __('login.subtitle'); ?></p>
                </div>

                <!-- Attempts Warning -->
                <div class="attempts-warning" id="attemptsWarning">
                    <div class="attempts-warning-title">
                        ⚠️ <?php echo __('login.warning.title'); ?>
                    </div>
                    <div class="attempts-warning-text">
                        <span id="attemptsText"></span> <?php echo __('login.warning.text'); ?>
                    </div>
                </div>

                <form id="loginFormElement" method="POST" action="login-process.php">
                    <!-- Matricule -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo __('login.matricule.label'); ?> <span class="form-label-required">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-input" 
                            id="matricule"
                            name="matricule"
                            placeholder="<?php echo __('login.matricule.placeholder'); ?>"
                            required>
                        <div class="form-help">
                            <span class="form-help-icon">💡</span>
                            <span><?php echo __('login.matricule.help'); ?></span>
                        </div>
                        <div class="error-message" id="matriculeError">
                            <?php echo __('login.matricule.error'); ?>
                        </div>
                    </div>

                    <!-- PIN -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo __('login.pin.label'); ?> <span class="form-label-required">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-input" 
                            id="pin"
                            name="pin"
                            placeholder="<?php echo __('login.pin.placeholder'); ?>"
                            maxlength="6"
                            required
                            autocomplete="off">
                        <div class="form-help">
                            <span class="form-help-icon">🔒</span>
                            <span><?php echo __('login.pin.help'); ?></span>
                        </div>
                        <div class="pin-format-info">
                            <div class="pin-format-title">
                                📌 <?php echo __('login.pin.format_title'); ?>
                            </div>

                            <div class="pin-examples">
                                <div class="pin-example valid">✓ <?php echo __('login.pin.example1'); ?></div>
                                <div class="pin-example valid">✓ <?php echo __('login.pin.example2'); ?></div>
                                <div class="pin-example invalid">✗ <?php echo __('login.pin.invalid1'); ?></div>
                                <div class="pin-example invalid">✗ <?php echo __('login.pin.invalid2'); ?></div>
                            </div>

                            <div class="pin-strength-checklist">
                                <div class="checklist-title">✅ <?php echo __('login.pin.checklist_title'); ?></div>
                                <div class="checklist-item">
                                    <span class="checklist-icon">•</span>
                                    <span><?php echo __('login.pin.rule1'); ?></span>
                                </div>
                                <div class="checklist-item">
                                    <span class="checklist-icon">•</span>
                                    <span><?php echo __('login.pin.rule2'); ?></span>
                                </div>
                                <div class="checklist-item">
                                    <span class="checklist-icon">•</span>
                                    <span><?php echo __('login.pin.rule3'); ?></span>
                                </div>
                                <div class="checklist-item">
                                    <span class="checklist-icon">•</span>
                                    <span><?php echo __('login.pin.rule4'); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="error-message" id="pinError">
                            <?php echo __('login.pin.error'); ?>
                        </div>
                    </div>

                    <!-- School Code -->
                    <div class="form-group">
                        <label class="form-label">
                            <?php echo __('login.school_code.label'); ?> <span class="form-label-required">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-input" 
                            id="schoolCode"
                            name="schoolCode"
                            placeholder="<?php echo __('login.school_code.placeholder'); ?>"
                            maxlength="4"
                            required>
                        <div class="form-help">
                            <span class="form-help-icon">🏫</span>
                            <span><?php echo __('login.school_code.help'); ?></span>
                        </div>
                        <div class="error-message" id="schoolCodeError">
                            <?php echo __('login.school_code.error'); ?>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <?php echo __('login.submit'); ?>
                    </button>
                </form>

                <!-- Divider -->
                <div class="divider">
                    <span class="divider-text"><?php echo __('login.help.need_help'); ?></span>
                </div>

                <!-- Help Links -->
                <div class="help-links">
                    <a href="#" class="help-link" onclick="showResetPassword(); return false;">
                        <div class="help-icon">🔑</div>
                        <div class="help-content">
                            <div class="help-title"><?php echo __('login.help.reset_pin.title'); ?></div>
                            <div class="help-subtitle"><?php echo __('login.help.reset_pin.subtitle'); ?></div>
                        </div>
                        <div class="help-arrow">→</div>
                    </a>
                    <a href="#" class="help-link" onclick="showContactSchool(); return false;">
                        <div class="help-icon">🏫</div>
                        <div class="help-content">
                            <div class="help-title"><?php echo __('login.help.contact_school.title'); ?></div>
                            <div class="help-subtitle"><?php echo __('login.help.contact_school.subtitle'); ?></div>
                        </div>
                        <div class="help-arrow">→</div>
                    </a>
                    <a href="#" class="help-link" onclick="showContactEduLion(); return false;">
                        <div class="help-icon">💬</div>
                        <div class="help-content">
                            <div class="help-title"><?php echo __('login.help.contact_it.title'); ?></div>
                            <div class="help-subtitle"><?php echo __('login.help.contact_it.subtitle'); ?></div>
                        </div>
                        <div class="help-arrow">→</div>
                    </a>
                </div>
            </div>

            <!-- Locked Account Screen -->
            <div class="locked-screen" id="lockedScreen">
                <div class="locked-icon">🔒</div>
                <h2 class="locked-title"><?php echo __('login.locked.title'); ?></h2>
                <p class="locked-text">
                    <?php echo __('login.locked.text'); ?>
                </p>
                <div class="help-links">
                    <a href="#" class="help-link" onclick="showContactSchool(); return false;">
                        <div class="help-icon">🏫</div>
                        <div class="help-content">
                            <div class="help-title"><?php echo __('login.help.contact_school.title'); ?></div>
                            <div class="help-subtitle"><?php echo __('login.locked.contact_subtitle'); ?></div>
                        </div>
                        <div class="help-arrow">→</div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <?php echo __('login.footer.copyright'); ?> - <a href="#"><?php echo __('login.footer.privacy'); ?></a>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div class="modal" id="resetPasswordModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon blue">🔑</div>
                <h2 class="modal-title"><?php echo __('login.modal.reset.title'); ?></h2>
            </div>
            <p class="modal-text">
                <?php echo __('login.modal.reset.text'); ?>
            </p>
            <div class="form-group">
                <label class="form-label"><?php echo __('login.matricule.label'); ?></label>
                <input type="text" class="form-input" id="resetMatricule" placeholder="<?php echo __('login.matricule.placeholder'); ?>">
            </div>
            <div class="form-group">
                <label class="form-label"><?php echo __('login.modal.reset.email'); ?></label>
                <input type="email" class="form-input" id="resetEmail" placeholder="amina.bennis@email.com">
            </div>
            <div class="modal-actions">
                <button class="modal-btn modal-btn-secondary" onclick="closeModal('resetPasswordModal')">
                    <?php echo __('login.modal.cancel'); ?>
                </button>
                <button class="modal-btn modal-btn-primary" onclick="resetPassword()">
                    <?php echo __('login.modal.reset.button'); ?>
                </button>
            </div>
        </div>
    </div>

    <!-- Contact School Modal -->
    <div class="modal" id="contactSchoolModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon pink">🏫</div>
                <h2 class="modal-title"><?php echo __('login.modal.school.title'); ?></h2>
            </div>
            <p class="modal-text">
                <?php echo __('login.modal.school.text'); ?>
            </p>
            <div class="contact-info">
                <div class="contact-item">
                    <span class="contact-label">📧 <?php echo __('login.modal.contact.email'); ?>:</span>
                    <span class="contact-value">admin@ecolemohammedv.ma</span>
                </div>
                <div class="contact-item">
                    <span class="contact-label">📞 <?php echo __('login.modal.contact.phone'); ?>:</span>
                    <span class="contact-value">+212 5XX XX XX XX</span>
                </div>
                <div class="contact-item">
                    <span class="contact-label">⏰ <?php echo __('login.modal.contact.hours'); ?>:</span>
                    <span class="contact-value"><?php echo __('login.modal.contact.schedule'); ?></span>
                </div>
            </div>
            <div class="modal-actions">
                <button class="modal-btn modal-btn-primary" onclick="closeModal('contactSchoolModal')" style="width: 100%;">
                    <?php echo __('login.modal.understood'); ?>
                </button>
            </div>
        </div>
    </div>

    <!-- Contact EduLion Modal -->
    <div class="modal" id="contactEduLionModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon gold">💬</div>
                <h2 class="modal-title"><?php echo __('login.modal.it.title'); ?></h2>
            </div>
            <p class="modal-text">
                <?php echo __('login.modal.it.text'); ?>
            </p>
            <div class="contact-info">
                <div class="contact-item">
                    <span class="contact-label">📧 <?php echo __('login.modal.contact.email'); ?>:</span>
                    <span class="contact-value">support@edulion.com</span>
                </div>
                <div class="contact-item">
                    <span class="contact-label">📞 <?php echo __('login.modal.contact.phone'); ?>:</span>
                    <span class="contact-value">+212 5XX XX XX XX</span>
                </div>
                <div class="contact-item">
                    <span class="contact-label">💬 <?php echo __('login.modal.contact.chat'); ?>:</span>
                    <span class="contact-value"><?php echo __('login.modal.contact.available_24_7'); ?></span>
                </div>
                <div class="contact-item">
                    <span class="contact-label">⏰ <?php echo __('login.modal.contact.support'); ?>:</span>
                    <span class="contact-value"><?php echo __('login.modal.contact.support_24_7'); ?></span>
                </div>
            </div>
            <div class="modal-actions">
                <button class="modal-btn modal-btn-primary" onclick="closeModal('contactEduLionModal')" style="width: 100%;">
                    <?php echo __('login.modal.understood'); ?>
                </button>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // State
        let failedAttempts = parseInt(sessionStorage.getItem('failedAttempts') || '0');
        const MAX_ATTEMPTS = 5;

        // Check if account is locked on page load
        window.addEventListener('DOMContentLoaded', function() {
            if (failedAttempts >= MAX_ATTEMPTS) {
                lockAccount();
            }
        });

        // Form validation
        document.getElementById('loginFormElement').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const matricule = document.getElementById('matricule').value;
            const pin = document.getElementById('pin').value;
            const schoolCode = document.getElementById('schoolCode').value;
            
            // Validate inputs
            let hasError = false;
            
            // Clear previous errors
            clearErrors();
            
            // Validate matricule
            if (!matricule.trim()) {
                showError('matricule', '<?php echo __('login.matricule.error'); ?>');
                hasError = true;
            }
            
            // Validate PIN (Letter-Number-Letter-Number-Letter-Number pattern)
            const pinRegex = /^[A-Za-z]\d[A-Za-z]\d[A-Za-z]\d$/;
            if (!pin.match(pinRegex)) {
                showError('pin', '<?php echo __('login.pin.error'); ?>');
                hasError = true;
            }
            
            // Validate school code (3-4 alphanumeric characters)
            const schoolCodeRegex = /^[A-Za-z0-9]{3,4}$/;
            if (!schoolCode.match(schoolCodeRegex)) {
                showError('schoolCode', '<?php echo __('login.school_code.error'); ?>');
                hasError = true;
            }
            
            if (hasError) {
                return;
            }
            
            // If validation passes, submit the form
            // In production, this would be an actual form submission
            this.submit();
            
            // For demo purposes, simulate failed login
            // Remove this in production
            // attemptLogin(matricule, pin, schoolCode);
        });

        function attemptLogin(matricule, pin, schoolCode) {
            // This is for DEMO only - remove in production
            failedAttempts++;
            sessionStorage.setItem('failedAttempts', failedAttempts.toString());
            
            if (failedAttempts >= MAX_ATTEMPTS) {
                lockAccount();
            } else {
                showAttemptsWarning();
                const remaining = MAX_ATTEMPTS - failedAttempts;
                const attemptsWord = remaining > 1 ? '<?php echo __('login.warning.attempts_plural'); ?>' : '<?php echo __('login.warning.attempts_singular'); ?>';
                showError('pin', `<?php echo __('login.error.incorrect'); ?> ${remaining} ${attemptsWord}`);
            }
        }

        function showAttemptsWarning() {
            const warning = document.getElementById('attemptsWarning');
            const attemptsText = document.getElementById('attemptsText');
            
            const remaining = MAX_ATTEMPTS - failedAttempts;
            const attemptsWord = remaining > 1 ? '<?php echo __('login.warning.attempts_plural'); ?>' : '<?php echo __('login.warning.attempts_singular'); ?>';
            attemptsText.textContent = `<?php echo __('login.warning.remaining'); ?> ${remaining} ${attemptsWord}`;
            warning.classList.add('show');
        }

        function lockAccount() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('lockedScreen').classList.add('show');
        }

        function showError(fieldId, message) {
            const input = document.getElementById(fieldId);
            const error = document.getElementById(fieldId + 'Error');
            
            input.classList.add('error');
            error.textContent = message;
            error.classList.add('show');
        }

        function clearErrors() {
            document.querySelectorAll('.form-input').forEach(input => {
                input.classList.remove('error');
            });
            document.querySelectorAll('.error-message').forEach(error => {
                error.classList.remove('show');
            });
        }

        // PIN input validation - enforce letter-number alternating pattern
        document.getElementById('pin').addEventListener('input', function(e) {
            let value = this.value.toUpperCase();
            let newValue = '';
            
            // Process each character
            for (let i = 0; i < value.length && i < 6; i++) {
                const char = value[i];
                const isEvenPosition = i % 2 === 0; // 0, 2, 4 should be letters
                
                if (isEvenPosition) {
                    // Position 0, 2, 4 should be letters
                    if (/[A-Z]/.test(char)) {
                        newValue += char;
                    }
                } else {
                    // Position 1, 3, 5 should be numbers
                    if (/\d/.test(char)) {
                        newValue += char;
                    }
                }
            }
            
            this.value = newValue;
            
            // Auto-validate if complete
            if (this.value.length === 6) {
                const pinRegex = /^[A-Z]\d[A-Z]\d[A-Z]\d$/;
                if (pinRegex.test(this.value)) {
                    this.classList.remove('error');
                    document.getElementById('pinError').classList.remove('show');
                }
            }
        });

        // School code input - convert to uppercase
        document.getElementById('schoolCode').addEventListener('input', function(e) {
            this.value = this.value.toUpperCase();
            
            // Auto-validate (3-4 alphanumeric characters)
            const schoolCodeRegex = /^[A-Z0-9]{3,4}$/;
            if (schoolCodeRegex.test(this.value)) {
                this.classList.remove('error');
                document.getElementById('schoolCodeError').classList.remove('show');
            }
        });

        // Modal functions
        function showResetPassword() {
            document.getElementById('resetPasswordModal').classList.add('active');
        }

        function showContactSchool() {
            document.getElementById('contactSchoolModal').classList.add('active');
        }

        function showContactEduLion() {
            document.getElementById('contactEduLionModal').classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        function resetPassword() {
            const matricule = document.getElementById('resetMatricule').value;
            const email = document.getElementById('resetEmail').value;
            
            if (!matricule || !email) {
                alert('<?php echo __('login.error.fill_all_fields'); ?>');
                return;
            }
            
            // In production, send AJAX request to reset PIN
            alert('<?php echo __('login.success.reset_sent'); ?>');
            closeModal('resetPasswordModal');
        }

        // Close modal on outside click
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.classList.remove('active');
                });
            }
        });
    </script>
</body>
</html>
<?php
$pageContent = ob_get_clean();
include __DIR__ . "/PageSetUp.php";