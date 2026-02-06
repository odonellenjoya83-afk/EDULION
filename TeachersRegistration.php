<?php
session_start();

$pageTitleKey = 'diamond_Portal';
$pageTitle    = "Portal";
$activePage   = 'Portal';
$pageCss = "/Edulion/CssFiles/About.css";

require_once __DIR__ . "/OnAllPage.php";


ob_start();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('site_name'); ?> - <?php echo t('teacher_registration'); ?></title>
    <link rel="stylesheet" href="CssFiles/TeachersRegistration.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?php echo t('Teachers Registration'); ?></h1>
            
            
        </div>
        
        <div class="card">
            <div class="progress-bar">
                <div class="progress-step active" data-step="1">
                    <div class="progress-circle">1</div>
                    <div class="progress-label"><?php echo t('step_account'); ?></div>
                </div>
                <div class="progress-step" data-step="2">
                    <div class="progress-circle">2</div>
                    <div class="progress-label"><?php echo t('step_profile'); ?></div>
                </div>
                <div class="progress-step" data-step="3">
                    <div class="progress-circle">3</div>
                    <div class="progress-label"><?php echo t('step_school'); ?></div>
                </div>
                <div class="progress-step" data-step="4">
                    <div class="progress-circle">4</div>
                    <div class="progress-label"><?php echo t('step_identifier'); ?></div>
                </div>
                <div class="progress-step" data-step="5">
                    <div class="progress-circle">5</div>
                    <div class="progress-label"><?php echo t('step_review'); ?></div>
                </div>
            </div>
            
            <!-- Step 1: Account Creation -->
            <div class="step-content active" id="step1">
                <h2 class="step-title"><?php echo t('create_account'); ?></h2>
                <p class="step-description"><?php echo t('account_desc'); ?></p>
                
                <div class="alert alert-info">
                    ℹ️ <?php echo t('account_info'); ?>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('whatsapp_number'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <input type="tel" id="whatsapp" placeholder="<?php echo t('whatsapp_placeholder'); ?>">
                    <div class="hint"><?php echo t('whatsapp_hint'); ?></div>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('create_pin'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <input type="password" id="pin" placeholder="<?php echo t('pin_placeholder'); ?>">
                    <div class="hint"><?php echo t('pin_hint'); ?></div>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('confirm_pin'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <input type="password" id="pinConfirm" placeholder="<?php echo t('confirm_pin_placeholder'); ?>">
                </div>
                
                <div class="button-group">
                    <button class="btn btn-primary" onclick="nextStep(2)"><?php echo t('continue'); ?> →</button>
                </div>
            </div>
            
            <!-- Step 2: Personal Profile -->
            <div class="step-content" id="step2">
                <h2 class="step-title"><?php echo t('complete_profile'); ?></h2>
                <p class="step-description"><?php echo t('profile_desc'); ?></p>
                
                <div class="form-group">
                    <label><?php echo t('first_name'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <input type="text" id="firstName" placeholder="<?php echo t('first_name_placeholder'); ?>">
                </div>
                
                <div class="form-group">
                    <label><?php echo t('last_name'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <input type="text" id="lastName" placeholder="<?php echo t('last_name_placeholder'); ?>">
                </div>
                
                <div class="form-group">
                    <label><?php echo t('gender'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <select id="gender">
                        <option value=""><?php echo t('select_option'); ?></option>
                        <option value="female"><?php echo t('female'); ?></option>
                        <option value="male"><?php echo t('male'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('teaching_role'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <select id="role">
                        <option value=""><?php echo t('select_option'); ?></option>
                        <option value="teacher"><?php echo t('teacher'); ?></option>
                        <option value="assistant"><?php echo t('assistant_teacher'); ?></option>
                        <option value="substitute"><?php echo t('substitute_teacher'); ?></option>
                        <option value="tutor"><?php echo t('private_tutor'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('emergency_contact_name'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <input type="text" id="emergencyName" placeholder="<?php echo t('emergency_name_placeholder'); ?>">
                </div>
                
                <div class="form-group">
                    <label><?php echo t('emergency_contact_phone'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <input type="tel" id="emergencyPhone" placeholder="<?php echo t('emergency_phone_placeholder'); ?>">
                </div>
                
                <div class="form-group">
                    <label><?php echo t('relationship_emergency'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <select id="emergencyRelation">
                        <option value=""><?php echo t('select_option'); ?></option>
                        <option value="spouse"><?php echo t('spouse'); ?></option>
                        <option value="parent"><?php echo t('parent'); ?></option>
                        <option value="sibling"><?php echo t('sibling'); ?></option>
                        <option value="friend"><?php echo t('friend'); ?></option>
                        <option value="other"><?php echo t('other'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('profile_photo'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <div class="photo-upload" onclick="document.getElementById('photoInput').click()">
                        <img id="photoPreview" class="photo-preview" src="" alt="Preview">
                        <div class="upload-icon">📸</div>
                        <p style="font-weight: 600;"><?php echo t('upload_photo'); ?></p>
                        <p class="hint"><?php echo t('photo_hint'); ?></p>
                    </div>
                    <input type="file" id="photoInput" accept="image/*" style="display: none;" onchange="previewPhoto(event)">
                </div>
                
                <div class="button-group">
                    <button class="btn btn-secondary" onclick="previousStep(1)">← <?php echo t('back'); ?></button>
                    <button class="btn btn-primary" onclick="nextStep(3)"><?php echo t('continue'); ?> →</button>
                </div>
            </div>
            
            <!-- Step 3: Select School -->
            <div class="step-content" id="step3">
                <h2 class="step-title"><?php echo t('select_school'); ?></h2>
                <p class="step-description"><?php echo t('school_desc'); ?></p>
                
                <div class="form-group">
                    <label><?php echo t('search_school'); ?></label>
                    <input type="text" id="schoolSearch" placeholder="<?php echo t('search_school'); ?>" oninput="filterSchools()">
                </div>
                
                <div class="form-group">
                    <label><?php echo t('select_school_dropdown'); ?> <span class="required"><?php echo t('required'); ?></span></label>
                    <select id="schoolSelect" onchange="displaySchoolInfo()">
                        <option value=""><?php echo t('select_option'); ?></option>
                        <?php foreach ($schools as $school): ?>
                            <option value="<?php echo $school['id']; ?>" 
                                    data-name="<?php echo htmlspecialchars($school['name']); ?>"
                                    data-location="<?php echo htmlspecialchars($school['location']); ?>"
                                    data-plan="<?php echo $school['plan']; ?>">
                                <?php echo htmlspecialchars($school['name']); ?> - <?php echo htmlspecialchars($school['location']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div id="schoolInfo" style="display: none; margin-top: 1.5rem;">
                    <div class="school-info-card">
                        <h3 id="selectedSchoolName"></h3>
                        <p id="selectedSchoolLocation"></p>
                        <span id="selectedSchoolPlan" class="school-plan"></span>
                    </div>
                    
                    <button class="btn btn-primary" style="width: 100%; margin-top: 1rem;" onclick="checkEligibility()">
                        <?php echo t('check_eligibility'); ?>
                    </button>
                </div>
                
                <div id="eligibilityResult" style="margin-top: 1.5rem;"></div>
                
                <div class="button-group" id="step3Buttons" style="display: none;">
                    <button class="btn btn-secondary" onclick="previousStep(2)">← <?php echo t('back'); ?></button>
                    <button class="btn btn-primary" onclick="nextStep(4)"><?php echo t('continue'); ?> →</button>
                </div>
            </div>
            
            <!-- Step 4: Visual Identifier -->
            <div class="step-content" id="step4">
                <h2 class="step-title"><?php echo t('choose_identifier'); ?></h2>
                <p class="step-description"><?php echo t('identifier_desc'); ?></p>
                
                <div class="alert alert-info">
                    ℹ️ <?php echo t('identifier_info'); ?>
                </div>
                
                <div class="identifier-grid">
                    <div class="identifier-option" onclick="selectIdentifier('🦁', '<?php echo t('lion'); ?>', this)">
                        <div class="identifier-icon">🦁</div>
                        <div class="identifier-label"><?php echo t('lion'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('🦅', '<?php echo t('eagle'); ?>', this)">
                        <div class="identifier-icon">🦅</div>
                        <div class="identifier-label"><?php echo t('eagle'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('📚', '<?php echo t('books'); ?>', this)">
                        <div class="identifier-icon">📚</div>
                        <div class="identifier-label"><?php echo t('books'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('🎓', '<?php echo t('graduate'); ?>', this)">
                        <div class="identifier-icon">🎓</div>
                        <div class="identifier-label"><?php echo t('graduate'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('✏️', '<?php echo t('pencil'); ?>', this)">
                        <div class="identifier-icon">✏️</div>
                        <div class="identifier-label"><?php echo t('pencil'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('🌟', '<?php echo t('star'); ?>', this)">
                        <div class="identifier-icon">🌟</div>
                        <div class="identifier-label"><?php echo t('star'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('🏫', '<?php echo t('school_building'); ?>', this)">
                        <div class="identifier-icon">🏫</div>
                        <div class="identifier-label"><?php echo t('school_building'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('🌍', '<?php echo t('globe'); ?>', this)">
                        <div class="identifier-icon">🌍</div>
                        <div class="identifier-label"><?php echo t('globe'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('🎨', '<?php echo t('art'); ?>', this)">
                        <div class="identifier-icon">🎨</div>
                        <div class="identifier-label"><?php echo t('art'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('🔬', '<?php echo t('science'); ?>', this)">
                        <div class="identifier-icon">🔬</div>
                        <div class="identifier-label"><?php echo t('science'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('⚽', '<?php echo t('sports'); ?>', this)">
                        <div class="identifier-icon">⚽</div>
                        <div class="identifier-label"><?php echo t('sports'); ?></div>
                    </div>
                    <div class="identifier-option" onclick="selectIdentifier('🎵', '<?php echo t('music'); ?>', this)">
                        <div class="identifier-icon">🎵</div>
                        <div class="identifier-label"><?php echo t('music'); ?></div>
                    </div>
                </div>
                
                <div class="button-group">
                    <button class="btn btn-secondary" onclick="previousStep(3)">← <?php echo t('back'); ?></button>
                    <button class="btn btn-primary" onclick="nextStep(5)"><?php echo t('continue'); ?> →</button>
                </div>
            </div>
            
            <!-- Step 5: Review and Submit -->
            <div class="step-content" id="step5">
                <h2 class="step-title"><?php echo t('review_submit'); ?></h2>
                <p class="step-description"><?php echo t('review_desc'); ?></p>
                
                <div class="review-section">
                    <h3>👤 <?php echo t('your_profile'); ?></h3>
                    <p><strong><?php echo t('name'); ?>:</strong> <span id="reviewName">-</span></p>
                    <p><strong><?php echo t('whatsapp'); ?>:</strong> <span id="reviewWhatsApp">-</span></p>
                    <p><strong><?php echo t('role'); ?>:</strong> <span id="reviewRole">-</span></p>
                    <p><strong><?php echo t('emergency_contact'); ?>:</strong> <span id="reviewEmergency">-</span></p>
                </div>
                
                <div class="review-section">
                    <h3>🏫 <?php echo t('school'); ?></h3>
                    <p><strong><?php echo t('school_name'); ?>:</strong> <span id="reviewSchoolName">-</span></p>
                    <p><strong><?php echo t('location'); ?>:</strong> <span id="reviewSchoolLocation">-</span></p>
                    <p><strong><?php echo t('plan'); ?>:</strong> <span id="reviewSchoolPlan">-</span></p>
                    <p><strong><?php echo t('your_identifier'); ?>:</strong> <span id="reviewIdentifier">-</span></p>
                </div>
                
                <div class="alert alert-warning">
                    ⏳ <strong><?php echo t('next_steps'); ?>:</strong> <?php echo t('next_steps_info'); ?>
                </div>
                
                <div class="alert alert-info">
                    ℹ️ <?php echo t('data_separation'); ?>
                </div>
                
                <div class="button-group">
                    <button class="btn btn-secondary" onclick="previousStep(4)">← <?php echo t('back'); ?></button>
                    <button class="btn btn-success" onclick="submitRegistration()"><?php echo t('submit_registration'); ?> ✓</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Success Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <div class="modal-icon success">✓</div>
            <h2 class="modal-title"><?php echo t('registration_submitted'); ?></h2>
            <p class="modal-text"><?php echo t('submission_message'); ?> <strong id="modalSchoolName"></strong>.</p>
            <p class="modal-text"><?php echo t('notification_message'); ?></p>
            <p class="modal-text" style="font-size: 0.9rem; color: var(--text-light);">
                <?php echo t('status'); ?>: <strong style="color: var(--accent);"><?php echo t('pending_approval'); ?></strong>
            </p>
            <button class="btn btn-primary" onclick="closeModal()" style="width: 100%;"><?php echo t('got_it'); ?></button>
        </div>
    </div>
    
    <script>
        let currentStep = 1;
        let selectedSchoolId = null;
        let selectedSchoolData = null;
        let selectedIdentifier = null;
        let selectedIdentifierName = null;
        let isEligible = false;
        
        const translations = {
            noSchoolSelected: '<?php echo t("no_school_selected"); ?>',
            errorNotAvailable: '<?php echo t("error_not_available"); ?>',
            errorBasicPlan: '<?php echo t("error_basic_plan"); ?>',
            successEligible: '<?php echo t("success_eligible"); ?>',
            successMessage: '<?php echo t("success_message"); ?>',
            basicPlan: '<?php echo t("basic_plan"); ?>',
            standardPlan: '<?php echo t("standard_plan"); ?>',
            premiumPlan: '<?php echo t("premium_plan"); ?>'
        };
        
        function nextStep(step) {
            document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.progress-step').forEach(el => el.classList.remove('active'));
            
            for (let i = 1; i < step; i++) {
                document.querySelector(`[data-step="${i}"]`).classList.add('completed');
            }
            
            document.getElementById('step' + step).classList.add('active');
            document.querySelector(`[data-step="${step}"]`).classList.add('active');
            currentStep = step;
            
            if (step === 5) {
                updateReview();
            }
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        function previousStep(step) {
            nextStep(step);
        }
        
        function filterSchools() {
            const searchTerm = document.getElementById('schoolSearch').value.toLowerCase();
            const select = document.getElementById('schoolSelect');
            const options = select.querySelectorAll('option');
            
            options.forEach(option => {
                if (option.value === '') return;
                const text = option.textContent.toLowerCase();
                option.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }
        
        function displaySchoolInfo() {
            const select = document.getElementById('schoolSelect');
            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption.value === '') {
                document.getElementById('schoolInfo').style.display = 'none';
                document.getElementById('eligibilityResult').innerHTML = '';
                document.getElementById('step3Buttons').style.display = 'none';
                isEligible = false;
                return;
            }
            
            selectedSchoolId = selectedOption.value;
            selectedSchoolData = {
                id: selectedOption.value,
                name: selectedOption.dataset.name,
                location: selectedOption.dataset.location,
                plan: selectedOption.dataset.plan
            };
            
            document.getElementById('selectedSchoolName').textContent = selectedSchoolData.name;
            document.getElementById('selectedSchoolLocation').textContent = '📍 ' + selectedSchoolData.location;
            
            const planBadge = document.getElementById('selectedSchoolPlan');
            planBadge.className = 'school-plan plan-' + selectedSchoolData.plan;
            planBadge.textContent = translations[selectedSchoolData.plan + 'Plan'];
            
            document.getElementById('schoolInfo').style.display = 'block';
            document.getElementById('eligibilityResult').innerHTML = '';
            document.getElementById('step3Buttons').style.display = 'none';
            isEligible = false;
        }
        
        function checkEligibility() {
            if (!selectedSchoolId) {
                alert(translations.noSchoolSelected);
                return;
            }
            
            const resultDiv = document.getElementById('eligibilityResult');
            
            if (selectedSchoolData.plan === 'basic') {
                resultDiv.innerHTML = `
                    <div class="alert alert-error">
                        <strong>🚫 ${translations.errorNotAvailable}</strong>
                        <p>${translations.errorBasicPlan}</p>
                    </div>
                `;
                document.getElementById('step3Buttons').style.display = 'none';
                isEligible = false;
            } else {
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <strong>✓ ${translations.successEligible}</strong>
                        <p>${translations.successMessage}</p>
                    </div>
                `;
                document.getElementById('step3Buttons').style.display = 'flex';
                isEligible = true;
            }
        }
        
        function selectIdentifier(icon, name, element) {
            document.querySelectorAll('.identifier-option').forEach(el => {
                el.classList.remove('selected');
            });
            
            element.classList.add('selected');
            selectedIdentifier = icon;
            selectedIdentifierName = name;
        }
        
        function previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photoPreview');
                    preview.src = e.target.result;
                    preview.classList.add('show');
                }
                reader.readAsDataURL(file);
            }
        }
        
        function updateReview() {
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const whatsapp = document.getElementById('whatsapp').value;
            const role = document.getElementById('role').options[document.getElementById('role').selectedIndex].text;
            const emergencyName = document.getElementById('emergencyName').value;
            const emergencyPhone = document.getElementById('emergencyPhone').value;
            
            document.getElementById('reviewName').textContent = `${firstName} ${lastName}`;
            document.getElementById('reviewWhatsApp').textContent = whatsapp;
            document.getElementById('reviewRole').textContent = role;
            document.getElementById('reviewEmergency').textContent = `${emergencyName} (${emergencyPhone})`;
            
            if (selectedSchoolData) {
                document.getElementById('reviewSchoolName').textContent = selectedSchoolData.name;
                document.getElementById('reviewSchoolLocation').textContent = selectedSchoolData.location;
                document.getElementById('reviewSchoolPlan').textContent = translations[selectedSchoolData.plan + 'Plan'];
            }
            
            if (selectedIdentifier) {
                document.getElementById('reviewIdentifier').textContent = `${selectedIdentifier} ${selectedIdentifierName}`;
            }
        }
        
        function submitRegistration() {
            document.getElementById('modalSchoolName').textContent = selectedSchoolData.name;
            document.getElementById('successModal').classList.add('show');
        }
        
        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
        }
    </script>
</body>
</html>


<?php
$pageContent = ob_get_clean();
include __DIR__ . "/PageSetUp.php";
?>