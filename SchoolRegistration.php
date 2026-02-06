<?php
$pageTitleKey = 'diamond_Register Your School';
$pageTitle    = "join";
$activePage   = 'join';

// IMPORTANT: absolute path so it works from any folder
$pageCss      = "/Edulion/CssFiles/SchoolRegistration.css";

require_once __DIR__ . "/OnAllPage.php";

ob_start();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('site_name'); ?> - <?php echo t('step_school_info'); ?></title>
    <link rel="stylesheet" href="registration-responsive.css">
    <style>
        /* All CSS is included in the external file registration-responsive.css */
        /* If you want to embed CSS here, copy the entire content from registration-responsive.css */
    </style>
</head>
<body>
    <!-- Header -->
   

    <!-- Progress Indicator -->
    <div class="progress-container">
        <div class="progress-steps">
            <div class="step active" data-step="1">
                <div class="step-circle">1</div>
                <div class="step-label"><?php echo t('step_school_info'); ?></div>
            </div>
            <div class="step-connector"></div>
            <div class="step" data-step="2">
                <div class="step-circle">2</div>
                <div class="step-label"><?php echo t('step_admin_account'); ?></div>
            </div>
            <div class="step-connector"></div>
            <div class="step" data-step="3">
                <div class="step-circle">3</div>
                <div class="step-label"><?php echo t('step_academic_year'); ?></div>
            </div>
            <div class="step-connector"></div>
            <div class="step" data-step="4">
                <div class="step-circle">4</div>
                <div class="step-label"><?php echo t('step_subscription'); ?></div>
            </div>
            <div class="step-connector"></div>
            <div class="step" data-step="5">
                <div class="step-circle">5</div>
                <div class="step-label"><?php echo t('step_review'); ?></div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="content-container">
            
            <!-- STEP 1: SCHOOL INFORMATION -->
            <section class="form-section active" id="step1">
                <div class="section-header">
                    <h2><?php echo t('school_basic_info'); ?></h2>
                    <p class="section-description"><?php echo t('school_info_desc'); ?></p>
                </div>

                <div class="info-alert">
                    <span class="alert-icon">ℹ️</span>
                    <span><?php echo t('no_payment_alert'); ?></span>
                </div>

                <form class="registration-form" id="form1">
                    <div class="form-group">
                        <label for="schoolName"><?php echo t('school_official_name'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <input type="text" id="schoolName" name="schoolName" placeholder="<?php echo t('example_school_name'); ?>" required>
                        <span class="field-hint"><?php echo t('hint_official_name'); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="schoolLocation"><?php echo t('location'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <input type="text" id="schoolLocation" name="schoolLocation" placeholder="<?php echo t('example_location'); ?>" required>
                        <span class="field-hint"><?php echo t('hint_location'); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="schoolWhatsApp"><?php echo t('main_whatsapp'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <input type="tel" id="schoolWhatsApp" name="schoolWhatsApp" placeholder="<?php echo t('example_whatsapp'); ?>" required>
                        <span class="field-hint"><?php echo t('hint_whatsapp_main'); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="schoolEmail"><?php echo t('email_optional'); ?></label>
                        <input type="email" id="schoolEmail" name="schoolEmail" placeholder="<?php echo t('example_email'); ?>">
                        <span class="field-hint"><?php echo t('hint_email'); ?></span>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                            <?php echo t('next_admin_account'); ?>
                            <span class="btn-arrow">→</span>
                        </button>
                    </div>
                </form>
            </section>

            <!-- STEP 2: ADMIN ACCOUNT -->
            <section class="form-section" id="step2">
                <div class="section-header">
                    <h2><?php echo t('create_admin_account'); ?></h2>
                    <p class="section-description"><?php echo t('admin_account_desc'); ?></p>
                </div>

                <div class="warning-alert">
                    <span class="alert-icon">⚠️</span>
                    <span><?php echo t('warning_limited_access'); ?></span>
                </div>

                <form class="registration-form" id="form2">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="adminFirstName"><?php echo t('first_name'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                            <input type="text" id="adminFirstName" name="adminFirstName" placeholder="<?php echo t('example_first_name'); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="adminLastName"><?php echo t('last_name'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                            <input type="text" id="adminLastName" name="adminLastName" placeholder="<?php echo t('example_last_name'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="adminGender"><?php echo t('gender'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <select id="adminGender" name="adminGender" required>
                            <option value=""><?php echo t('select_option'); ?></option>
                            <option value="male"><?php echo t('male'); ?></option>
                            <option value="female"><?php echo t('female'); ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="adminRole"><?php echo t('role_in_school'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <select id="adminRole" name="adminRole" required>
                            <option value=""><?php echo t('select_option'); ?></option>
                            <option value="director"><?php echo t('director'); ?></option>
                            <option value="principal"><?php echo t('principal'); ?></option>
                            <option value="admin"><?php echo t('administrator'); ?></option>
                            <option value="founder"><?php echo t('founder'); ?></option>
                            <option value="other"><?php echo t('other'); ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="adminWhatsApp"><?php echo t('personal_whatsapp'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <input type="tel" id="adminWhatsApp" name="adminWhatsApp" placeholder="<?php echo t('example_whatsapp'); ?>" required>
                        <span class="field-hint"><?php echo t('hint_whatsapp_personal'); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="adminAccessCode"><?php echo t('secure_access_code'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <input type="password" id="adminAccessCode" name="adminAccessCode" placeholder="<?php echo t('min_characters'); ?>" required>
                        <span class="field-hint"><?php echo t('hint_access_code'); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="adminAccessCodeConfirm"><?php echo t('confirm_access_code'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <input type="password" id="adminAccessCodeConfirm" name="adminAccessCodeConfirm" placeholder="<?php echo t('retype_code'); ?>" required>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="previousStep(1)">
                            <span class="btn-arrow">←</span>
                            <?php echo t('back'); ?>
                        </button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                            <?php echo t('next_academic_year'); ?>
                            <span class="btn-arrow">→</span>
                        </button>
                    </div>
                </form>
            </section>

            <!-- STEP 3: ACADEMIC YEAR -->
            <section class="form-section" id="step3">
                <div class="section-header">
                    <h2><?php echo t('academic_year_setup'); ?></h2>
                    <p class="section-description"><?php echo t('academic_year_desc'); ?></p>
                </div>

                <div class="info-alert">
                    <span class="alert-icon">ℹ️</span>
                    <span><?php echo t('info_year_setup'); ?></span>
                </div>

                <form class="registration-form" id="form3">
                    <div class="form-group">
                        <label for="academicYearName"><?php echo t('academic_year_name'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                        <input type="text" id="academicYearName" name="academicYearName" placeholder="<?php echo t('example_year'); ?>" required>
                        <span class="field-hint"><?php echo t('hint_year_format'); ?></span>
                    </div>

                    <div class="form-group-header">
                        <h3><?php echo t('active_class_period'); ?></h3>
                        <p><?php echo t('active_class_desc'); ?></p>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="classStartMonth"><?php echo t('start_month'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                            <select id="classStartMonth" name="classStartMonth" required>
                                <option value=""><?php echo t('select_option'); ?></option>
                                <?php
                                $months = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];
                                for ($i = 1; $i <= 12; $i++) {
                                    $monthValue = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    $selected = ($i === 9) ? 'selected' : '';
                                    echo "<option value='$monthValue' $selected>" . t($months[$i-1]) . "</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="classEndMonth"><?php echo t('end_month'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                            <select id="classEndMonth" name="classEndMonth" required>
                                <option value=""><?php echo t('select_option'); ?></option>
                                <?php
                                for ($i = 1; $i <= 12; $i++) {
                                    $monthValue = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    $selected = ($i === 5) ? 'selected' : '';
                                    echo "<option value='$monthValue' $selected>" . t($months[$i-1]) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group-header">
                        <h3><?php echo t('edulion_active_period'); ?></h3>
                        <p><?php echo t('edulion_period_desc'); ?></p>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="edulionStartMonth"><?php echo t('start_month'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                            <select id="edulionStartMonth" name="edulionStartMonth" required>
                                <option value=""><?php echo t('select_option'); ?></option>
                                <?php
                                for ($i = 1; $i <= 12; $i++) {
                                    $monthValue = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    $selected = ($i === 8) ? 'selected' : '';
                                    echo "<option value='$monthValue' $selected>" . t($months[$i-1]) . "</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edulionEndMonth"><?php echo t('end_month'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                            <select id="edulionEndMonth" name="edulionEndMonth" required>
                                <option value=""><?php echo t('select_option'); ?></option>
                                <?php
                                for ($i = 1; $i <= 12; $i++) {
                                    $monthValue = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    $selected = ($i === 6) ? 'selected' : '';
                                    echo "<option value='$monthValue' $selected>" . t($months[$i-1]) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="info-box">
                        <strong><?php echo t('why_this_setup'); ?></strong>
                        <p><?php echo t('setup_reason'); ?></p>
                        <ul>
                            <li><?php echo t('reason_early_payments'); ?></li>
                            <li><?php echo t('reason_prepare_classes'); ?></li>
                            <li><?php echo t('reason_proper_closure'); ?></li>
                        </ul>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="previousStep(2)">
                            <span class="btn-arrow">←</span>
                            <?php echo t('back'); ?>
                        </button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(4)">
                            <?php echo t('next_subscription'); ?>
                            <span class="btn-arrow">→</span>
                        </button>
                    </div>
                </form>
            </section>

            <!-- STEP 4: SUBSCRIPTION -->
            <section class="form-section" id="step4">
                <div class="section-header">
                    <h2><?php echo t('choose_subscription'); ?></h2>
                    <p class="section-description"><?php echo t('subscription_desc'); ?></p>
                </div>

                <div class="recommendation-alert">
                    <span class="alert-icon">💡</span>
                    <div>
                        <strong><?php echo t('recommendation_title'); ?></strong>
                        <p><?php echo t('recommendation_text'); ?></p>
                    </div>
                </div>

                <div class="subscription-plans">
                    <!-- Basic Plan -->
                    <div class="plan-card-mini basic" onclick="selectPlanInRegistration('basic')">
                        <div class="plan-badge"><?php echo t('basic_plan'); ?></div>
                        <div class="plan-price-mini">20 000 <?php echo t('fcfa'); ?><span><?php echo t('per_month'); ?></span></div>
                        <p class="plan-desc-mini"><?php echo t('basic_desc'); ?></p>
                        <ul class="plan-features-mini">
                            <li>✓ <?php echo t('payment_management'); ?></li>
                            <li>✓ <?php echo t('student_parent_info'); ?></li>
                            <li>✗ <?php echo t('no_teachers'); ?></li>
                            <li>✗ <?php echo t('no_announcements'); ?></li>
                        </ul>
                        <button class="select-plan-btn" type="button"><?php echo t('select_basic'); ?></button>
                    </div>

                    <!-- Standard Plan -->
                    <div class="plan-card-mini standard" onclick="selectPlanInRegistration('standard')">
                        <div class="plan-badge popular"><?php echo t('standard_plan'); ?></div>
                        <div class="plan-price-mini">40 000 <?php echo t('fcfa'); ?><span><?php echo t('per_month'); ?></span></div>
                        <p class="plan-desc-mini"><?php echo t('standard_desc'); ?></p>
                        <ul class="plan-features-mini">
                            <li>✓ <?php echo t('all_basic_features'); ?></li>
                            <li>✓ <?php echo t('teacher_registration'); ?></li>
                            <li>✓ <?php echo t('staff_accounts'); ?></li>
                            <li>✓ <?php echo t('internal_announcements'); ?></li>
                        </ul>
                        <button class="select-plan-btn" type="button"><?php echo t('select_standard'); ?></button>
                    </div>

                    <!-- Premium Plan -->
                    <div class="plan-card-mini premium" onclick="selectPlanInRegistration('premium')">
                        <div class="plan-badge"><?php echo t('premium_plan'); ?></div>
                        <div class="plan-price-mini">60 000 <?php echo t('fcfa'); ?><span><?php echo t('per_month'); ?></span></div>
                        <p class="plan-desc-mini"><?php echo t('premium_desc'); ?></p>
                        <ul class="plan-features-mini">
                            <li>✓ <?php echo t('all_standard_features'); ?></li>
                            <li>✓ <?php echo t('whatsapp_sms_auto'); ?></li>
                            <li>✓ <?php echo t('attendance_system'); ?></li>
                            <li>✓ <?php echo t('advanced_reports'); ?></li>
                        </ul>
                        <button class="select-plan-btn" type="button"><?php echo t('select_premium'); ?></button>
                    </div>
                </div>

                <div class="selected-plan-display" id="selectedPlanDisplay">
                    <div class="selected-icon">✓</div>
                    <div class="selected-text">
                        <strong><?php echo t('selected_plan'); ?></strong>
                        <span id="selectedPlanName"></span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="previousStep(3)">
                        <span class="btn-arrow">←</span>
                        <?php echo t('back'); ?>
                    </button>
                    <button type="button" class="btn btn-primary" id="continueToReview" onclick="nextStep(5)" disabled>
                        <?php echo t('next_review'); ?>
                        <span class="btn-arrow">→</span>
                    </button>
                </div>
            </section>

            <!-- STEP 5: REVIEW -->
            <section class="form-section" id="step5">
                <div class="section-header">
                    <h2><?php echo t('review_submission'); ?></h2>
                    <p class="section-description"><?php echo t('review_desc'); ?></p>
                </div>

                <div class="review-container">
                    <div class="review-section">
                        <h3>📚 <?php echo t('school_information'); ?></h3>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('name'); ?></span>
                            <span class="review-value" id="reviewSchoolName">-</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('location'); ?></span>
                            <span class="review-value" id="reviewSchoolLocation">-</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('whatsapp'); ?></span>
                            <span class="review-value" id="reviewSchoolWhatsApp">-</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('email'); ?></span>
                            <span class="review-value" id="reviewSchoolEmail">-</span>
                        </div>
                        <button class="edit-btn" onclick="goToStep(1)" type="button"><?php echo t('edit'); ?></button>
                    </div>

                    <div class="review-section">
                        <h3>👤 <?php echo t('admin_account'); ?></h3>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('full_name'); ?></span>
                            <span class="review-value" id="reviewAdminName">-</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('role'); ?></span>
                            <span class="review-value" id="reviewAdminRole">-</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('whatsapp'); ?></span>
                            <span class="review-value" id="reviewAdminWhatsApp">-</span>
                        </div>
                        <button class="edit-btn" onclick="goToStep(2)" type="button"><?php echo t('edit'); ?></button>
                    </div>

                    <div class="review-section">
                        <h3>📅 <?php echo t('academic_year'); ?></h3>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('year'); ?></span>
                            <span class="review-value" id="reviewAcademicYear">-</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('class_period'); ?></span>
                            <span class="review-value" id="reviewClassPeriod">-</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('edulion_period'); ?></span>
                            <span class="review-value" id="reviewEdulionPeriod">-</span>
                        </div>
                        <button class="edit-btn" onclick="goToStep(3)" type="button"><?php echo t('edit'); ?></button>
                    </div>

                    <div class="review-section">
                        <h3>💳 <?php echo t('subscription_plan'); ?></h3>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('chosen_plan'); ?></span>
                            <span class="review-value" id="reviewPlan">-</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label"><?php echo t('monthly_price'); ?></span>
                            <span class="review-value" id="reviewPrice">-</span>
                        </div>
                        <button class="edit-btn" onclick="goToStep(4)" type="button"><?php echo t('edit'); ?></button>
                    </div>
                </div>

                <div class="next-steps-info">
                    <h3>🔍 <?php echo t('next_steps'); ?></h3>
                    <ol>
                        <li><strong><?php echo t('step_it_review'); ?></strong> <?php echo t('step_it_review_desc'); ?></li>
                        <li><strong><?php echo t('step_approval'); ?></strong> <?php echo t('step_approval_desc'); ?></li>
                        <li><strong><?php echo t('step_proof'); ?></strong> <?php echo t('step_proof_desc'); ?></li>
                        <li><strong><?php echo t('step_activation'); ?></strong> <?php echo t('step_activation_desc'); ?></li>
                    </ol>
                </div>

                <div class="terms-checkbox">
                    <input type="checkbox" id="acceptTerms" name="acceptTerms">
                    <label for="acceptTerms"><?php echo t('accept_terms'); ?> <a href="#terms"><?php echo t('terms_of_use'); ?></a> <?php echo t('and'); ?> <a href="#privacy"><?php echo t('privacy_policy'); ?></a> <?php echo t('of_edulion'); ?></label>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="previousStep(4)">
                        <span class="btn-arrow">←</span>
                        <?php echo t('back'); ?>
                    </button>
                    <button type="button" class="btn btn-success" onclick="submitRegistration()">
                        <?php echo t('submit_registration'); ?>
                        <span class="btn-arrow">✓</span>
                    </button>
                </div>
            </section>

        </div>
    </main>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content success-modal">
            <div class="success-animation">
                <div class="success-checkmark">✓</div>
            </div>
            <h2><?php echo t('registration_success'); ?></h2>
            <p><?php echo t('request_sent'); ?></p>
            <div class="success-info">
                <p><strong><?php echo t('current_status'); ?></strong> <?php echo t('pending_approval'); ?></p>
                <p><?php echo t('whatsapp_notification'); ?></p>
            </div>
            <button class="btn btn-primary" onclick="closeSuccessModal()"><?php echo t('understood'); ?></button>
        </div>
    </div>

    <script>
        // Registration Flow JavaScript - All embedded
        
        // Global state
        let currentStep = 1;
        let selectedPlan = null;
        let formData = {
            school: {},
            admin: {},
            academicYear: {},
            subscription: {}
        };

        // Translation texts from PHP
        const translations = {
            planNames: {
                'basic': '<?php echo t("basic_plan"); ?>',
                'standard': '<?php echo t("standard_plan"); ?>',
                'premium': '<?php echo t("premium_plan"); ?>'
            },
            roleNames: {
                'director': '<?php echo t("director"); ?>',
                'principal': '<?php echo t("principal"); ?>',
                'admin': '<?php echo t("administrator"); ?>',
                'founder': '<?php echo t("founder"); ?>',
                'other': '<?php echo t("other"); ?>'
            },
            monthNames: {},
            fcfa: '<?php echo t("fcfa"); ?>',
            perMonth: '<?php echo t("per_month"); ?>',
            notProvided: '<?php echo t("not_provided"); ?>'
        };

        // Populate month names
        document.addEventListener('DOMContentLoaded', function() {
            const monthSelect = document.getElementById('classStartMonth');
            if (monthSelect) {
                const options = monthSelect.querySelectorAll('option');
                options.forEach(option => {
                    if (option.value) {
                        translations.monthNames[option.value] = option.textContent;
                    }
                });
            }
            
            initializeForm();
        });

        function initializeForm() {
            currentStep = 1;
            updateProgressBar();
            addFormListeners();
        }

        function nextStep(step) {
            if (!validateStep(currentStep)) {
                return;
            }
            
            saveStepData(currentStep);
            currentStep = step;
            showStep(step);
            updateProgressBar();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function previousStep(step) {
            currentStep = step;
            showStep(step);
            updateProgressBar();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function goToStep(step) {
            currentStep = step;
            showStep(step);
            updateProgressBar();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function showStep(step) {
            const sections = document.querySelectorAll('.form-section');
            sections.forEach(section => section.classList.remove('active'));
            
            const currentSection = document.getElementById('step' + step);
            if (currentSection) {
                currentSection.classList.add('active');
            }
        }

        function updateProgressBar() {
            const steps = document.querySelectorAll('.step');
            steps.forEach((step, index) => {
                const stepNumber = index + 1;
                
                if (stepNumber < currentStep) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else if (stepNumber === currentStep) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else {
                    step.classList.remove('active', 'completed');
                }
            });
        }

        function validateStep(step) {
            switch(step) {
                case 1: return validateSchoolInfo();
                case 2: return validateAdminInfo();
                case 3: return validateAcademicYear();
                case 4: return validateSubscription();
                case 5: return validateReview();
                default: return true;
            }
        }

        function validateSchoolInfo() {
            const schoolName = document.getElementById('schoolName').value.trim();
            const schoolLocation = document.getElementById('schoolLocation').value.trim();
            const schoolWhatsApp = document.getElementById('schoolWhatsApp').value.trim();
            
            if (!schoolName || !schoolLocation || !schoolWhatsApp) {
                alert('<?php echo $lang === "en" ? "Please fill all required fields" : "Veuillez remplir tous les champs requis"; ?>');
                return false;
            }
            return true;
        }

        function validateAdminInfo() {
            const firstName = document.getElementById('adminFirstName').value.trim();
            const lastName = document.getElementById('adminLastName').value.trim();
            const gender = document.getElementById('adminGender').value;
            const role = document.getElementById('adminRole').value;
            const whatsApp = document.getElementById('adminWhatsApp').value.trim();
            const accessCode = document.getElementById('adminAccessCode').value;
            const accessCodeConfirm = document.getElementById('adminAccessCodeConfirm').value;
            
            if (!firstName || !lastName || !gender || !role || !whatsApp) {
                alert('<?php echo $lang === "en" ? "Please fill all required fields" : "Veuillez remplir tous les champs requis"; ?>');
                return false;
            }
            
            if (accessCode.length < 6) {
                alert('<?php echo $lang === "en" ? "Access code must be at least 6 characters" : "Le code d\'accès doit contenir au moins 6 caractères"; ?>');
                return false;
            }
            
            if (accessCode !== accessCodeConfirm) {
                alert('<?php echo $lang === "en" ? "Access codes do not match" : "Les codes d\'accès ne correspondent pas"; ?>');
                return false;
            }
            
            return true;
        }

        function validateAcademicYear() {
            const yearName = document.getElementById('academicYearName').value.trim();
            const classStart = document.getElementById('classStartMonth').value;
            const classEnd = document.getElementById('classEndMonth').value;
            const edulionStart = document.getElementById('edulionStartMonth').value;
            const edulionEnd = document.getElementById('edulionEndMonth').value;
            
            if (!yearName || !classStart || !classEnd || !edulionStart || !edulionEnd) {
                alert('<?php echo $lang === "en" ? "Please fill all required fields" : "Veuillez remplir tous les champs requis"; ?>');
                return false;
            }
            return true;
        }

        function validateSubscription() {
            if (!selectedPlan) {
                alert('<?php echo $lang === "en" ? "Please select a subscription plan" : "Veuillez sélectionner un plan d\'abonnement"; ?>');
                return false;
            }
            return true;
        }

        function validateReview() {
            const acceptTerms = document.getElementById('acceptTerms').checked;
            if (!acceptTerms) {
                alert('<?php echo $lang === "en" ? "Please accept the terms and conditions" : "Veuillez accepter les conditions d\'utilisation"; ?>');
                return false;
            }
            return true;
        }

        function saveStepData(step) {
            switch(step) {
                case 1:
                    formData.school = {
                        name: document.getElementById('schoolName').value,
                        location: document.getElementById('schoolLocation').value,
                        whatsapp: document.getElementById('schoolWhatsApp').value,
                        email: document.getElementById('schoolEmail').value
                    };
                    break;
                case 2:
                    formData.admin = {
                        firstName: document.getElementById('adminFirstName').value,
                        lastName: document.getElementById('adminLastName').value,
                        gender: document.getElementById('adminGender').value,
                        role: document.getElementById('adminRole').value,
                        whatsapp: document.getElementById('adminWhatsApp').value,
                        accessCode: document.getElementById('adminAccessCode').value
                    };
                    break;
                case 3:
                    formData.academicYear = {
                        name: document.getElementById('academicYearName').value,
                        classStart: document.getElementById('classStartMonth').value,
                        classEnd: document.getElementById('classEndMonth').value,
                        edulionStart: document.getElementById('edulionStartMonth').value,
                        edulionEnd: document.getElementById('edulionEndMonth').value
                    };
                    break;
                case 4:
                    formData.subscription = {
                        plan: selectedPlan,
                        price: getPlanPrice(selectedPlan)
                    };
                    break;
            }
            
            if (step < 5) {
                updateReviewSection();
            }
        }

        function selectPlanInRegistration(plan) {
            selectedPlan = plan;
            
            const cards = document.querySelectorAll('.plan-card-mini');
            cards.forEach(card => card.classList.remove('selected'));
            
            const selectedCard = document.querySelector(`.plan-card-mini.${plan}`);
            if (selectedCard) {
                selectedCard.classList.add('selected');
            }
            
            const display = document.getElementById('selectedPlanDisplay');
            const planName = document.getElementById('selectedPlanName');
            
            const planNames = {
                'basic': translations.planNames.basic + ' - 20 000 ' + translations.fcfa + translations.perMonth,
                'standard': translations.planNames.standard + ' - 40 000 ' + translations.fcfa + translations.perMonth,
                'premium': translations.planNames.premium + ' - 60 000 ' + translations.fcfa + translations.perMonth
            };
            
            planName.textContent = planNames[plan];
            display.style.display = 'flex';
            document.getElementById('continueToReview').disabled = false;
        }

        function getPlanPrice(plan) {
            const prices = { 'basic': 20000, 'standard': 40000, 'premium': 60000 };
            return prices[plan] || 0;
        }

        function updateReviewSection() {
            document.getElementById('reviewSchoolName').textContent = formData.school.name || '-';
            document.getElementById('reviewSchoolLocation').textContent = formData.school.location || '-';
            document.getElementById('reviewSchoolWhatsApp').textContent = formData.school.whatsapp || '-';
            document.getElementById('reviewSchoolEmail').textContent = formData.school.email || translations.notProvided;
            
            const adminFullName = `${formData.admin.firstName || ''} ${formData.admin.lastName || ''}`.trim();
            document.getElementById('reviewAdminName').textContent = adminFullName || '-';
            document.getElementById('reviewAdminRole').textContent = translations.roleNames[formData.admin.role] || '-';
            document.getElementById('reviewAdminWhatsApp').textContent = formData.admin.whatsapp || '-';
            
            document.getElementById('reviewAcademicYear').textContent = formData.academicYear.name || '-';
            
            const classPeriod = `${translations.monthNames[formData.academicYear.classStart] || '-'} - ${translations.monthNames[formData.academicYear.classEnd] || '-'}`;
            document.getElementById('reviewClassPeriod').textContent = classPeriod;
            
            const edulionPeriod = `${translations.monthNames[formData.academicYear.edulionStart] || '-'} - ${translations.monthNames[formData.academicYear.edulionEnd] || '-'}`;
            document.getElementById('reviewEdulionPeriod').textContent = edulionPeriod;
            
            document.getElementById('reviewPlan').textContent = translations.planNames[formData.subscription.plan] || '-';
            document.getElementById('reviewPrice').textContent = formData.subscription.price ? 
                `${formData.subscription.price.toLocaleString()} ${translations.fcfa}${translations.perMonth}` : '-';
        }

        function submitRegistration() {
            if (!validateReview()) {
                return;
            }
            
            const submitBtn = event.target;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="btn-arrow">⏳</span> <?php echo $lang === "en" ? "Submitting..." : "En cours..."; ?>';
            
            const registrationData = {
                school: formData.school,
                admin: formData.admin,
                academicYear: formData.academicYear,
                subscription: formData.subscription,
                timestamp: new Date().toISOString()
            };
            
            fetch('process-registration.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(registrationData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('successModal').style.display = 'block';
                    formData = { school: {}, admin: {}, academicYear: {}, subscription: {} };
                    selectedPlan = null;
                } else {
                    alert(data.message || '<?php echo $lang === "en" ? "An error occurred" : "Une erreur est survenue"; ?>');
                }
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<?php echo t("submit_registration"); ?> <span class="btn-arrow">✓</span>';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('<?php echo $lang === "en" ? "A connection error occurred" : "Une erreur de connexion est survenue"; ?>');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<?php echo t("submit_registration"); ?> <span class="btn-arrow">✓</span>';
            });
        }

        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        function addFormListeners() {
            const accessCode = document.getElementById('adminAccessCode');
            const accessCodeConfirm = document.getElementById('adminAccessCodeConfirm');
            
            if (accessCodeConfirm) {
                accessCodeConfirm.addEventListener('input', function() {
                    if (accessCode.value !== accessCodeConfirm.value) {
                        accessCodeConfirm.style.borderColor = 'var(--error-color)';
                    } else {
                        accessCodeConfirm.style.borderColor = 'var(--success-color)';
                    }
                });
            }
        }

        window.onclick = function(event) {
            const successModal = document.getElementById('successModal');
            if (event.target == successModal) {
                closeSuccessModal();
            }
        }

        window.addEventListener('beforeunload', function (e) {
            if (currentStep > 1 && currentStep < 5) {
                e.preventDefault();
                e.returnValue = '';
                return '';
            }
        });
    </script>
</body>
</html>

<?php
$pageContent = ob_get_clean();
include __DIR__ . "/PageSetUp.php";