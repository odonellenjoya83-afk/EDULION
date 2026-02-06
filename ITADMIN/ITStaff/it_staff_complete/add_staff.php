<?php
require_once __DIR__ . '/../../../db_config.php';
require_once __DIR__ . '/../../translations.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    
    // Get form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['date_of_birth'];
    $id_credential = $_POST['id_credential'];
    $id_type = $_POST['id_type'];
    $phone = $_POST['phone'];
    $whatsapp = $_POST['whatsapp'];
    $email = $_POST['email'];
    $alt_phone = $_POST['alt_phone'];
    $address = $_POST['address'];
    $mobile_money_provider = $_POST['mobile_money_provider'];
    $mobile_money_number = $_POST['mobile_money_number'];
    $username = $_POST['username'];
    $pin = $_POST['pin'];
    $role = $_POST['role'] === 'custom' ? $_POST['custom_role'] : $_POST['role'];
    $notes = $_POST['notes'];
    
    // Get access permissions (checkboxes)
    $access_modules = isset($_POST['access_modules']) ? implode(',', $_POST['access_modules']) : '';
    
    // Hash PIN
    $pin_hash = password_hash($pin, PASSWORD_DEFAULT);
    
    // Insert into database
    $stmt = $conn->prepare("INSERT INTO it_staff (first_name, last_name, gender, date_of_birth, id_credential, id_type, phone, whatsapp, email, alt_phone, address, mobile_money_provider, mobile_money_number, username, pin_hash, role, access_modules, notes, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("ssssssssssssssssss", $first_name, $last_name, $gender, $dob, $id_credential, $id_type, $phone, $whatsapp, $email, $alt_phone, $address, $mobile_money_provider, $mobile_money_number, $username, $pin_hash, $role, $access_modules, $notes);
    
    if ($stmt->execute()) {
        header('Location: it_staff_management.php?success=added');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang === 'en' ? 'Add Staff' : 'Ajouter Personnel'; ?></title>
    <link rel="stylesheet" href="/Edulion/CssFiles/ITAdmin.css">
    <style>
        .form-container { max-width: 1100px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .form-field { margin-bottom: 1rem; }
        .form-field label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: #374151; }
        .form-field input, .form-field select, .form-field textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 14px;
        }
        .form-field input:focus, .form-field select:focus, .form-field textarea:focus {
            outline: none;
            border-color: #8b5cf6;
        }
        .help-text { font-size: 0.875rem; color: #6b7280; margin-top: 0.25rem; }
        
        .btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; transition: all 0.2s; }
        .btn-purple { background: #8b5cf6; color: white; }
        .btn-purple:hover { background: #7c3aed; }
        .btn-gray { background: #6b7280; color: white; }
        .btn-gray:hover { background: #4b5563; }
        
        .pin-input { font-size: 1.25rem !important; font-weight: bold !important; letter-spacing: 0.2rem !important; text-align: center !important; text-transform: uppercase; }
        
        /* Toggle Switch for Access Control */
        .access-control-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }
        .access-item {
            background: #f9fafb;
            padding: 1rem;
            border-radius: 0.5rem;
            border: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
        }
        .access-item:hover { border-color: #8b5cf6; background: #faf5ff; }
        .access-item.checked { border-color: #8b5cf6; background: #ede9fe; }
        .access-item label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            margin: 0;
            flex: 1;
        }
        .access-item label span { font-weight: 500; color: #374151; }
        
        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #d1d5db;
            transition: .3s;
            border-radius: 26px;
        }
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }
        input:checked + .toggle-slider {
            background-color: #8b5cf6;
        }
        input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }
        input:disabled + .toggle-slider {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .access-preset-buttons {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        .preset-btn {
            flex: 1;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            background: white;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }
        .preset-btn:hover { border-color: #8b5cf6; }
        .preset-btn.active { border-color: #8b5cf6; background: #ede9fe; color: #6b21a8; }
        
        @media (max-width: 768px) {
            .form-grid, .form-grid-3, .access-control-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../ITAdmin_header.php'; ?>

<div class="main-container">
    <?php require_once __DIR__ . '/../../ITAdmin_sidebar.php'; ?>

        <main class="main-content">
            <h1 style="color: #7c3aed; margin-bottom: 2rem;">➕ <?php echo $lang === 'en' ? 'Add New IT Staff Member' : 'Ajouter Nouveau Personnel IT'; ?></h1>

            <div class="form-container">
                <form method="POST" id="staffForm">
                    
                    <!-- Personal Information -->
                    <h3 style="margin-bottom: 1rem; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem;">
                        👤 <?php echo $lang === 'en' ? 'Personal Information' : 'Informations Personnelles'; ?>
                    </h3>
                    <div class="form-grid-3">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'First Name' : 'Prénom'; ?> *</label>
                            <input type="text" name="first_name" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Last Name' : 'Nom'; ?> *</label>
                            <input type="text" name="last_name" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Gender' : 'Genre'; ?> *</label>
                            <select name="gender" required>
                                <option value="">-- <?php echo $lang === 'en' ? 'Select' : 'Sélectionner'; ?> --</option>
                                <option value="male"><?php echo $lang === 'en' ? 'Male' : 'Homme'; ?></option>
                                <option value="female"><?php echo $lang === 'en' ? 'Female' : 'Femme'; ?></option>
                                <option value="other"><?php echo $lang === 'en' ? 'Other' : 'Autre'; ?></option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Date of Birth' : 'Date de Naissance'; ?> *</label>
                            <input type="date" name="date_of_birth" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'ID Credential' : 'Numéro ID'; ?> *</label>
                            <input type="text" name="id_credential" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'ID Type' : 'Type ID'; ?></label>
                            <select name="id_type">
                                <option value="national_id"><?php echo $lang === 'en' ? 'National ID' : 'Carte Nationale'; ?></option>
                                <option value="passport"><?php echo $lang === 'en' ? 'Passport' : 'Passeport'; ?></option>
                                <option value="driver_license"><?php echo $lang === 'en' ? 'Driver License' : 'Permis de Conduire'; ?></option>
                            </select>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <h3 style="margin: 2rem 0 1rem; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem;">
                        📞 <?php echo $lang === 'en' ? 'Contact Information' : 'Informations Contact'; ?>
                    </h3>
                    <div class="form-grid-3">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Phone Number' : 'Téléphone'; ?> *</label>
                            <input type="tel" name="phone" required placeholder="+237 XXX XXX XXX">
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'WhatsApp Number' : 'Numéro WhatsApp'; ?> *</label>
                            <input type="tel" name="whatsapp" required placeholder="+237 6XX XXX XXX">
                            <p class="help-text">💬 <?php echo $lang === 'en' ? 'For notifications' : 'Pour notifications'; ?></p>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Email' : 'Email'; ?> *</label>
                            <input type="email" name="email" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Alternative Phone' : 'Téléphone Alternatif'; ?></label>
                            <input type="tel" name="alt_phone" placeholder="+237 XXX XXX XXX">
                        </div>
                        <div class="form-field" style="grid-column: span 2;">
                            <label><?php echo $lang === 'en' ? 'Address' : 'Adresse'; ?></label>
                            <textarea name="address" rows="2"></textarea>
                        </div>
                    </div>

                    <!-- Mobile Money -->
                    <h3 style="margin: 2rem 0 1rem; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem;">
                        💰 <?php echo $lang === 'en' ? 'Mobile Money (Salary Payment)' : 'Mobile Money (Paiement Salaire)'; ?>
                    </h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Provider' : 'Fournisseur'; ?> *</label>
                            <select name="mobile_money_provider" required>
                                <option value="">-- <?php echo $lang === 'en' ? 'Select' : 'Sélectionner'; ?> --</option>
                                <option value="Orange Money">Orange Money</option>
                                <option value="MTN MoMo">MTN Mobile Money</option>
                                <option value="None"><?php echo $lang === 'en' ? 'None' : 'Aucun'; ?></option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Mobile Money Number' : 'Numéro Mobile Money'; ?> *</label>
                            <input type="tel" name="mobile_money_number" required placeholder="+237 6XX XXX XXX">
                        </div>
                    </div>

                    <!-- Login Credentials -->
                    <h3 style="margin: 2rem 0 1rem; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem;">
                        🔐 <?php echo $lang === 'en' ? 'Login Credentials' : 'Identifiants de Connexion'; ?>
                    </h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Username' : 'Nom Utilisateur'; ?> *</label>
                            <input type="text" name="username" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Temporary PIN (6 chars)' : 'PIN Temporaire (6 car.)'; ?> *</label>
                            <input type="text" name="pin" id="pin" class="pin-input" maxlength="6" required>
                            <button type="button" class="btn btn-purple" style="width: 100%; margin-top: 0.5rem;" onclick="generatePin()">
                                🎲 <?php echo $lang === 'en' ? 'Auto-Generate' : 'Générer Auto'; ?>
                            </button>
                        </div>
                    </div>

                    <!-- Role Assignment -->
                    <h3 style="margin: 2rem 0 1rem; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem;">
                        👑 <?php echo $lang === 'en' ? 'Role Assignment' : 'Attribution Rôle'; ?>
                    </h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo $lang === 'en' ? 'Select Role' : 'Sélectionner Rôle'; ?> *</label>
                            <select name="role" id="role-select" onchange="handleRoleChange(this.value)" required>
                                <option value="">-- <?php echo $lang === 'en' ? 'Select' : 'Sélectionner'; ?> --</option>
                                <optgroup label="👑 IT & Management">
                                    <option value="Super Admin">Super Admin / IT Director</option>
                                    <option value="IT Manager">IT Manager</option>
                                    <option value="System Administrator">System Administrator</option>
                                </optgroup>
                                <optgroup label="💼 Executive">
                                    <option value="CEO">CEO</option>
                                    <option value="COO">COO</option>
                                    <option value="CFO">CFO</option>
                                </optgroup>
                                <optgroup label="💰 Finance">
                                    <option value="Accountant">Accountant</option>
                                    <option value="Finance Manager">Finance Manager</option>
                                </optgroup>
                                <optgroup label="🛠️ Support">
                                    <option value="Technical Support">Technical Support</option>
                                    <option value="Help Desk">Help Desk</option>
                                </optgroup>
                                <optgroup label="📝 Other">
                                    <option value="custom">✏️ <?php echo $lang === 'en' ? 'Custom Role' : 'Rôle Personnalisé'; ?></option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="form-field" id="custom-role-field" style="display: none;">
                            <label><?php echo $lang === 'en' ? 'Custom Role Name' : 'Nom Rôle Personnalisé'; ?></label>
                            <input type="text" name="custom_role" id="custom-role-input">
                        </div>
                    </div>

                    <!-- Sidebar Access Control -->
                    <h3 style="margin: 2rem 0 1rem; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem;">
                        🎛️ <?php echo $lang === 'en' ? 'Sidebar Access Control' : 'Contrôle d\'Accès Sidebar'; ?>
                    </h3>
                    
                    <div class="access-preset-buttons">
                        <button type="button" class="preset-btn active" onclick="applyPreset('full')">
                            👑 <?php echo $lang === 'en' ? 'Full Access' : 'Accès Complet'; ?> (10/10)
                        </button>
                        <button type="button" class="preset-btn" onclick="applyPreset('manager')">
                            📊 <?php echo $lang === 'en' ? 'Manager' : 'Gestionnaire'; ?> (7/10)
                        </button>
                        <button type="button" class="preset-btn" onclick="applyPreset('support')">
                            🛠️ <?php echo $lang === 'en' ? 'Support' : 'Support'; ?> (5/10)
                        </button>
                        <button type="button" class="preset-btn" onclick="applyPreset('viewer')">
                            👁️ <?php echo $lang === 'en' ? 'Viewer' : 'Observateur'; ?> (3/10)
                        </button>
                    </div>

                    <div class="access-control-grid">
                        <div class="access-item checked">
                            <label>
                                <span>📊 <?php echo $lang === 'en' ? 'Dashboard' : 'Tableau de bord'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="dashboard" checked disabled>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-schools">
                            <label>
                                <span>🏫 <?php echo $lang === 'en' ? 'Manage Schools' : 'Gérer Écoles'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="schools" id="access-schools" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-users">
                            <label>
                                <span>👥 <?php echo $lang === 'en' ? 'User Management' : 'Gestion Utilisateurs'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="users" id="access-users" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-staff">
                            <label>
                                <span>👔 <?php echo $lang === 'en' ? 'IT Staff' : 'Personnel IT'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="staff" id="access-staff" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-payments">
                            <label>
                                <span>💰 <?php echo $lang === 'en' ? 'Payments' : 'Paiements'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="payments" id="access-payments" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-reports">
                            <label>
                                <span>📈 <?php echo $lang === 'en' ? 'Reports' : 'Rapports'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="reports" id="access-reports" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-settings">
                            <label>
                                <span>⚙️ <?php echo $lang === 'en' ? 'System Settings' : 'Paramètres Système'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="settings" id="access-settings" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-logs">
                            <label>
                                <span>📋 <?php echo $lang === 'en' ? 'Activity Logs' : 'Journaux d\'Activité'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="logs" id="access-logs" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-support">
                            <label>
                                <span>🛟 <?php echo $lang === 'en' ? 'Support Tickets' : 'Tickets Support'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="support" id="access-support" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="access-item checked" id="access-item-billing">
                            <label>
                                <span>💳 <?php echo $lang === 'en' ? 'Billing' : 'Facturation'; ?></span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="access_modules[]" value="billing" id="access-billing" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Internal Notes -->
                    <h3 style="margin: 2rem 0 1rem; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem;">
                        📝 <?php echo $lang === 'en' ? 'Internal Notes' : 'Notes Internes'; ?>
                    </h3>
                    <div class="form-field">
                        <label><?php echo $lang === 'en' ? 'Notes (Not visible to staff)' : 'Notes (Non visible au personnel)'; ?></label>
                        <textarea name="notes" rows="3"></textarea>
                    </div>

                    <!-- Submit Buttons -->
                    <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                        <button type="submit" class="btn btn-purple" style="padding: 1rem 2rem; font-size: 1rem;">
                            💾 <?php echo $lang === 'en' ? 'Add Staff Member' : 'Ajouter Personnel'; ?>
                        </button>
                        <a href="it_staff_management.php" class="btn btn-gray" style="padding: 1rem 2rem; font-size: 1rem;">
                            ❌ <?php echo $lang === 'en' ? 'Cancel' : 'Annuler'; ?>
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Generate PIN
        function generatePin() {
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
            const first = pin.substring(0, 3), last = pin.substring(3, 6);
            if ((/^[a-z]{3}$/.test(first) && /^[0-9]{3}$/.test(last)) || (/^[0-9]{3}$/.test(first) && /^[a-z]{3}$/.test(last))) {
                return generatePin();
            }
            document.getElementById('pin').value = pin.toUpperCase();
        }

        // Handle role change
        function handleRoleChange(value) {
            const customField = document.getElementById('custom-role-field');
            customField.style.display = value === 'custom' ? 'block' : 'none';
        }

        // Apply access preset
        function applyPreset(preset) {
            // Update button states
            document.querySelectorAll('.preset-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            const modules = {
                'full': ['schools', 'users', 'staff', 'payments', 'reports', 'settings', 'logs', 'support', 'billing'],
                'manager': ['schools', 'users', 'payments', 'reports', 'support', 'logs'],
                'support': ['schools', 'users', 'reports', 'support'],
                'viewer': ['reports']
            };
            
            const enabled = modules[preset] || [];
            
            // Update all checkboxes
            ['schools', 'users', 'staff', 'payments', 'reports', 'settings', 'logs', 'support', 'billing'].forEach(module => {
                const checkbox = document.getElementById('access-' + module);
                const item = document.getElementById('access-item-' + module);
                if (checkbox && !checkbox.disabled) {
                    checkbox.checked = enabled.includes(module);
                    if (checkbox.checked) {
                        item.classList.add('checked');
                    } else {
                        item.classList.remove('checked');
                    }
                }
            });
        }

        // Update access item styling when checkbox changes
        document.querySelectorAll('.access-control-grid input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const item = this.closest('.access-item');
                if (this.checked) {
                    item.classList.add('checked');
                } else {
                    item.classList.remove('checked');
                }
            });
        });
    </script>
</body>
</html>
