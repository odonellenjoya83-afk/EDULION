<?php
require_once 'db_config.php';
require_once 'translations.php';

// Get next available school code

$query = "SELECT school_code FROM schools ORDER BY school_code DESC LIMIT 1";
$result = $conn->query($query);
$next_code = '1001';
if ($result && $result->num_rows > 0) {
    $last_code = $result->fetch_assoc()['school_code'];
    $next_code = str_pad((int)$last_code + 1, 4, '0', STR_PAD_LEFT);
}

// School types
$school_types = [
    'elementary' => $lang === 'en' ? 'Elementary/Primary School' : 'École Primaire',
    'college' => $lang === 'en' ? 'Collège (Middle School)' : 'Collège',
    'high_school' => $lang === 'en' ? 'High School/Lycée' : 'Lycée',
    'technical' => $lang === 'en' ? 'Lycée Technique' : 'Lycée Technique',
    'university' => $lang === 'en' ? 'University' : 'Université',
    'formation' => $lang === 'en' ? 'Training School' : 'École de Formation',
    'maternelle' => $lang === 'en' ? 'Kindergarten' : 'École Maternelle',
];

// Cameroon regions
$regions = ['Centre', 'Littoral', 'Ouest', 'Nord', 'Sud', 'Est', 'Adamaoua', 'Nord-Ouest', 'Sud-Ouest', 'Extrême-Nord'];

// Banks
$banks = ['Afriland First Bank', 'Ecobank Cameroun', 'SGBC', 'UBC', 'CBC', 'Standard Chartered', 'Banque Atlantique', 'BICEC'];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <title>EDULION - <?php echo $lang === 'en' ? 'Add New School' : 'Ajouter Nouvelle École'; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background: #f8fafc;
            padding: 2rem;
            font-size: 14px;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        
        /* Header */
        .page-header {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-header h1 { font-size: 2rem; color: #1e40af; margin-bottom: 0.5rem; }
        .page-header p { color: #6b7280; }
        
        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-blue { background: #2563eb; color: white; }
        .btn-blue:hover { background: #1e40af; }
        .btn-green { background: #10b981; color: white; }
        .btn-green:hover { background: #059669; }
        .btn-gold { background: #f59e0b; color: white; }
        .btn-gold:hover { background: #d97706; }
        .btn-gray { background: #6b7280; color: white; }
        .btn-gray:hover { background: #4b5563; }
        
        /* Sections */
        .section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 2px solid #e5e7eb;
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e5e7eb;
        }
        .subsection-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #374151;
            margin: 1.5rem 0 1rem;
        }
        
        /* Form Fields */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .form-field { margin-bottom: 1rem; }
        .form-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
        }
        .form-field label .required { color: #ef4444; margin-left: 0.25rem; }
        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .form-field input:focus,
        .form-field select:focus,
        .form-field textarea:focus {
            outline: none;
            border-color: #2563eb;
        }
        .form-field .help-text {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }
        
        /* School Code Box */
        .code-box {
            background: linear-gradient(135deg, #dbeafe, white);
            padding: 1.5rem;
            border-radius: 10px;
            border: 3px solid #2563eb;
            margin-bottom: 2rem;
        }
        .code-display {
            background: #1e40af;
            color: white;
            padding: 1rem;
            border-radius: 0.5rem;
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin: 1rem 0;
        }
        .code-input {
            font-size: 1.5rem !important;
            font-weight: bold !important;
            text-align: center !important;
            letter-spacing: 0.1rem;
        }
        
        /* PIN Field */
        .pin-input {
            font-size: 1.25rem !important;
            font-weight: bold !important;
            letter-spacing: 0.2rem !important;
            text-align: center !important;
            text-transform: uppercase;
        }
        .pin-rules {
            background: #fef3c7;
            padding: 0.75rem;
            border-radius: 0.5rem;
            border-left: 3px solid #f59e0b;
            margin-top: 0.5rem;
        }
        .pin-rules ul {
            margin-left: 1.25rem;
            font-size: 0.875rem;
            color: #92400e;
        }
        
        /* Info Box */
        .info-box {
            background: #dbeafe;
            padding: 1rem;
            border-radius: 0.5rem;
            border-left: 4px solid #2563eb;
            margin-bottom: 1.5rem;
        }
        .info-box p { color: #1e40af; font-size: 0.875rem; }
        .warning-box {
            background: #fef3c7;
            padding: 1rem;
            border-radius: 0.5rem;
            border-left: 4px solid #f59e0b;
            margin-top: 1rem;
        }
        .warning-box p { color: #92400e; font-size: 0.875rem; }
        
        /* Accordion */
        .accordion {
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        .accordion-header {
            background: #f3f4f6;
            padding: 1rem;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }
        .accordion-header:hover { background: #e5e7eb; }
        .accordion-header.active {
            background: #dbeafe;
            color: #1e40af;
        }
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .accordion-content.active {
            max-height: 2000px;
            padding: 1.5rem;
            border-top: 2px solid #e5e7eb;
        }
        .accordion-icon { transition: transform 0.3s; }
        .accordion-header.active .accordion-icon { transform: rotate(180deg); }
        
        /* Payment Account Card */
        .payment-account {
            background: #f9fafb;
            padding: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
            margin-bottom: 1rem;
        }
        .payment-account h4 { color: #374151; margin-bottom: 1rem; }
        
        /* Subscription Plans */
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .plan-card {
            border: 3px solid;
            border-radius: 10px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .plan-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .plan-card.selected { box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.3); }
        .plan-core {
            border-color: #10b981;
            background: linear-gradient(135deg, #d1fae5, white);
        }
        .plan-standard {
            border-color: #2563eb;
            background: linear-gradient(135deg, #dbeafe, white);
        }
        .plan-premium {
            border-color: #f59e0b;
            background: linear-gradient(135deg, #fef3c7, white);
        }
        .plan-price {
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0.75rem 0;
        }
        
        /* Feature Cards */
        .features-card {
            border: 3px solid;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .features-card.core {
            border-color: #10b981;
            background: linear-gradient(135deg, #d1fae5, white);
        }
        .features-card.standard {
            border-color: #2563eb;
            background: linear-gradient(135deg, #dbeafe, white);
        }
        .features-card.premium {
            border-color: #f59e0b;
            background: linear-gradient(135deg, #fef3c7, white);
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 0.75rem;
            margin-top: 1rem;
        }
        .feature-item {
            background: #f9fafb;
            padding: 0.75rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .feature-item input[type="checkbox"] {
            width: 1.25rem;
            height: 1.25rem;
            cursor: pointer;
        }
        .feature-item label {
            margin: 0;
            cursor: pointer;
            font-weight: normal;
        }
        
        /* Action Buttons */
        .form-actions {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .form-actions .btn {
            font-size: 1.125rem;
            padding: 1rem 2rem;
            margin: 0.5rem;
        }
        
        /* Checkbox */
        .checkbox-field {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0.75rem 0;
        }
        .checkbox-field input[type="checkbox"] {
            width: 1.25rem;
            height: 1.25rem;
            cursor: pointer;
        }
        .checkbox-field label {
            margin: 0;
            cursor: pointer;
            font-weight: normal;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .form-grid,
            .form-grid-3 { grid-template-columns: 1fr; }
            .plans-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            body { padding: 1rem; }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
     <?php require_once __DIR__ . '/ITAdmin_header.php'; ?>
 <div class="main-container">

    <?php require_once __DIR__ . '/ITAdmin_sidebar.php'; ?>

    <main class="main-content">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h1>➕ <?php echo $lang === 'en' ? 'Add New School' : 'Ajouter Nouvelle École'; ?></h1>
                <p><?php echo $lang === 'en' ? 'Register a new school in the EDULION system' : 'Enregistrer une nouvelle école dans le système EDULION'; ?></p>
            </div>
            <div>
                <a href="manage_schools.php" class="btn btn-gray">← <?php echo $lang === 'en' ? 'Back' : 'Retour'; ?></a>
            </div>
        </div>

        <form id="addSchoolForm" method="POST" action="save_school.php">
            
            <!-- SECTION 1: SCHOOL INFORMATION -->
            <div class="section">
                <div class="section-title">🏫 <?php echo $lang === 'en' ? 'School Information' : 'Informations École'; ?></div>
                
                <!-- School Code -->
                <div class="code-box">
                    <h4 style="color: #1e40af; margin-bottom: 1rem;">🔢 <?php echo $lang === 'en' ? 'School Code Assignment (3-4 Digits)' : 'Attribution Code École (3-4 Chiffres)'; ?></h4>
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Enter School Code' : 'Entrer Code École'; ?> <span class="required">*</span></label>
                            <input type="text" name="school_code" id="school_code" class="code-input" maxlength="4" required pattern="[0-9]{3,4}">
                            <p class="help-text">💡 <?php echo $lang === 'en' ? 'Enter a unique 3 or 4 digit code' : 'Entrer un code unique de 3 ou 4 chiffres'; ?></p>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Next Available Code' : 'Prochain Code Disponible'; ?></label>
                            <div class="code-display"><?php echo $next_code; ?></div>
                            <button type="button" class="btn btn-blue" style="width: 100%;" onclick="document.getElementById('school_code').value='<?php echo $next_code; ?>'">
                                <?php echo $lang === 'en' ? 'Use This Code' : 'Utiliser Ce Code'; ?>
                            </button>
                        </div>
                    </div>
                    <div class="warning-box">
                        <p><strong>⚠️ <?php echo $lang === 'en' ? 'Important' : 'Important'; ?>:</strong> 
                        <?php echo $lang === 'en' ? 'School code must be unique and cannot be changed later' : 'Le code école doit être unique et ne peut pas être modifié plus tard'; ?></p>
                    </div>
                </div>

                <!-- Basic Information -->
                <div class="form-grid">
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'School Name' : 'Nom École'; ?> <span class="required">*</span></label>
                        <input type="text" name="school_name" required>
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'School Type' : 'Type École'; ?> <span class="required">*</span></label>
                        <select name="school_type" required>
                            <option value="">-- <?php echo $lang === 'en' ? 'Select' : 'Sélectionner'; ?> --</option>
                            <?php foreach ($school_types as $value => $label): ?>
                                <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Registration Number (Optional)' : 'Numéro Enregistrement (Optionnel)'; ?></label>
                        <input type="text" name="registration_number">
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Student Capacity (Optional)' : 'Capacité Étudiants (Optionnel)'; ?></label>
                        <input type="number" name="student_capacity" min="0">
                    </div>
                </div>

                <!-- Contact Information -->
                <h3 class="subsection-title">📧 <?php echo $lang === 'en' ? 'Contact Information' : 'Informations Contact'; ?></h3>
                
                <div class="form-grid">
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Email (Optional)' : 'Email (Optionnel)'; ?></label>
                        <input type="email" name="school_email">
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Phone Number' : 'Numéro Téléphone'; ?> <span class="required">*</span></label>
                        <input type="tel" name="school_phone" required placeholder="+237 XXX XXX XXX">
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Alternative Phone (Optional)' : 'Téléphone Alternatif (Optionnel)'; ?></label>
                        <input type="tel" name="school_alt_phone" placeholder="+237 XXX XXX XXX">
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Website (Optional)' : 'Site Web (Optionnel)'; ?></label>
                        <input type="url" name="school_website" placeholder="https://">
                    </div>
                </div>

                <!-- Address -->
                <h3 class="subsection-title">📍 <?php echo $lang === 'en' ? 'Address Information' : 'Informations Adresse'; ?></h3>
                
                <div class="form-field">
                    <label><?php echo $lang === 'en' ? 'Street Address' : 'Adresse Rue'; ?></label>
                    <textarea name="street_address" rows="2"></textarea>
                </div>
                
                <div class="form-grid-3">
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'City' : 'Ville'; ?> <span class="required">*</span></label>
                        <input type="text" name="city" required>
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Region' : 'Région'; ?> <span class="required">*</span></label>
                        <select name="region" required>
                            <option value="">-- <?php echo $lang === 'en' ? 'Select' : 'Sélectionner'; ?> --</option>
                            <?php foreach ($regions as $region): ?>
                                <option value="<?php echo $region; ?>"><?php echo $region; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Postal Code (Optional)' : 'Code Postal (Optionnel)'; ?></label>
                        <input type="text" name="postal_code">
                    </div>
                </div>
            </div>

            <!-- SECTION 2: ADMIN INFORMATION -->
            <div class="section">
                <div class="section-title">👤 <?php echo $lang === 'en' ? 'School Admin Account' : 'Compte Admin École'; ?></div>
                
                <div class="form-grid">
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'First Name' : 'Prénom'; ?> <span class="required">*</span></label>
                        <input type="text" name="admin_first_name" required>
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Last Name' : 'Nom'; ?> <span class="required">*</span></label>
                        <input type="text" name="admin_last_name" required>
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Email (Optional)' : 'Email (Optionnel)'; ?></label>
                        <input type="email" name="admin_email">
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Phone Number' : 'Numéro Téléphone'; ?> <span class="required">*</span></label>
                        <input type="tel" name="admin_phone" required placeholder="+237 XXX XXX XXX">
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'WhatsApp Number' : 'Numéro WhatsApp'; ?> <span class="required">*</span></label>
                        <input type="tel" name="admin_whatsapp" id="admin_whatsapp" required placeholder="+237 6XX XXX XXX">
                        <p class="help-text">💬 <?php echo $lang === 'en' ? 'Used for login and notifications' : 'Utilisé pour connexion et notifications'; ?></p>
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'National ID (Optional)' : 'Carte Identité (Optionnel)'; ?></label>
                        <input type="text" name="admin_national_id">
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Position/Title' : 'Poste/Titre'; ?></label>
                        <select name="admin_position">
                            <option value="">-- <?php echo $lang === 'en' ? 'Select' : 'Sélectionner'; ?> --</option>
                            <option value="principal"><?php echo $lang === 'en' ? 'Principal' : 'Proviseur'; ?></option>
                            <option value="director"><?php echo $lang === 'en' ? 'Director' : 'Directeur'; ?></option>
                            <option value="administrator"><?php echo $lang === 'en' ? 'Administrator' : 'Administrateur'; ?></option>
                        </select>
                    </div>
                </div>

                <!-- Login Credentials -->
                <h3 class="subsection-title">🔐 <?php echo $lang === 'en' ? 'Login Credentials' : 'Identifiants Connexion'; ?></h3>
                
                <div class="info-box">
                    <p><strong>ℹ️ <?php echo $lang === 'en' ? 'Login Method' : 'Méthode Connexion'; ?>:</strong> 
                    <?php echo $lang === 'en' ? 'The admin will use their WhatsApp number as their primary login credential' : 'L\'admin utilisera son numéro WhatsApp comme identifiant principal'; ?></p>
                </div>
                
                <div class="form-grid">
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Username (Optional)' : 'Nom Utilisateur (Optionnel)'; ?></label>
                        <input type="text" name="admin_username">
                        <p class="help-text"><?php echo $lang === 'en' ? 'Leave empty to use WhatsApp number' : 'Laisser vide pour utiliser numéro WhatsApp'; ?></p>
                    </div>
                    
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Temporary PIN (6 Digits)' : 'PIN Temporaire (6 Caractères)'; ?> <span class="required">*</span></label>
                        <input type="text" name="admin_pin" id="admin_pin" class="pin-input" maxlength="6" required>
                        <button type="button" class="btn btn-blue" style="width: 100%; margin-top: 0.5rem;" onclick="generateMixedPin()">
                            🎲 <?php echo $lang === 'en' ? 'Auto-Generate Mixed PIN' : 'Générer PIN Mixte'; ?>
                        </button>
                        <div class="pin-rules">
                            <strong><?php echo $lang === 'en' ? 'PIN Rules' : 'Règles PIN'; ?>:</strong>
                            <ul>
                                <li><?php echo $lang === 'en' ? 'Exactly 6 characters (3 letters + 3 numbers)' : 'Exactement 6 caractères (3 lettres + 3 chiffres)'; ?></li>
                                <li><?php echo $lang === 'en' ? 'Must be MIXED (not abc123 or 123abc)' : 'Doit être MIXTE (pas abc123 ou 123abc)'; ?></li>
                                <li><?php echo $lang === 'en' ? 'Example' : 'Exemple'; ?>: <strong>a3b9c2</strong>, <strong>5k8p2m</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="checkbox-field">
                    <input type="checkbox" name="force_password_change" value="1" checked>
                    <label><?php echo $lang === 'en' ? 'Force PIN change on first login' : 'Forcer changement PIN à première connexion'; ?></label>
                </div>
                
                <div class="checkbox-field">
                    <input type="checkbox" name="send_welcome_message" value="1" checked>
                    <label><?php echo $lang === 'en' ? 'Send welcome message with login credentials' : 'Envoyer message bienvenue avec identifiants'; ?></label>
                </div>
            </div>

            <!-- SECTION 3: PAYMENT INFORMATION -->
            <div class="section">
                <div class="section-title">💰 <?php echo $lang === 'en' ? 'Payment Information' : 'Informations Paiement'; ?></div>
                
                <div class="info-box">
                    <p><strong>ℹ️:</strong> <?php echo $lang === 'en' ? 'Maximum 3 Orange Money, 3 MTN MoMo, and 1 Bank account' : 'Maximum 3 Orange Money, 3 MTN MoMo, et 1 compte bancaire'; ?></p>
                </div>

                <!-- Orange Money -->
                <div class="accordion">
                    <div class="accordion-header" onclick="toggleAccordion(this)">
                        <span><strong>🟠 Orange Money (<?php echo $lang === 'en' ? 'Max 3' : 'Max 3'; ?>)</strong></span>
                        <span class="accordion-icon">▼</span>
                    </div>
                    <div class="accordion-content">
                        <div id="orange-accounts">
                            <div class="payment-account">
                                <h4>Orange Money #1</h4>
                                <div class="form-grid">
                                    <div class="form-field">
                                        <label><?php echo $lang === 'en' ? 'Account Name' : 'Nom Compte'; ?></label>
                                        <input type="text" name="orange_name[]">
                                    </div>
                                    <div class="form-field">
                                        <label><?php echo $lang === 'en' ? 'Phone Number' : 'Numéro'; ?></label>
                                        <input type="tel" name="orange_phone[]" placeholder="+237 6XX XXX XXX">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-gold" onclick="addPaymentAccount('orange')">
                            ➕ <?php echo $lang === 'en' ? 'Add Orange Money' : 'Ajouter Orange Money'; ?>
                        </button>
                    </div>
                </div>

                <!-- MTN MoMo -->
                <div class="accordion">
                    <div class="accordion-header" onclick="toggleAccordion(this)">
                        <span><strong>🟡 MTN MoMo (<?php echo $lang === 'en' ? 'Max 3' : 'Max 3'; ?>)</strong></span>
                        <span class="accordion-icon">▼</span>
                    </div>
                    <div class="accordion-content">
                        <div id="mtn-accounts">
                            <div class="payment-account">
                                <h4>MTN MoMo #1</h4>
                                <div class="form-grid">
                                    <div class="form-field">
                                        <label><?php echo $lang === 'en' ? 'Account Name' : 'Nom Compte'; ?></label>
                                        <input type="text" name="mtn_name[]">
                                    </div>
                                    <div class="form-field">
                                        <label><?php echo $lang === 'en' ? 'Phone Number' : 'Numéro'; ?></label>
                                        <input type="tel" name="mtn_phone[]" placeholder="+237 6XX XXX XXX">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-gold" onclick="addPaymentAccount('mtn')">
                            ➕ <?php echo $lang === 'en' ? 'Add MTN MoMo' : 'Ajouter MTN MoMo'; ?>
                        </button>
                    </div>
                </div>

                <!-- Bank Account -->
                <div class="accordion">
                    <div class="accordion-header" onclick="toggleAccordion(this)">
                        <span><strong>🏦 <?php echo $lang === 'en' ? 'Bank Account' : 'Compte Bancaire'; ?></strong></span>
                        <span class="accordion-icon">▼</span>
                    </div>
                    <div class="accordion-content">
                        <div class="payment-account">
                            <div class="form-grid">
                                <div class="form-field">
                                    <label><?php echo $lang === 'en' ? 'Bank Name' : 'Nom Banque'; ?></label>
                                    <select name="bank_name">
                                        <option value="">-- <?php echo $lang === 'en' ? 'Select' : 'Sélectionner'; ?> --</option>
                                        <?php foreach ($banks as $bank): ?>
                                            <option value="<?php echo $bank; ?>"><?php echo $bank; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-field">
                                    <label><?php echo $lang === 'en' ? 'Account Number' : 'Numéro Compte'; ?></label>
                                    <input type="text" name="bank_account_number">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: SUBSCRIPTION & FEATURES -->
            <div class="section">
                <div class="section-title">⭐ <?php echo $lang === 'en' ? 'Subscription & Features' : 'Abonnement & Fonctionnalités'; ?></div>
                
                <!-- Plans -->
                <div class="plans-grid">
                    <div class="plan-card plan-core" onclick="selectPlan('core')">
                        <input type="radio" name="plan" value="core" id="plan_core">
                        <label for="plan_core"><h3 style="color: #065f46;">✅ Core</h3></label>
                        <div class="plan-price" style="color: #10b981;">5,000 XAF/<?php echo $lang === 'en' ? 'mo' : 'mois'; ?></div>
                    </div>
                    
                    <div class="plan-card plan-standard" onclick="selectPlan('standard')">
                        <input type="radio" name="plan" value="standard" id="plan_standard" checked>
                        <label for="plan_standard"><h3 style="color: #1e40af;">✅ Standard</h3></label>
                        <div class="plan-price" style="color: #2563eb;">15,000 XAF/<?php echo $lang === 'en' ? 'mo' : 'mois'; ?></div>
                    </div>
                    
                    <div class="plan-card plan-premium" onclick="selectPlan('premium')">
                        <input type="radio" name="plan" value="premium" id="plan_premium">
                        <label for="plan_premium"><h3 style="color: #92400e;">⭐ Premium</h3></label>
                        <div class="plan-price" style="color: #f59e0b;">30,000 XAF/<?php echo $lang === 'en' ? 'mo' : 'mois'; ?></div>
                    </div>
                </div>

                <!-- Core Features -->
                <div class="features-card core">
                    <h3 style="color: #065f46;">✅ CORE FEATURES</h3>
                    <div class="features-grid">
                        <div class="feature-item">
                            <input type="checkbox" name="features[]" value="view_students" checked disabled>
                            <label>👀 <?php echo $lang === 'en' ? 'View Students' : 'Voir Étudiants'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" name="features[]" value="view_parents" checked disabled>
                            <label>👨‍👩‍👧 <?php echo $lang === 'en' ? 'View Parents' : 'Voir Parents'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" name="features[]" value="view_student_photos" checked disabled>
                            <label>📸 <?php echo $lang === 'en' ? 'View Photos' : 'Voir Photos'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" name="features[]" value="view_payments" checked disabled>
                            <label>💰 <?php echo $lang === 'en' ? 'View Payments' : 'Voir Paiements'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" name="features[]" value="view_payment_proofs" checked disabled>
                            <label>🧾 <?php echo $lang === 'en' ? 'Payment Proofs' : 'Preuves Paiement'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" name="features[]" value="manual_payment_approval" checked disabled>
                            <label>✅ <?php echo $lang === 'en' ? 'Payment Approval' : 'Approbation Paiement'; ?></label>
                        </div>
                    </div>
                </div>

                <!-- Standard Features -->
                <div class="features-card standard">
                    <h3 style="color: #1e40af;">✅ STANDARD FEATURES</h3>
                    <div class="features-grid">
                        <div class="feature-item">
                            <input type="checkbox" class="standard-feature" name="features[]" value="manage_teachers" checked>
                            <label>👨‍🏫 <?php echo $lang === 'en' ? 'Manage Teachers' : 'Gérer Enseignants'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="standard-feature" name="features[]" value="manage_staff" checked>
                            <label>👔 <?php echo $lang === 'en' ? 'Manage Staff' : 'Gérer Personnel'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="standard-feature" name="features[]" value="assign_teachers_to_classes" checked>
                            <label>📋 <?php echo $lang === 'en' ? 'Assign Teachers' : 'Assigner Enseignants'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="standard-feature" name="features[]" value="school_dashboard_announcements" checked>
                            <label>📢 <?php echo $lang === 'en' ? 'Announcements' : 'Annonces'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="standard-feature" name="features[]" value="payment_summary_basic" checked>
                            <label>💵 <?php echo $lang === 'en' ? 'Payment Summary' : 'Résumé Paiements'; ?></label>
                        </div>
                    </div>
                </div>

                <!-- Premium Features -->
                <div class="features-card premium">
                    <h3 style="color: #92400e;">⭐ PREMIUM FEATURES</h3>
                    <div class="features-grid">
                        <div class="feature-item">
                            <input type="checkbox" class="premium-feature" name="features[]" value="whatsapp_announcements">
                            <label>💬 <?php echo $lang === 'en' ? 'WhatsApp' : 'WhatsApp'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="premium-feature" name="features[]" value="sms_announcements">
                            <label>📱 <?php echo $lang === 'en' ? 'SMS' : 'SMS'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="premium-feature" name="features[]" value="attendance_system">
                            <label>✅ <?php echo $lang === 'en' ? 'Attendance' : 'Présence'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="premium-feature" name="features[]" value="teacher_student_messaging">
                            <label>💬 <?php echo $lang === 'en' ? 'Messaging' : 'Messagerie'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="premium-feature" name="features[]" value="monthly_teacher_evaluations_to_parents">
                            <label>📊 <?php echo $lang === 'en' ? 'Evaluations' : 'Évaluations'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="premium-feature" name="features[]" value="advanced_reports">
                            <label>📈 <?php echo $lang === 'en' ? 'Reports' : 'Rapports'; ?></label>
                        </div>
                        <div class="feature-item">
                            <input type="checkbox" class="premium-feature" name="features[]" value="school_year_management">
                            <label>📅 <?php echo $lang === 'en' ? 'Year Mgmt' : 'Gestion Année'; ?></label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" name="action" value="activate" class="btn btn-green">
                    💾 <?php echo $lang === 'en' ? 'Save & Activate' : 'Enregistrer & Activer'; ?>
                </button>
                <button type="submit" name="action" value="draft" class="btn btn-blue">
                    📝 <?php echo $lang === 'en' ? 'Save as Draft' : 'Enregistrer Brouillon'; ?>
                </button>
                <a href="manage_schools.php" class="btn btn-gray">
                    ❌ <?php echo $lang === 'en' ? 'Cancel' : 'Annuler'; ?>
                </a>
            </div>
        </form>
    </div>

    <script>
        // Toggle accordion
        function toggleAccordion(header) {
            const content = header.nextElementSibling;
            const isActive = header.classList.contains('active');
            document.querySelectorAll('.accordion-header').forEach(h => {
                h.classList.remove('active');
                h.nextElementSibling.classList.remove('active');
            });
            if (!isActive) {
                header.classList.add('active');
                content.classList.add('active');
            }
        }

        // Generate PIN
        function generateMixedPin() {
            const letters = 'abcdefghijklmnopqrstuvwxyz';
            const numbers = '0123456789';
            let chars = [];
            for (let i = 0; i < 3; i++) chars.push(letters[Math.floor(Math.random() * letters.length)]);
            for (let i = 0; i < 3; i++) chars.push(numbers[Math.floor(Math.random() * numbers.length)]);
            for (let i = chars.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [chars[i], chars[j]] = [chars[j], chars[i]];
            }
            const pin = chars.join('');
            const firstThree = pin.substring(0, 3);
            const lastThree = pin.substring(3, 6);
            if (/^[a-z]{3}$/.test(firstThree) && /^[0-9]{3}$/.test(lastThree)) return generateMixedPin();
            if (/^[0-9]{3}$/.test(firstThree) && /^[a-z]{3}$/.test(lastThree)) return generateMixedPin();
            document.getElementById('admin_pin').value = pin.toUpperCase();
        }

        // PIN input formatting
        document.getElementById('admin_pin').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
            if (this.value.length > 6) this.value = this.value.substring(0, 6);
        });

        // Select plan
        function selectPlan(plan) {
            document.querySelectorAll('.plan-card').forEach(c => c.classList.remove('selected'));
            document.getElementById('plan_' + plan).checked = true;
            document.getElementById('plan_' + plan).parentElement.parentElement.classList.add('selected');
            updateFeatures(plan);
        }

        // Update features
        function updateFeatures(plan) {
            const standard = document.querySelectorAll('.standard-feature');
            const premium = document.querySelectorAll('.premium-feature');
            if (plan === 'core') {
                standard.forEach(f => { f.checked = false; f.disabled = true; });
                premium.forEach(f => { f.checked = false; f.disabled = true; });
            } else if (plan === 'standard') {
                standard.forEach(f => { f.checked = true; f.disabled = false; });
                premium.forEach(f => { f.checked = false; f.disabled = true; });
            } else {
                standard.forEach(f => { f.checked = true; f.disabled = false; });
                premium.forEach(f => { f.disabled = false; });
            }
        }

        // Add payment account
        let orangeCount = 1, mtnCount = 1;
        function addPaymentAccount(type) {
            const container = document.getElementById(type + '-accounts');
            const count = type === 'orange' ? ++orangeCount : ++mtnCount;
            if (count > 3) {
                alert('Maximum 3 accounts allowed');
                return;
            }
            const clone = container.children[0].cloneNode(true);
            clone.querySelector('h4').textContent = (type === 'orange' ? 'Orange Money' : 'MTN MoMo') + ' #' + count;
            clone.querySelectorAll('input').forEach(i => { if (i.type !== 'checkbox') i.value = ''; });
            container.appendChild(clone);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            selectPlan('standard');
        });

        // Form validation
        document.getElementById('addSchoolForm').addEventListener('submit', function(e) {
            const pin = document.getElementById('admin_pin').value;
            if (pin.length !== 6) {
                alert('<?php echo $lang === 'en' ? 'PIN must be 6 characters' : 'PIN doit être 6 caractères'; ?>');
                e.preventDefault();
                return;
            }
            const letters = (pin.match(/[a-zA-Z]/g) || []).length;
            const numbers = (pin.match(/[0-9]/g) || []).length;
            if (letters !== 3 || numbers !== 3) {
                alert('<?php echo $lang === 'en' ? 'PIN must have 3 letters and 3 numbers' : 'PIN doit avoir 3 lettres et 3 chiffres'; ?>');
                e.preventDefault();
                return;
            }
        });
    </script>
</body>
</html>
