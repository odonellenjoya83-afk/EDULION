<?php
// Translations.php

$supported = ['en', 'fr'];

/* 1) Determine language: URL ?lang=fr > cookie > device language */
if (isset($_GET['lang']) && in_array($_GET['lang'], $supported, true)) {
  $lang = $_GET['lang'];
  setcookie('edulion_lang', $lang, time() + (60*60*24*365), '/');
} elseif (isset($_COOKIE['edulion_lang']) && in_array($_COOKIE['edulion_lang'], $supported, true)) {
  $lang = $_COOKIE['edulion_lang'];
} else {
  $accept = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
  $lang = (strpos($accept, 'fr') === 0 || strpos($accept, 'fr-') !== false) ? 'fr' : 'en';
}

/* 2) Link helper (keeps query params) */
if (!function_exists('lang_link')) {
  function lang_link(string $newLang): string {
    $params = $_GET;
    $params['lang'] = $newLang;
    return '?' . http_build_query($params);
  }
}

/* 3) UI translations (ONE source of truth) */
$T = [
  'en' => [
    // NAV
    'nav_home'    => 'Home',
    'nav_pay'     => 'Pay Tuition',
    'nav_contact' => 'Contact',
    'nav_about'   => 'About',
    'nav_demo'    => 'Demo',
    'nav_portal'  => 'Portal',
    'nav_join'    => 'Register Your School',

    // DIAMOND
    'diamond_home'    => 'WELCOME TO EDULION',
    'diamond_about'   => 'ABOUT EDULION',
    'diamond_contact' => 'CONTACT US',
    'diamond_join'    => 'REGISTER YOUR SCHOOL',
    'diamond_paytuition' => 'PAY TUITION',
    'diamond_privacy'=>'Privacy Policy',

    // FOOTER
    'foot_tagline'      => 'Secure tuition payments & school communication — in one platform.',
    'foot_contact'      => 'Contact',
    'foot_explore'      => 'Explore',
    'foot_join'         => 'Join EDULION (Schools)',
    'foot_careers'      => 'Careers',
    'foot_careers_link' => 'Career Services',
    'foot_help'         => 'Help Center',

    // HOME content keys (your new home layout)
     'home_what_title'  => 'What is EDULION?',
    'home_what_text_1' => 'EDULION is a bilingual (English/French) digital platform designed to help schools and families manage tuition payments and school communication in one secure place. It replaces paper receipts, manual tracking, and confusion with a clear, structured process that works even in environments with limited internet access.',
    'home_what_text_2' => 'With EDULION, parents can pay school fees using Mobile Money, submit proof of payment, and receive clear confirmation from the school. Schools can verify payments, track records, communicate with families, and manage access securely,creating trust, transparency, and better organization for everyone involved.',
    'home_learn_more'  => 'Learn more',

    'home_for_title'  => 'Who is it for?',
    'home_for_text_1' => 'EDULION is built for parents, schools, and administrators who need a reliable and organized way to manage school fees and communication. It is designed to support both small and large schools without adding complexity to their daily operations.',
     'home_for_text_2' => 'By providing a shared system for payments, confirmations, and communication, EDULION helps reduce misunderstandings, save time, and ensure that everyone involved clearly understands what is expected at each step.',
     'home_for_pill_1' => 'Parents',
     'home_for_pill_2' => 'Schools',
    'home_for_pill_3' => 'Administrators',

    'home_goal_title' => 'Our goal for education in Cameroon',
    'home_goal_text_1' => 'Our goal is to simplify the management of school fees in Cameroon by replacing paper-based systems with a clear, secure, and transparent digital process. EDULION is designed to work with existing habits such as Mobile Money while improving organization and record keeping.',
     'home_goal_text_2' => 'By strengthening trust between schools and families through clear confirmation and communication, EDULION helps create a more organized, reliable, and professional educational environment.',
    'home_register_school' => 'Register your school',

    'why_title' => 'Why EDULION?',
    'why_text'  => 'Many schools still rely on paper receipts and manual tracking. EDULION brings a clear flow: pay → submit proof → verify → confirm. Simple, secure, and bilingual.',

    'btn_pay_tuition' => 'Pay Tuition',
    'btn_demo'        => 'View Demo',
    'btn_register_school' => 'Register Your School',

    'steps_title' => 'How it works',
    'steps_sub'   => 'A simple flow designed for Cameroon — clear steps, clear proof, clear confirmation.',
    'step_1_title' => 'School joins EDULION',
    'step_1_text'  => 'The school registers and sets payment methods and admin access.',
    'step_2_title' => 'Parents pay and submit proof',
    'step_2_text'  => 'Parents pay via Mobile Money and upload a receipt or enter a transaction ID.',
    'step_3_title' => 'School verifies and confirms',
    'step_3_text'  => 'The school verifies proof, updates status, and parents receive confirmation.',

    'future_title' => 'Our next steps',
    'future_1' => 'School dashboards with summaries and reports',
    'future_2' => 'Better notifications (SMS/WhatsApp-ready)',
    'future_3' => 'Student profiles and school year organization',
    'future_4' => 'Role-based portals for staff and families',

    'pay_title'  => 'Mobile Money payments made simple',
    'pay_text'   => 'Built for Cameroon: pay using Orange Money or MTN MoMo and attach proof for verification.',
    'pay_orange' => 'Orange Money',
    'pay_mtn'    => 'MTN MoMo',
//student fillout pages
   'title' => 'School Registration',
        'subtitle' => 'Complete all steps to register your child',
        'step' => 'Step',
        'of' => 'of',
        'complete' => 'Complete',
        'student_info' => 'Student Information',
        'parent_info' => 'Parent/Guardian Information',
        'photo' => 'Photo',
        'payment' => 'Payment',
        'select_school' => 'Select Your School',
        'search_school' => 'Search for your school...',
        'first_name' => 'First Name',
        'last_name' => 'Last Name',
        'date_of_birth' => 'Date of Birth',
        'class' => 'Class',
        'phone_optional' => 'Phone Number (Optional)',
        'parent1' => 'Parent 1',
        'parent2' => 'Parent 2 (Optional)',
        'whatsapp' => 'WhatsApp Phone Number',
        'student_photo' => 'Student Portrait Photo',
        'upload_take' => 'Upload or Take a Photo',
        'photo_desc' => 'Portrait photo of your child (JPG, PNG - Max 5MB)',
        'upload_photo' => 'Upload Photo',
        'take_photo' => 'Take Photo',
        'remove_photo' => 'Remove Photo',
        'photo_tips' => 'Photo Tips: Use good lighting, ensure the child\'s face is clearly visible, and avoid blurry images.',
        'pay_tuition' => 'Pay Tuition Deposit',
        'school_payment' => 'School Payment Information',
        'school' => 'School',
        'payment_details' => 'Payment Details',
        'deposit_amount' => 'Deposit Amount (FCFA)',
        'pay_orange' => 'Pay with Orange Money',
        'redirect_msg' => 'You will be redirected to complete payment',
        'after_payment' => 'After Payment',
        'confirmation_number' => 'Orange Money Confirmation Number',
        'enter_confirmation' => 'Enter confirmation number',
        'upload_screenshot' => 'Upload Screenshot of Deposit',
        'upload_receipt' => 'Upload payment receipt screenshot',
        'choose_file' => 'Choose File',
        'remove' => 'Remove',
        'previous' => 'Previous',
        'next' => 'Next',
        'submit' => 'Submit Registration',
        'required' => '*',
        'select_class' => 'Select class',
        'maternelle' => 'Kindergarten',
        'cp' => 'CP',
        'ce1' => 'CE1',
        'ce2' => 'CE2',
        'cm1' => 'CM1',
        'cm2' => 'CM2',
        'info-box'=>'At least one parent/guardian contact is required. WhatsApp number will be used for important school communications.',
        //Parent access page
        'page_title' => 'Pay Tuition - Parent Access',
        'main_title' => 'Pay Tuition',
        'subtitle' => 'Enter your WhatsApp number and access code to continue.',
        'whatsapp_label' => 'WhatsApp Number',
        'whatsapp_placeholder' => '+237 6 XX XX XX XX',
        'access_code_label' => 'Access Code',
        'access_code_placeholder' => 'e.g.,2M4L6U or A98IO4',
        'remember_device' => 'Remember this device for 7 days',
        'continue_btn' => 'Continue',
        'forgot_code' => 'Forgot access code?',
        'contact_edulion' => 'Contact EduLion',
        'required' => '*',
        'code_format_title' => 'Access Code Format:',
        'code_rule_1' => 'Exactly 6 characters',
        'code_rule_2' => 'Mix of letters and numbers',
        'code_rule_3' => 'At least 3 letters',
        'code_rule_4' => 'Examples: 2M4L6U, A98Io4, XY1V29',
        'length_label' => 'Length',
        'letters_label' => 'Letters',
        'min_letters' => 'min 3',
        'only_letters_numbers' => 'Only letters & numbers',
        'security_notice' => 'Secure access • Session expires after 10 minutes of inactivity',
        'first_time_info' => 'First time? Enter your WhatsApp number and create a new 5-character access code.',
        'error_whatsapp_empty' => 'Please enter your WhatsApp number',
        'error_code_empty' => 'Please enter your access code',
        'error_code_format' => 'Please check your access code format',
        'error_incorrect' => 'Incorrect WhatsApp number or access code.',
        'error_too_many_attempts' => 'Too many attempts. Try again later or reset your access code.',
        'error_session_expired' => 'Session expired for your security. Please log in again.',
     // Login Portal page
      
    // Existing keys
    'page_title' => 'Login - Edulion',
    'brand_name' => 'Edulion',
    'brand_subtitle' => 'Education Management System',
    'subtitle' => 'Welcome back! Please login to your account.',
    'login_btn' => 'Login',
    'teacher_register' => 'New teacher? Register here',
    'footer_text' => 'By continuing, you agree to our',
    'terms' => 'Terms of Service',
    'and' => 'and',
    'privacy' => 'Privacy Policy',
    'img_alt' => 'Edulion platform illustration',
    
    // New role-based keys
    'role_label' => 'I am a',
    'select_role' => 'Select your role',
    'role_school_admin' => 'School Administrator',
    'role_teacher' => 'Teacher',
    'role_staff' => 'Edulion Staff',
    
    // WhatsApp field
    'whatsapp_label' => 'WhatsApp Number(last 4 digit only)',
    'whatsapp_placeholder' => '237 645-XXXX',
    'last_4_digits' => '1234',
    
    // School code
    'school_code_label' => 'School Code',
    'school_code_placeholder' => 'Enter school code',
    'school_code_helper' => 'Leave blank if saved on this device',
    
    // Username
    'username_label' => 'Username',
    'username_placeholder' => 'Enter your username',
    
    // PIN
    'pin_label' => 'PIN',
    'pin_placeholder' => '6-digit PIN',
    'pin_helper' => 'Must contain 3 numbers and 3 letters (mixed)',
    
    // Show/Hide toggle
    'show_btn' => 'Show',
    'hide_btn' => 'Hide',
    'show_aria' => 'Show PIN',
    'hide_aria' => 'Hide PIN',
    
    // Remember me
    'remember_me' => 'Remember me',
    'forgot_password' => 'Forgot PIN?',
    
    // Error messages
    'error_role_required' => 'Please select your role',
    'error_whatsapp_required' => 'Please enter the last 4 digits of your WhatsApp number',
    'error_whatsapp_invalid' => 'Please enter valid 4 digits',
    'error_school_code_required' => 'School code is required',
    'error_username_required' => 'Username is required',
    'error_pin_required' => 'PIN is required',
    'error_pin_invalid' => 'PIN must be 6 characters with 3 numbers and 3 letters',
    
    // Success
    'validation_success' => 'Login validation successful!',


      //School Registration page 
       // Progress Steps
            'step_school_info' => 'School Information',
            'step_admin_account' => 'Admin Account',
            'step_academic_year' => 'Academic Year',
            'step_subscription' => 'Subscription',
            'step_review' => 'Review',
            
            // Step 1: School Information
            'school_basic_info' => 'School Basic Information',
            'school_info_desc' => 'Provide your school\'s identity information. These details will be used to identify you on the platform.',
            'no_payment_alert' => 'No payment or subscription is activated at this stage.',
            'school_official_name' => 'Official School Name',
            'required' => '*',
            'example_school_name' => 'E.g.: Saint Michael College',
            'hint_official_name' => 'Enter the full and official name of your institution',
            'location' => 'Location',
            'example_location' => 'E.g.: Douala, Akwa',
            'hint_location' => 'City and neighborhood',
            'main_whatsapp' => 'Main WhatsApp Number',
            'example_whatsapp' => 'E.g.: +237 6XX XX XX XX',
            'hint_whatsapp_main' => 'This number will be used for important communications',
            'email_optional' => 'Email Address (Optional)',
            'example_email' => 'E.g.: contact@stmichael-college.com',
            'hint_email' => 'School email for official correspondence',
            'next_admin_account' => 'Next: Admin Account',
            
            // Step 2: Admin Account
            'create_admin_account' => 'Create Main Administrator Account',
            'admin_account_desc' => 'This person will be the main school administrator. The account will be limited until approved by the EDULION IT Admin.',
            'warning_limited_access' => 'Your school will exist in the system but will not yet have full access.',
            'first_name' => 'First Name',
            'example_first_name' => 'E.g.: John',
            'last_name' => 'Last Name',
            'example_last_name' => 'E.g.: Doe',
            'gender' => 'Gender',
            'select_option' => '-- Select --',
            'male' => 'Male',
            'female' => 'Female',
            'role_in_school' => 'Role in School',
            'director' => 'Director',
            'principal' => 'Principal',
            'administrator' => 'Administrator',
            'founder' => 'Founder',
            'other' => 'Other',
            'personal_whatsapp' => 'Personal WhatsApp Number',
            'hint_whatsapp_personal' => 'Used for your login and communications',
            'secure_access_code' => 'Secure Access Code',
            'min_characters' => 'Minimum 6 characters',
            'hint_access_code' => 'Keep this code secure. It will be required to log in.',
            'confirm_access_code' => 'Confirm Access Code',
            'retype_code' => 'Retype the code',
            'back' => 'Back',
            'next_academic_year' => 'Next: Academic Year',
            // Step 3: Academic Year
            'academic_year_setup' => 'Academic Year Setup',
            'academic_year_desc' => 'This step is mandatory for all subscription plans, including Basic. It ensures tuition payments are linked to the correct academic year.',
            'info_year_setup' => 'This setup allows you to close old years and prepare new ones before parents start paying.',
            'academic_year_name' => 'Academic Year Name',
            'example_year' => 'E.g.: 2026/2027',
            'hint_year_format' => 'Recommended format: YYYY/YYYY',
            'active_class_period' => 'Active Class Period',
            'active_class_desc' => 'Period when students are actively in class',
            'start_month' => 'Start Month',
            'end_month' => 'End Month',
            'january' => 'January',
            'february' => 'February',
            'march' => 'March',
            'april' => 'April',
            'may' => 'May',
            'june' => 'June',
            'july' => 'July',
            'august' => 'August',
            'september' => 'September',
            'october' => 'October',
            'november' => 'November',
            'december' => 'December',
            'edulion_active_period' => 'EDULION Active Period',
            'edulion_period_desc' => 'Extended period including preparation and closure (may start earlier and end later)',
            'why_this_setup' => 'Why this setup?',
            'setup_reason' => 'The longer EDULION period allows you to:',
            'reason_early_payments' => 'Receive early tuition payments',
            'reason_prepare_classes' => 'Prepare classes before the school year starts',
            'reason_proper_closure' => 'Properly close the year after classes end',
            'next_subscription' => 'Next: Subscription Selection',
            
            // Step 4: Subscription
            'choose_subscription' => 'Choose Your Subscription Plan',
            'subscription_desc' => 'Select the plan that fits your school\'s needs. The plan will be saved but not activated immediately.',
            'recommendation_title' => 'EDULION Recommendation:',
            'recommendation_text' => 'Start your subscription in August to prepare classes, assign teachers, and organize your records before the academic year begins.',
            'basic_plan' => 'Basic',
            'standard_plan' => 'Standard',
            'premium_plan' => 'Premium',
            'per_month' => '/month',
            'basic_desc' => 'Tuition payment management only',
            'standard_desc' => 'Staff organization and team management',
            'premium_desc' => 'Complete digital system with automation',
            'payment_management' => 'Payment management',
            'student_parent_info' => 'Student/parent information',
            'no_teachers' => 'No teachers',
            'no_announcements' => 'No announcements',
            'all_basic_features' => 'All Basic features',
            'teacher_registration' => 'Teacher registration',
            'staff_accounts' => 'Staff accounts',
            'internal_announcements' => 'Internal announcements',
            'all_standard_features' => 'All Standard features',
            'whatsapp_sms_auto' => 'WhatsApp/SMS automation',
            'attendance_system' => 'Attendance system',
            'advanced_reports' => 'Advanced reports',
            'select_basic' => 'Select Basic',
            'select_standard' => 'Select Standard',
            'select_premium' => 'Select Premium',
            'selected_plan' => 'Selected Plan:',
            'next_review' => 'Next: Review',
            
            // Step 5: Review
            'review_submission' => 'Review and Submission',
            'review_desc' => 'Review all your information before submitting your registration request.',
            'school_information' => 'School Information',
            'name' => 'Name:',
            'whatsapp' => 'WhatsApp:',
            'email' => 'Email:',
            'edit' => 'Edit',
            'admin_account' => 'Administrator Account',
            'full_name' => 'Full name:',
            'role' => 'Role:',
            'academic_year' => 'Academic Year',
            'year' => 'Year:',
            'class_period' => 'Class period:',
            'edulion_period' => 'EDULION period:',
            'subscription_plan' => 'Subscription Plan',
            'chosen_plan' => 'Chosen plan:',
            'monthly_price' => 'Monthly price:',
            'next_steps' => 'Next Steps',
            'step_it_review' => 'IT Admin Review:',
            'step_it_review_desc' => 'The EDULION IT Admin will review your school details, academic setup, and selected plan.',
            'step_approval' => 'Approval Notification:',
            'step_approval_desc' => 'Once approved, you will receive instructions to make your monthly subscription payment via Orange Money.',
            'step_proof' => 'Proof Submission:',
            'step_proof_desc' => 'You will submit payment proof which will appear in the IT Admin finance list for verification.',
            'step_activation' => 'Full Activation:',
            'step_activation_desc' => 'After payment confirmation, your school will have full access according to the selected plan.',
            'accept_terms' => 'I accept the',
            'terms_of_use' => 'Terms of Use',
            'and' => 'and',
            'privacy_policy' => 'Privacy Policy',
            'of_edulion' => 'of EDULION',
            'submit_registration' => 'Submit Registration',
            
            // Success Modal
            'registration_success' => 'Registration Submitted Successfully!',
            'request_sent' => 'Your registration request has been sent to the EDULION team.',
            'current_status' => 'Current status:',
            'pending_approval' => 'Pending approval',
            'whatsapp_notification' => 'You will receive a WhatsApp notification once the IT Admin has reviewed your request.',
            'understood' => 'Understood',
            
            // Common
            'fcfa' => 'FCFA',
            'not_provided' => 'Not provided',
            //About Page
            'hero_title' => 'About EduLion',
            'hero_subtitle' => 'Empowering Education Through Technology',
            'mission_title' => 'Our Mission',
            'mission_text_1' => 'EDULION empowers schools and families by making tuition payments simple, secure, and transparent. Our platform helps parents pay school fees with confidence while giving schools a reliable way to track payments and reduce errors. Every transaction is clearly identified—so students can stay focused on learning, not administration.',
            'mission_text_2' => 'Beyond payments, EDULION strengthens communication between families and schools. We support a modern school experience where updates, reminders, and important information can be shared quickly and responsibly. Our goal is to build trust through clarity, accessibility, and a consistent digital experience for everyone involved.',
            'vision_title' => 'Our Vision',
            'vision_text_1' => 'EDULION envisions a connected digital school experience where students, teachers, and families engage beyond payments. Our vision is to create a platform that supports daily school life by giving students access to their classes, academic progress, and essential school information in one secure place.',
            'vision_text_2' => 'As EDULION grows, we aim to strengthen relationships between schools and families through technology that promotes communication, accountability, and trust. By simplifying administrative processes and improving access to information, EDULION helps schools focus on what matters most: education, growth, and student success.',
            'values_title' => 'Our Values',
            'value_1_title' => 'Transparency',
            'value_1_text' => 'Clear, honest communication in every transaction',
            'value_2_title' => 'Security',
            'value_2_text' => 'Protecting family and school data with care',
            'value_3_title' => 'Innovation',
            'value_3_text' => 'Modern solutions for modern education',
            'value_4_title' => 'Community',
            'value_4_text' => 'Connecting schools, families, and students',
            'cta_title' => 'Ready to Transform Your School?',
            'cta_subtitle' => 'Join hundreds of schools already using EduLion',
            'cta_button' => 'Get Started',
            'mission_alt' => 'EduLion Mission',
            'vision_alt' => 'Our Vision for Education',
            //Teachers registration page 
             // Header
            'site_name' => 'EDULION',
            'teacher_registration' => 'Teacher Registration Portal',
            'language_en' => 'EN',
            'language_fr' => 'FR',
            
            // Progress Steps
            'step_account' => 'Account',
            'step_profile' => 'Profile',
            'step_school' => 'School',
            'step_identifier' => 'Identifier',
            'step_review' => 'Review',
            
            // Step 1: Account
            'create_account' => 'Create Your Account',
            'account_desc' => 'Create one account that works across all schools. Your WhatsApp number and PIN will be used for login.',
            'account_info' => 'This account remains the same across all schools. You only need to register once!',
            'whatsapp_number' => 'WhatsApp Phone Number',
            'required' => '*',
            'whatsapp_placeholder' => '+237 6XX XX XX XX',
            'whatsapp_hint' => 'This will be your login username',
            'create_pin' => 'Create Access Code (PIN)',
            'pin_placeholder' => 'Minimum 6 characters',
            'pin_hint' => 'Keep this secure - you\'ll use it to log in',
            'confirm_pin' => 'Confirm Access Code',
            'confirm_pin_placeholder' => 'Re-enter your PIN',
            'continue' => 'Continue',
            'back' => 'Back',
            
            // Step 2: Profile
            'complete_profile' => 'Complete Your Profile',
            'profile_desc' => 'This information is saved to your account and shared with all schools you work with.',
            'first_name' => 'First Name',
            'first_name_placeholder' => 'Enter your first name',
            'last_name' => 'Last Name',
            'last_name_placeholder' => 'Enter your last name',
            'gender' => 'Gender',
            'select_option' => '-- Select --',
            'male' => 'Male',
            'female' => 'Female',
            'teaching_role' => 'Teaching Role',
            'teacher' => 'Teacher',
            'assistant_teacher' => 'Assistant Teacher',
            'substitute_teacher' => 'Substitute Teacher',
            'private_tutor' => 'Private Tutor',
            'emergency_contact_name' => 'Emergency Contact Name',
            'emergency_name_placeholder' => 'Full name',
            'emergency_contact_phone' => 'Emergency Contact Phone',
            'emergency_phone_placeholder' => '+237 6XX XX XX XX',
            'relationship_emergency' => 'Relationship to Emergency Contact',
            'spouse' => 'Spouse',
            'parent' => 'Parent',
            'sibling' => 'Sibling',
            'friend' => 'Friend',
            'other' => 'Other',
            'profile_photo' => 'Profile Photo',
            'upload_photo' => 'Upload or Take a Photo',
            'photo_hint' => 'Portrait photo for your profile',
            
            // Step 3: School
            'select_school' => 'Select a School',
            'school_desc' => 'Search and select the school you want to register with. You can add more schools later.',
            'search_school' => 'Search for a school...',
            'select_school_dropdown' => 'Select a school from the list',
            'school_plan' => 'Plan',
            'check_eligibility' => 'Check Eligibility',
            'basic_plan' => 'Basic Plan',
            'standard_plan' => 'Standard Plan',
            'premium_plan' => 'Premium Plan',
            'error_not_available' => 'Teacher Registration Not Available',
            'error_basic_plan' => 'This school is on the Basic plan which does not support teacher registration. Only schools with Standard or Premium plans can accept teachers.',
            'success_eligible' => 'Registration Available!',
            'success_message' => 'This school accepts teacher registrations. You can proceed to the next step.',
            'no_school_selected' => 'Please select a school first',
            
            // Step 4: Identifier
            'choose_identifier' => 'Choose a Visual Identifier',
            'identifier_desc' => 'Select a symbol to help you identify this school in your portal. This is only visible to you.',
            'identifier_info' => 'This symbol helps you quickly distinguish between schools in your dashboard',
            'lion' => 'Lion',
            'eagle' => 'Eagle',
            'books' => 'Books',
            'graduate' => 'Graduate',
            'pencil' => 'Pencil',
            'star' => 'Star',
            'school_building' => 'School',
            'globe' => 'Globe',
            'art' => 'Art',
            'science' => 'Science',
            'sports' => 'Sports',
            'music' => 'Music',
            
            // Step 5: Review
            'review_submit' => 'Review & Submit',
            'review_desc' => 'Review your information before submitting your registration request.',
            'your_profile' => 'Your Profile',
            'name' => 'Name',
            'whatsapp' => 'WhatsApp',
            'role' => 'Role',
            'emergency_contact' => 'Emergency Contact',
            'school' => 'School',
            'school_name' => 'School Name',
            'location' => 'Location',
            'plan' => 'Plan',
            'your_identifier' => 'Your Identifier',
            'next_steps' => 'Next Steps',
            'next_steps_info' => 'Your registration request will be sent to the school admin. You\'ll receive a notification once approved.',
            'data_separation' => 'After approval, you can access classes and students for this school. Your data across different schools remains completely separated.',
            'submit_registration' => 'Submit Registration',
            
            // Success Modal
            'registration_submitted' => 'Registration Submitted!',
            'submission_message' => 'Your registration request has been sent to',
            'notification_message' => 'You\'ll receive a WhatsApp notification once the school admin reviews your request.',
            'status' => 'Status',
            'pending_approval' => 'Pending Approval',
            'got_it' => 'Got it!',
            
            // Common
            'error' => 'Error',
            'success' => 'Success',
            'warning' => 'Warning',
            'info' => 'Info',
            //StudentsLoginPage
            'page_title' => 'Student Login - EduLion',
        'app_name' => 'EduLion',
        'app_subtitle' => 'Student Portal',
        'title' => 'Login',
        'subtitle' => 'Enter your credentials to access your account',
        'submit' => 'Log In',
        
        'matricule' => [
            'label' => 'Student ID',
            'placeholder' => 'Ex: 2024-042',
            'help' => 'Your student ID number is on your student card',
            'error' => 'Please enter a valid student ID',
        ],
        
        'pin' => [
            'label' => 'PIN Code',
            'placeholder' => 'Ex: v4n5h7',
            'help' => 'PIN Code: 3 letters and 3 numbers alternating (6 characters)',
            'format_title' => 'Required format: Letter-Number-Letter-Number-Letter-Number',
            'example1' => 'v4n5h7',
            'example2' => 'L2o0I4',
            'invalid1' => '1234abc',
            'invalid2' => 'abc1234',
            'error' => 'PIN must follow the format: Letter-Number-Letter-Number-Letter-Number',
            'checklist_title' => 'Rules for a secure PIN:',
            'rule1' => 'You can use uppercase or lowercase letters',
            'rule2' => 'You can have any combination',
            'rule3' => 'Choose a PIN that is hard to guess',
            'rule4' => 'Never share your PIN',
        ],
        
        'school_code' => [
            'label' => 'School Code',
            'placeholder' => 'Enter your school code',
            'help' => 'Your school\'s unique code (3 to 4 characters - provided by IT Admin)',
            'error' => 'School code must be 3 to 4 characters',
        ],
        
        'warning' => [
            'title' => 'Warning',
            'text' => 'After 5 failed attempts, your account will be temporarily locked.',
            'remaining' => 'You have',
            'attempts_singular' => 'attempt remaining',
            'attempts_plural' => 'attempts remaining',
        ],
        
        'help' => [
            'need_help' => 'Need help?',
            'reset_pin' => [
                'title' => 'Forgot PIN',
                'subtitle' => 'Reset your PIN code',
            ],
            'contact_school' => [
                'title' => 'Contact Administration',
                'subtitle' => 'To change your school code',
            ],
            'contact_it' => [
                'title' => 'EduLion IT Support',
                'subtitle' => 'Technical assistance',
            ],
        ],
        
        'locked' => [
            'title' => 'Account Temporarily Locked',
            'text' => 'You have exceeded the maximum number of login attempts (5 attempts).<br><br><strong>Please contact your school administrator to unlock your account.</strong>',
            'contact_subtitle' => 'To unlock your account',
        ],
        
        'modal' => [
            'cancel' => 'Cancel',
            'understood' => 'Understood',
            'reset' => [
                'title' => 'Reset PIN',
                'text' => 'To reset your PIN code (format: Letter-Number-Letter-Number-Letter-Number), please provide your student ID and registered email address. You will receive a temporary PIN via email.',
                'email' => 'Email',
                'button' => 'Reset',
            ],
            'school' => [
                'title' => 'Contact School',
                'text' => 'To change your school code or unlock your account, please contact your school administration directly.',
            ],
            'it' => [
                'title' => 'EduLion IT Support',
                'text' => 'Our IT support team is available to help you with login issues and technical questions.',
            ],
            'contact' => [
                'email' => 'Email',
                'phone' => 'Phone',
                'chat' => 'Chat',
                'hours' => 'Hours',
                'support' => 'Support',
                'schedule' => 'Mon-Fri 8am-5pm',
                'available_24_7' => 'Available 24/7',
                'support_24_7' => 'Mon-Sun 24/7',
            ],
        ],
        
        'footer' => [
            'copyright' => '© 2026 EduLion',
            'privacy' => 'Privacy Policy',
        ],
        
        'error' => [
            'incorrect' => 'Incorrect credentials.',
            'fill_all_fields' => 'Please fill in all fields.',
        ],
        
        'success' => [
            'reset_sent' => 'A new temporary PIN (format: Letter-Number-Letter-Number-Letter-Number) has been sent to your email address!',
        ],





  ],

  'fr' => [
    // NAV
    'nav_home'    => 'Accueil',
    'nav_pay'     => 'Payer les frais',
    'nav_contact' => 'Contact',
    'nav_about'   => 'À propos',
    'nav_demo'    => 'Démo',
    'nav_portal'  => 'Portail',
    'nav_join'    => 'Inscrire votre école',

    // DIAMOND
    'diamond_home'    => 'BIENVENUE À EDULION',
    'diamond_about'   => 'À PROPOS D’EDULION',
    'diamond_contact' => 'CONTACTEZ-NOUS',
    'diamond_paytuition' => 'PAYER LES FRAIS',
    'diamond_Portal' => 'Portail',
     'diamond_join'    => 'INSCRIRE VOTRE ÉCOLE',
     'diamond_privacy'=>'Politique de Confidentialité',


    // FOOTER
    'foot_tagline'      => 'Paiements scolaires sécurisés & communication sur une seule plateforme.',
    'foot_contact'      => 'Contact',
    'foot_explore'      => 'Explorer',
    'foot_join'         => 'Rejoindre EDULION (Écoles)',
    'foot_careers'      => 'Carrières',
    'foot_careers_link' => 'Services de carrière',
    'foot_help'         => 'Centre d’aide',

    // HOME content keys
   'home_what_title'  => 'Qu’est-ce que EDULION ?',
   'home_what_text_1' => 'EDULION est une plateforme numérique bilingue (anglais/français) conçue pour aider les écoles et les familles à gérer les paiements de scolarité et la communication scolaire en un seul endroit sécurisé. Elle remplace les reçus papier, le suivi manuel et la confusion par un processus clair et structuré, adapté même aux contextes où la connexion Internet est limitée.',
    'home_what_text_2' => 'Avec EDULION, les parents peuvent payer les frais scolaires via Mobile Money, soumettre une preuve de paiement et recevoir une confirmation claire de l’école. Les écoles peuvent vérifier les paiements, suivre les dossiers, communiquer avec les familles et gérer les accès en toute sécurité, renforçant ainsi la confiance, la transparence et une meilleure organisation pour tous.',
   'home_learn_more'  => 'En savoir plus',

    'home_for_title'  => 'Pour qui ?',
     'home_for_text_1' => 'EDULION est conçu pour les parents, les écoles et les administrateurs qui ont besoin d’un moyen fiable et organisé pour gérer les frais scolaires et la communication. Il s’adapte aussi bien aux petites qu’aux grandes écoles, sans compliquer leur fonctionnement quotidien.',
     'home_for_text_2' => 'En offrant un système commun pour les paiements, les confirmations et la communication, EDULION réduit les malentendus, fait gagner du temps et permet à chacun de comprendre clairement ce qui est attendu à chaque étape.',
     'home_for_pill_1' => 'Parents',
    'home_for_pill_2' => 'Écoles',
    'home_for_pill_3' => 'Administrateurs',

     'home_goal_title' => 'Notre objectif pour l’éducation au Cameroun',
    'home_goal_text_1' => 'Notre objectif est de simplifier la gestion des frais scolaires au Cameroun en remplaçant les systèmes papier par un processus numérique clair, sécurisé et transparent. EDULION s’appuie sur des habitudes existantes comme le Mobile Money tout en améliorant l’organisation et le suivi des paiements.',
    'home_goal_text_2' => 'En renforçant la confiance entre les écoles et les familles grâce à une confirmation claire et une meilleure communication, EDULION contribue à créer un environnement éducatif plus structuré, fiable et professionnel.',
    'home_register_school' => 'Inscrire votre école',

    'why_title' => 'Pourquoi EDULION ?',
    'why_text'  => 'Beaucoup d’écoles utilisent encore le papier et le suivi manuel. EDULION crée un flux clair : payer → preuve → vérification → confirmation. Simple, sécurisé et bilingue.',

    'btn_pay_tuition' => 'Payer les frais',
    'btn_demo'        => 'Voir la démo',
    'btn_register_school' => 'Inscrire votre école',

    'steps_title' => 'Comment ça marche',
    'steps_sub'   => 'Un parcours simple adapté au Cameroun : étapes claires, preuve claire, confirmation claire.',
    'step_1_title' => 'L’école rejoint EDULION',
    'step_1_text'  => 'L’école s’inscrit et configure les moyens de paiement et l’accès admin.',
    'step_2_title' => 'Les parents paient et envoient la preuve',
    'step_2_text'  => 'Les parents paient via Mobile Money et ajoutent un reçu ou un ID de transaction.',
    'step_3_title' => 'L’école vérifie et confirme',
    'step_3_text'  => 'L’école vérifie, met à jour le statut et le parent reçoit la confirmation.',

    'future_title' => 'Nos prochaines étapes',
    'future_1' => 'Tableaux de bord et rapports pour les écoles',
    'future_2' => 'Meilleures notifications (prêtes SMS/WhatsApp)',
    'future_3' => 'Profils élèves et organisation par année scolaire',
    'future_4' => 'Portails par rôle pour le personnel et les familles',

    'pay_title'  => 'Paiement Mobile Money simplifié',
    'pay_text'   => 'Conçu pour le Cameroun : payer avec Orange Money ou MTN MoMo et joindre la preuve pour vérification.',
    'pay_orange' => 'Orange Money',
    'pay_mtn'    => 'MTN MoMo',

//Student fillout section
'title' => 'Inscription Scolaire',
        'subtitle' => 'Complétez toutes les étapes pour inscrire votre enfant',
        'step' => 'Étape',
        'of' => 'sur',
        'complete' => 'Terminé',
        'student_info' => 'Informations de l\'Élève',
        'parent_info' => 'Informations des Parents/Tuteurs',
        'photo' => 'Photo',
        'payment' => 'Paiement',
        'select_school' => 'Sélectionnez Votre École',
        'search_school' => 'Recherchez votre école...',
        'first_name' => 'Prénom',
        'last_name' => 'Nom',
        'date_of_birth' => 'Date de Naissance',
        'class' => 'Classe',
        'phone_optional' => 'Numéro de Téléphone (Optionnel)',
        'parent1' => 'Parent 1',
        'parent2' => 'Parent 2 (Optionnel)',
        'whatsapp' => 'Numéro WhatsApp',
        'student_photo' => 'Photo Portrait de l\'Élève',
        'upload_take' => 'Télécharger ou Prendre une Photo',
        'photo_desc' => 'Photo portrait de votre enfant (JPG, PNG - Max 5MB)',
        'upload_photo' => 'Télécharger Photo',
        'take_photo' => 'Prendre Photo',
        'remove_photo' => 'Supprimer Photo',
        'photo_tips' => 'Conseils Photo: Utilisez un bon éclairage, assurez-vous que le visage de l\'enfant est clairement visible et évitez les images floues.',
        'pay_tuition' => 'Payer l\'Acompte de Scolarité',
        'school_payment' => 'Informations de Paiement de l\'École',
        'school' => 'École',
        'payment_details' => 'Détails du Paiement',
        'deposit_amount' => 'Montant de l\'Acompte (FCFA)',
        'pay_orange' => 'Payer avec Orange Money',
        'redirect_msg' => 'Vous serez redirigé pour compléter le paiement',
        'after_payment' => 'Après le Paiement',
        'confirmation_number' => 'Numéro de Confirmation Orange Money',
        'enter_confirmation' => 'Entrez le numéro de confirmation',
        'upload_screenshot' => 'Télécharger Capture d\'Écran du Dépôt',
        'upload_receipt' => 'Télécharger capture d\'écran du reçu de paiement',
        'choose_file' => 'Choisir Fichier',
        'remove' => 'Supprimer',
        'previous' => 'Précédent',
        'next' => 'Suivant',
        'submit' => 'Soumettre l\'Inscription',
        'required' => '*',
        'select_class' => 'Sélectionner la classe',
        'maternelle' => 'Maternelle',
        'cp' => 'CP',
        'ce1' => 'CE1',
        'ce2' => 'CE2',
        'cm1' => 'CM1',
        'cm2' => 'CM2',
        'info-box'=>'Au moins un parent ou tuteur est requis. Le numéro WhatsApp sera utilisé pour les communications scolaires importantes.',
        //Parent Access page
        'page_title' => 'Payer les Frais - Accès Parent',
        'main_title' => 'Payer les Frais',
        'subtitle' => 'Entrez votre numéro WhatsApp et votre code d\'accès pour continuer.',
        'whatsapp_label' => 'Numéro WhatsApp',
        'whatsapp_placeholder' => '+237 6 XX XX XX XX',
        'access_code_label' => 'Code d\'Accès',
        'access_code_placeholder' => 'ex: 2M46U ou A98I4',
        'remember_device' => 'Se souvenir de cet appareil pendant 7 jours',
        'continue_btn' => 'Continuer',
        'forgot_code' => 'Code d\'accès oublié?',
        'contact_edulion' => 'Contacter EduLion',
        'required' => '*',
        'code_format_title' => 'Format du Code d\'Accès:',
        'code_rule_1' => 'Exactement 5 caractères',
        'code_rule_2' => 'Mélange de lettres et chiffres',
        'code_rule_3' => 'Au moins 2 lettres',
        'code_rule_4' => 'Exemples: 2M46U, A98I4, XY123',
        'length_label' => 'Longueur',
        'letters_label' => 'Lettres',
        'min_letters' => 'min 2',
        'only_letters_numbers' => 'Lettres et chiffres seulement',
        'security_notice' => 'Accès sécurisé • La session expire après 10 minutes d\'inactivité',
        'first_time_info' => 'Première fois? Entrez votre numéro WhatsApp et créez un nouveau code d\'accès à 5 caractères.',
        'error_whatsapp_empty' => 'Veuillez entrer votre numéro WhatsApp',
        'error_code_empty' => 'Veuillez entrer votre code d\'accès',
        'error_code_format' => 'Veuillez vérifier le format de votre code d\'accès',
        'error_incorrect' => 'Numéro WhatsApp ou code d\'accès incorrect.',
        'error_too_many_attempts' => 'Trop de tentatives. Réessayez plus tard ou réinitialisez votre code d\'accès.',
        'error_session_expired' => 'Session expirée pour votre sécurité. Veuillez vous reconnecter.',
    
        //Login portal page
          // Existing keys
    'page_title' => 'Connexion - Edulion',
    'brand_name' => 'Edulion',
    'brand_subtitle' => 'Système de Gestion Éducative',
    'subtitle' => 'Bon retour ! Veuillez vous connecter à votre compte.',
    'login_btn' => 'Se connecter',
    'teacher_register' => 'Nouvel enseignant ? Inscrivez-vous ici',
    'footer_text' => 'En continuant, vous acceptez nos',
    'terms' => 'Conditions de Service',
    'and' => 'et',
    'privacy' => 'Politique de Confidentialité',
    'img_alt' => 'Illustration de la plateforme Edulion',
    
    // New role-based keys
    'role_label' => 'Je suis',
    'select_role' => 'Sélectionnez votre rôle',
    'role_school_admin' => 'Administrateur Scolaire',
    'role_teacher' => 'Enseignant',
    'role_staff' => 'Personnel Edulion',
    
    // WhatsApp field
    'whatsapp_label' => 'Numéro WhatsApp(4 Dernier numero)',
    'whatsapp_placeholder' => '237 645-XXXX',
    'last_4_digits' => '1234',
    
    // School code
    'school_code_label' => 'Code de l\'École',
    'school_code_placeholder' => 'Entrez le code de l\'école',
    'school_code_helper' => 'Laissez vide si enregistré sur cet appareil',
    
    // Username
    'username_label' => 'Nom d\'utilisateur',
    'username_placeholder' => 'Entrez votre nom d\'utilisateur',
    
    // PIN
    'pin_label' => 'Code PIN',
    'pin_placeholder' => 'PIN à 6 chiffres',
    'pin_helper' => 'Doit contenir 3 chiffres et 3 lettres (mélangés)',
    
    // Show/Hide toggle
    'show_btn' => 'Afficher',
    'hide_btn' => 'Masquer',
    'show_aria' => 'Afficher le PIN',
    'hide_aria' => 'Masquer le PIN',
    
    // Remember me
    'remember_me' => 'Se souvenir de moi',
    'forgot_password' => 'PIN oublié ?',
    
    // Error messages
    'error_role_required' => 'Veuillez sélectionner votre rôle',
    'error_whatsapp_required' => 'Veuillez entrer les 4 derniers chiffres de votre numéro WhatsApp',
    'error_whatsapp_invalid' => 'Veuillez entrer 4 chiffres valides',
    'error_school_code_required' => 'Le code de l\'école est requis',
    'error_username_required' => 'Le nom d\'utilisateur est requis',
    'error_pin_required' => 'Le code PIN est requis',
    'error_pin_invalid' => 'Le PIN doit contenir 6 caractères avec 3 chiffres et 3 lettres',
    
    // Success
    'validation_success' => 'Validation de connexion réussie !',


        // Scools registration page
        
            // Progress Steps
            'step_school_info' => 'Informations École',
            'step_admin_account' => 'Compte Admin',
            'step_academic_year' => 'Année Académique',
            'step_subscription' => 'Abonnement',
            'step_review' => 'Révision',
            
            // Step 1: School Information
            'school_basic_info' => 'Informations de Base de l\'École',
            'school_info_desc' => 'Fournissez les informations d\'identité de votre école. Ces détails seront utilisés pour vous identifier sur la plateforme.',
            'no_payment_alert' => 'Aucun paiement ou abonnement n\'est activé à ce stade.',
            'school_official_name' => 'Nom Officiel de l\'École',
            'required' => '*',
            'example_school_name' => 'Ex: Collège Saint-Michel',
            'hint_official_name' => 'Entrez le nom complet et officiel de votre établissement',
            'location' => 'Localisation',
            'example_location' => 'Ex: Douala, Akwa',
            'hint_location' => 'Ville et quartier',
            'main_whatsapp' => 'Numéro WhatsApp Principal',
            'example_whatsapp' => 'Ex: +237 6XX XX XX XX',
            'hint_whatsapp_main' => 'Ce numéro sera utilisé pour les communications importantes',
            'email_optional' => 'Adresse Email (Optionnel)',
            'example_email' => 'Ex: contact@college-stmichel.com',
            'hint_email' => 'Email de l\'école pour correspondance officielle',
            'next_admin_account' => 'Suivant: Compte Admin',
            
            // Step 2: Admin Account
            'create_admin_account' => 'Création du Compte Administrateur Principal',
            'admin_account_desc' => 'Cette personne sera l\'administrateur principal de l\'école. Le compte sera limité jusqu\'à l\'approbation par l\'Administrateur IT d\'EDULION.',
            'warning_limited_access' => 'Votre école existera dans le système mais n\'aura pas encore un accès complet.',
            'first_name' => 'Prénom',
            'example_first_name' => 'Ex: Jean',
            'last_name' => 'Nom',
            'example_last_name' => 'Ex: Dupont',
            'gender' => 'Genre',
            'select_option' => '-- Sélectionnez --',
            'male' => 'Masculin',
            'female' => 'Féminin',
            'role_in_school' => 'Rôle dans l\'École',
            'director' => 'Directeur/Directrice',
            'principal' => 'Principal(e)',
            'administrator' => 'Administrateur/Administratrice',
            'founder' => 'Fondateur/Fondatrice',
            'other' => 'Autre',
            'personal_whatsapp' => 'Numéro WhatsApp Personnel',
            'hint_whatsapp_personal' => 'Utilisé pour votre connexion et communications',
            'secure_access_code' => 'Code d\'Accès Sécurisé',
            'min_characters' => 'Minimum 6 caractères',
            'hint_access_code' => 'Conservez ce code en sécurité. Il sera nécessaire pour vous connecter.',
            'confirm_access_code' => 'Confirmer le Code d\'Accès',
            'retype_code' => 'Retapez le code',
            'back' => 'Retour',
            'next_academic_year' => 'Suivant: Année Académique',
            
            // Step 3: Academic Year
            'academic_year_setup' => 'Configuration de l\'Année Académique',
            'academic_year_desc' => 'Cette étape est obligatoire pour tous les plans d\'abonnement, y compris Basique. Elle garantit que les paiements de scolarité sont liés à la bonne année académique.',
            'info_year_setup' => 'Cette configuration vous permet de clôturer les anciennes années et de préparer les nouvelles avant que les parents ne commencent à payer.',
            'academic_year_name' => 'Nom de l\'Année Académique',
            'example_year' => 'Ex: 2026/2027',
            'hint_year_format' => 'Format recommandé: AAAA/AAAA',
            'active_class_period' => 'Période de Classe Active',
            'active_class_desc' => 'Période pendant laquelle les élèves sont activement en classe',
            'start_month' => 'Mois de Début',
            'end_month' => 'Mois de Fin',
            'january' => 'Janvier',
            'february' => 'Février',
            'march' => 'Mars',
            'april' => 'Avril',
            'may' => 'Mai',
            'june' => 'Juin',
            'july' => 'Juillet',
            'august' => 'Août',
            'september' => 'Septembre',
            'october' => 'Octobre',
            'november' => 'Novembre',
            'december' => 'Décembre',
            'edulion_active_period' => 'Période Active EDULION',
            'edulion_period_desc' => 'Période étendue incluant la préparation et la clôture (peut commencer plus tôt et finir plus tard)',
            'why_this_setup' => 'Pourquoi cette configuration?',
            'setup_reason' => 'La période EDULION plus longue permet de:',
            'reason_early_payments' => 'Recevoir les paiements anticipés de scolarité',
            'reason_prepare_classes' => 'Préparer les classes avant la rentrée',
            'reason_proper_closure' => 'Clôturer correctement l\'année après la fin des cours',
            'next_subscription' => 'Suivant: Sélection d\'Abonnement',
            
            // Step 4: Subscription
            'choose_subscription' => 'Choisissez Votre Plan d\'Abonnement',
            'subscription_desc' => 'Sélectionnez le plan qui correspond aux besoins de votre école. Le plan sera sauvegardé mais pas activé immédiatement.',
            'recommendation_title' => 'Recommandation EDULION:',
            'recommendation_text' => 'Commencez votre abonnement en août pour pouvoir préparer les classes, assigner les enseignants et organiser vos dossiers avant le début de l\'année académique.',
            'basic_plan' => 'Basique',
            'standard_plan' => 'Standard',
            'premium_plan' => 'Premium',
            'per_month' => '/mois',
            'basic_desc' => 'Gestion des paiements de scolarité uniquement',
            'standard_desc' => 'Organisation du personnel et gestion d\'équipe',
            'premium_desc' => 'Système numérique complet avec automatisation',
            'payment_management' => 'Gestion des paiements',
            'student_parent_info' => 'Informations élèves/parents',
            'no_teachers' => 'Pas d\'enseignants',
            'no_announcements' => 'Pas d\'annonces',
            'all_basic_features' => 'Tout du plan Basique',
            'teacher_registration' => 'Inscription enseignants',
            'staff_accounts' => 'Comptes du personnel',
            'internal_announcements' => 'Annonces internes',
            'all_standard_features' => 'Tout du plan Standard',
            'whatsapp_sms_auto' => 'WhatsApp/SMS automatiques',
            'attendance_system' => 'Système de présence',
            'advanced_reports' => 'Rapports avancés',
            'select_basic' => 'Choisir Basique',
            'select_standard' => 'Choisir Standard',
            'select_premium' => 'Choisir Premium',
            'selected_plan' => 'Plan Sélectionné:',
            'next_review' => 'Suivant: Révision',
            
            // Step 5: Review
            'review_submission' => 'Révision et Soumission',
            'review_desc' => 'Vérifiez toutes vos informations avant de soumettre votre demande d\'inscription.',
            'school_information' => 'Informations de l\'École',
            'name' => 'Nom:',
            'whatsapp' => 'WhatsApp:',
            'email' => 'Email:',
            'edit' => 'Modifier',
            'admin_account' => 'Compte Administrateur',
            'full_name' => 'Nom complet:',
            'role' => 'Rôle:',
            'academic_year' => 'Année Académique',
            'year' => 'Année:',
            'class_period' => 'Période de classe:',
            'edulion_period' => 'Période EDULION:',
            'subscription_plan' => 'Plan d\'Abonnement',
            'chosen_plan' => 'Plan choisi:',
            'monthly_price' => 'Prix mensuel:',
            'next_steps' => 'Prochaines Étapes',
            'step_it_review' => 'Révision par l\'IT Admin:',
            'step_it_review_desc' => 'L\'Administrateur IT d\'EDULION examinera les détails de votre école, la configuration académique et le plan sélectionné.',
            'step_approval' => 'Notification d\'Approbation:',
            'step_approval_desc' => 'Une fois approuvé, vous recevrez des instructions pour effectuer votre paiement mensuel d\'abonnement via Orange Money.',
            'step_proof' => 'Soumission de Preuve:',
            'step_proof_desc' => 'Vous soumettrez la preuve de paiement qui apparaîtra dans la liste financière de l\'IT Admin pour vérification.',
            'step_activation' => 'Activation Complète:',
            'step_activation_desc' => 'Après confirmation du paiement, votre école aura un accès complet selon le plan sélectionné.',
            'accept_terms' => 'J\'accepte les',
            'terms_of_use' => 'Conditions d\'Utilisation',
            'and' => 'et la',
            'privacy_policy' => 'Politique de Confidentialité',
            'of_edulion' => 'd\'EDULION',
            'submit_registration' => 'Soumettre l\'Inscription',
            
            // Success Modal
            'registration_success' => 'Inscription Soumise avec Succès!',
            'request_sent' => 'Votre demande d\'inscription a été envoyée à l\'équipe EDULION.',
            'current_status' => 'Statut actuel:',
            'pending_approval' => 'En attente d\'approbation',
            'whatsapp_notification' => 'Vous recevrez une notification WhatsApp une fois que l\'Administrateur IT aura examiné votre demande.',
            'understood' => 'Compris',
            
            // Common
            'fcfa' => 'FCFA',
            'not_provided' => 'Non fourni',

       //About page
          'hero_title' => 'À Propos d\'EduLion',
            'hero_subtitle' => 'Autonomiser l\'Éducation par la Technologie',
            'mission_title' => 'Notre Mission',
            'mission_text_1' => 'EDULION facilite le paiement de la scolarité de manière simple, sécurisée et transparente. Notre plateforme aide les parents à payer avec confiance tout en permettant aux écoles de suivre les paiements facilement et de limiter les erreurs. Chaque transaction est clairement identifiée afin que les élèves restent concentrés sur l\'apprentissage.',
            'mission_text_2' => 'Au-delà des paiements, EDULION renforce la communication entre les familles et les écoles. Nous soutenons une expérience scolaire moderne où les informations importantes, les rappels et les mises à jour peuvent être partagés rapidement et de manière fiable. Notre objectif est de construire la confiance grâce à la clarté et à une expérience numérique cohérente.',
            'vision_title' => 'Notre Vision',
            'vision_text_1' => 'EDULION imagine une expérience scolaire numérique connectée où les élèves, les enseignants et les familles interagissent au-delà des paiements. Notre vision est de créer une plateforme qui soutient la vie scolaire quotidienne en permettant aux élèves d\'accéder à leurs cours, à leur progression académique et aux informations essentielles de l\'école.',
            'vision_text_2' => 'À mesure qu\'EDULION évolue, nous souhaitons renforcer les relations entre les écoles et les familles grâce à une technologie favorisant la communication, la responsabilité et la confiance. En simplifiant les processus administratifs et en améliorant l\'accès à l\'information, EDULION aide les écoles à se concentrer sur l\'essentiel : l\'éducation, le développement et la réussite des élèves.',
            'values_title' => 'Nos Valeurs',
            'value_1_title' => 'Transparence',
            'value_1_text' => 'Communication claire et honnête dans chaque transaction',
            'value_2_title' => 'Sécurité',
            'value_2_text' => 'Protection des données des familles et des écoles',
            'value_3_title' => 'Innovation',
            'value_3_text' => 'Solutions modernes pour une éducation moderne',
            'value_4_title' => 'Communauté',
            'value_4_text' => 'Connecter les écoles, les familles et les élèves',
            'cta_title' => 'Prêt à Transformer Votre École?',
            'cta_subtitle' => 'Rejoignez des centaines d\'écoles utilisant déjà EduLion',
            'cta_button' => 'Commencer',
            'mission_alt' => 'Mission d\'EduLion',
            'vision_alt' => 'Notre Vision pour l\'Éducation',

            // Teachers Registration page
            // Header
            'site_name' => 'EDULION',
            'teacher_registration' => 'Portail d\'Inscription des Enseignants',
            'language_en' => 'EN',
            'language_fr' => 'FR',
            
            // Progress Steps
            'step_account' => 'Compte',
            'step_profile' => 'Profil',
            'step_school' => 'École',
            'step_identifier' => 'Identifiant',
            'step_review' => 'Révision',
            
            // Step 1: Account
            'create_account' => 'Créez Votre Compte',
            'account_desc' => 'Créez un compte qui fonctionne pour toutes les écoles. Votre numéro WhatsApp et PIN seront utilisés pour la connexion.',
            'account_info' => 'Ce compte reste le même pour toutes les écoles. Vous n\'avez besoin de vous inscrire qu\'une seule fois!',
            'whatsapp_number' => 'Numéro WhatsApp',
            'required' => '*',
            'whatsapp_placeholder' => '+237 6XX XX XX XX',
            'whatsapp_hint' => 'Ce sera votre nom d\'utilisateur de connexion',
            'create_pin' => 'Créer un Code d\'Accès (PIN)',
            'pin_placeholder' => 'Minimum 6 caractères',
            'pin_hint' => 'Gardez ceci en sécurité - vous l\'utiliserez pour vous connecter',
            'confirm_pin' => 'Confirmer le Code d\'Accès',
            'confirm_pin_placeholder' => 'Ressaisissez votre PIN',
            'continue' => 'Continuer',
            'back' => 'Retour',
            
            // Step 2: Profile
            'complete_profile' => 'Complétez Votre Profil',
            'profile_desc' => 'Ces informations sont enregistrées dans votre compte et partagées avec toutes les écoles avec lesquelles vous travaillez.',
            'first_name' => 'Prénom',
            'first_name_placeholder' => 'Entrez votre prénom',
            'last_name' => 'Nom',
            'last_name_placeholder' => 'Entrez votre nom',
            'gender' => 'Genre',
            'select_option' => '-- Sélectionnez --',
            'male' => 'Masculin',
            'female' => 'Féminin',
            'teaching_role' => 'Rôle d\'Enseignement',
            'teacher' => 'Enseignant(e)',
            'assistant_teacher' => 'Assistant(e) Enseignant(e)',
            'substitute_teacher' => 'Enseignant(e) Remplaçant(e)',
            'private_tutor' => 'Tuteur/Tutrice Privé(e)',
            'emergency_contact_name' => 'Nom du Contact d\'Urgence',
            'emergency_name_placeholder' => 'Nom complet',
            'emergency_contact_phone' => 'Téléphone du Contact d\'Urgence',
            'emergency_phone_placeholder' => '+237 6XX XX XX XX',
            'relationship_emergency' => 'Relation avec le Contact d\'Urgence',
            'spouse' => 'Conjoint(e)',
            'parent' => 'Parent',
            'sibling' => 'Frère/Sœur',
            'friend' => 'Ami(e)',
            'other' => 'Autre',
            'profile_photo' => 'Photo de Profil',
            'upload_photo' => 'Télécharger ou Prendre une Photo',
            'photo_hint' => 'Photo portrait pour votre profil',
            
            // Step 3: School
            'select_school' => 'Sélectionnez une École',
            'school_desc' => 'Recherchez et sélectionnez l\'école avec laquelle vous souhaitez vous inscrire. Vous pourrez ajouter d\'autres écoles plus tard.',
            'search_school' => 'Rechercher une école...',
            'select_school_dropdown' => 'Sélectionnez une école dans la liste',
            'school_plan' => 'Plan',
            'check_eligibility' => 'Vérifier l\'Éligibilité',
            'basic_plan' => 'Plan Basique',
            'standard_plan' => 'Plan Standard',
            'premium_plan' => 'Plan Premium',
            'error_not_available' => 'Inscription des Enseignants Non Disponible',
            'error_basic_plan' => 'Cette école est sur le plan Basique qui ne supporte pas l\'inscription des enseignants. Seules les écoles avec les plans Standard ou Premium peuvent accepter des enseignants.',
            'success_eligible' => 'Inscription Disponible!',
            'success_message' => 'Cette école accepte les inscriptions des enseignants. Vous pouvez passer à l\'étape suivante.',
            'no_school_selected' => 'Veuillez d\'abord sélectionner une école',
            
            // Step 4: Identifier
            'choose_identifier' => 'Choisissez un Identifiant Visuel',
            'identifier_desc' => 'Sélectionnez un symbole pour vous aider à identifier cette école dans votre portail. Ceci n\'est visible que par vous.',
            'identifier_info' => 'Ce symbole vous aide à distinguer rapidement les écoles dans votre tableau de bord',
            'lion' => 'Lion',
            'eagle' => 'Aigle',
            'books' => 'Livres',
            'graduate' => 'Diplômé',
            'pencil' => 'Crayon',
            'star' => 'Étoile',
            'school_building' => 'École',
            'globe' => 'Globe',
            'art' => 'Art',
            'science' => 'Science',
            'sports' => 'Sports',
            'music' => 'Musique',
            
            // Step 5: Review
            'review_submit' => 'Révision et Soumission',
            'review_desc' => 'Vérifiez vos informations avant de soumettre votre demande d\'inscription.',
            'your_profile' => 'Votre Profil',
            'name' => 'Nom',
            'whatsapp' => 'WhatsApp',
            'role' => 'Rôle',
            'emergency_contact' => 'Contact d\'Urgence',
            'school' => 'École',
            'school_name' => 'Nom de l\'École',
            'location' => 'Localisation',
            'plan' => 'Plan',
            'your_identifier' => 'Votre Identifiant',
            'next_steps' => 'Prochaines Étapes',
            'next_steps_info' => 'Votre demande d\'inscription sera envoyée à l\'administrateur de l\'école. Vous recevrez une notification une fois approuvée.',
            'data_separation' => 'Après approbation, vous pourrez accéder aux classes et aux élèves de cette école. Vos données entre les différentes écoles restent complètement séparées.',
            'submit_registration' => 'Soumettre l\'Inscription',
            
            // Success Modal
            'registration_submitted' => 'Inscription Soumise!',
            'submission_message' => 'Votre demande d\'inscription a été envoyée à',
            'notification_message' => 'Vous recevrez une notification WhatsApp une fois que l\'administrateur de l\'école aura examiné votre demande.',
            'status' => 'Statut',
            'pending_approval' => 'En Attente d\'Approbation',
            'got_it' => 'Compris!',
            
            // Common
            'error' => 'Erreur',
            'success' => 'Succès',
            'warning' => 'Avertissement',
            'info' => 'Info',
           //StudentsLogin
           'page_title' => 'Connexion Étudiant - EduLion',
        'app_name' => 'EduLion',
        'app_subtitle' => 'Portail Étudiant',
        'title' => 'Connexion',
        'subtitle' => 'Entrez vos identifiants pour accéder à votre compte',
        'submit' => 'Se Connecter',
        
        'matricule' => [
            'label' => 'Matricule',
            'placeholder' => 'Ex: 2024-042',
            'help' => 'Votre numéro de matricule se trouve sur votre carte d\'étudiant',
            'error' => 'Veuillez entrer un matricule valide',
        ],
        
        'pin' => [
            'label' => 'Code PIN',
            'placeholder' => 'Ex: v4n5h7',
            'help' => 'Code PIN: 3 lettres et 3 chiffres en alternance (6 caractères)',
            'format_title' => 'Format requis: Lettre-Chiffre-Lettre-Chiffre-Lettre-Chiffre',
            'example1' => 'v4n5h7',
            'example2' => 'L2o0I4',
            'invalid1' => '1234abc',
            'invalid2' => 'abc1234',
            'error' => 'Le PIN doit suivre le format: Lettre-Chiffre-Lettre-Chiffre-Lettre-Chiffre',
            'checklist_title' => 'Règles pour un PIN sécurisé:',
            'rule1' => 'Vous pouvez utiliser des lettres majuscules ou minuscules',
            'rule2' => 'Vous pouvez avoir n\'importe quelle combinaison',
            'rule3' => 'Choisissez un PIN difficile à deviner',
            'rule4' => 'Ne partagez jamais votre PIN',
        ],
        
        'school_code' => [
            'label' => 'Code École',
            'placeholder' => 'Entrez le code de votre école',
            'help' => 'Le code unique de votre établissement (3 à 4 caractères - fourni par l\'IT Admin)',
            'error' => 'Le code école doit contenir 3 à 4 caractères',
        ],
        
        'warning' => [
            'title' => 'Attention',
            'text' => 'Après 5 tentatives échouées, votre compte sera temporairement bloqué.',
            'remaining' => 'Il vous reste',
            'attempts_singular' => 'tentative',
            'attempts_plural' => 'tentatives',
        ],
        
        'help' => [
            'need_help' => 'Besoin d\'aide ?',
            'reset_pin' => [
                'title' => 'PIN Oublié',
                'subtitle' => 'Réinitialisez votre code PIN',
            ],
            'contact_school' => [
                'title' => 'Contacter l\'Administration',
                'subtitle' => 'Pour changer votre code école',
            ],
            'contact_it' => [
                'title' => 'Support IT EduLion',
                'subtitle' => 'Assistance technique',
            ],
        ],
        
        'locked' => [
            'title' => 'Compte Temporairement Bloqué',
            'text' => 'Vous avez dépassé le nombre maximum de tentatives de connexion (5 tentatives).<br><br><strong>Veuillez contacter l\'administrateur de votre école pour débloquer votre compte.</strong>',
            'contact_subtitle' => 'Pour débloquer votre compte',
        ],
        
        'modal' => [
            'cancel' => 'Annuler',
            'understood' => 'Compris',
            'reset' => [
                'title' => 'Réinitialiser le PIN',
                'text' => 'Pour réinitialiser votre code PIN (format: Lettre-Chiffre-Lettre-Chiffre-Lettre-Chiffre), veuillez fournir votre matricule et votre adresse email enregistrée. Vous recevrez un nouveau PIN temporaire par email.',
                'email' => 'Email',
                'button' => 'Réinitialiser',
            ],
            'school' => [
                'title' => 'Contacter l\'École',
                'text' => 'Pour modifier votre code école ou débloquer votre compte, veuillez contacter directement l\'administration de votre établissement.',
            ],
            'it' => [
                'title' => 'Support IT EduLion',
                'text' => 'Notre équipe de support technique IT est disponible pour vous aider avec les problèmes de connexion et les questions techniques.',
            ],
            'contact' => [
                'email' => 'Email',
                'phone' => 'Téléphone',
                'chat' => 'Chat',
                'hours' => 'Horaires',
                'support' => 'Support',
                'schedule' => 'Lun-Ven 8h-17h',
                'available_24_7' => 'Disponible 24/7',
                'support_24_7' => 'Lun-Dim 24h/24',
            ],
        ],
        
        'footer' => [
            'copyright' => '© 2026 EduLion',
            'privacy' => 'Politique de Confidentialité',
        ],
        
        'error' => [
            'incorrect' => 'Identifiants incorrects.',
            'fill_all_fields' => 'Veuillez remplir tous les champs.',
        ],
        
        'success' => [
            'reset_sent' => 'Un nouveau PIN temporaire (format: Lettre-Chiffre-Lettre-Chiffre-Lettre-Chiffre) a été envoyé à votre adresse email!',
        ],

  ],

];

/* 4) Final UI set */
$UI = $T[$lang] ?? $T['en'];

/* 5) Safe translation helper (NO redeclare, consistent everywhere) */
if (!function_exists('t')) {
  function t(string $key, string $fallback = ''): string {
    global $UI;
    $val = $UI[$key] ?? $fallback;
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
  }
}

// Schools data
$schools = [
    ['name' => 'École Primaire Les Palmiers', 'payment' => 'Orange Money: 77 123 45 67'],
    ['name' => 'Collège Saint-Michel', 'payment' => 'Orange Money: 77 234 56 78'],
    ['name' => 'Lycée Moderne de Yaoundé', 'payment' => 'Orange Money: 77 345 67 89'],
    ['name' => 'International School of Douala', 'payment' => 'Bank Account: 1234567890']
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form data here
    $data = [
        'school' => $_POST['school'] ?? '',
        'student_first_name' => $_POST['student_first_name'] ?? '',
        'student_last_name' => $_POST['student_last_name'] ?? '',
        'date_of_birth' => $_POST['date_of_birth'] ?? '',
        'class' => $_POST['class'] ?? '',
        'student_phone' => $_POST['student_phone'] ?? '',
        'parent1_first_name' => $_POST['parent1_first_name'] ?? '',
        'parent1_last_name' => $_POST['parent1_last_name'] ?? '',
        'parent1_whatsapp' => $_POST['parent1_whatsapp'] ?? '',
        'parent2_first_name' => $_POST['parent2_first_name'] ?? '',
        'parent2_last_name' => $_POST['parent2_last_name'] ?? '',
        'parent2_whatsapp' => $_POST['parent2_whatsapp'] ?? '',
        'deposit_amount' => $_POST['deposit_amount'] ?? '',
        'confirmation_number' => $_POST['confirmation_number'] ?? ''
        
    ];
    
    // Handle file uploads
    $student_photo = $_FILES['student_photo'] ?? null;
    $payment_receipt = $_FILES['payment_receipt'] ?? null;
  }
