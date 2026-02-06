<?php
require_once 'OnAllPage.php';

/* PageSetUp configuration */
$pageTitleKey = 'diamond_paytuition';
$activePage   = 'pay';
$pageCss      = 'CssFiles/PayTuition.css';

ob_start();
?>

<div class="container">

  <!-- Header -->
  <div class="header">
    <div class="icon-wrapper">
      <svg class="icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
      </svg>
    </div>

    <h1><?= t('title','School Registration') ?></h1>
    <p class="subtitle"><?= t('subtitle','Complete all steps to register your child') ?></p>
  </div>

  <!-- Progress Bar -->
  <div class="progress-container">
    <div class="progress-info">
      <span class="progress-text">
        <?= t('step','Step') ?> <span id="currentStep">1</span> <?= t('of','of') ?> 4
      </span>
      <span class="progress-percent">
        <span id="progressPercent">25</span>% <?= t('complete','Complete') ?>
      </span>
    </div>

    <div class="progress-bar">
      <div class="progress-fill" id="progressFill"></div>
    </div>
  </div>

  <!-- Step Indicators -->
  <div class="step-indicators">
    <div class="step-indicator active" data-step="1">
      <div class="step-circle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
        </svg>
      </div>
      <span><?= t('student_info','Student Information') ?></span>
    </div>

    <div class="step-line"></div>

    <div class="step-indicator" data-step="2">
      <div class="step-circle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
          <circle cx="9" cy="7" r="4"></circle>
        </svg>
      </div>
      <span><?= t('parent_info','Parent/Guardian Information') ?></span>
    </div>

    <div class="step-line"></div>

    <div class="step-indicator" data-step="3">
      <div class="step-circle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
          <circle cx="12" cy="13" r="4"></circle>
        </svg>
      </div>
      <span><?= t('photo','Photo') ?></span>
    </div>

    <div class="step-line"></div>

    <div class="step-indicator" data-step="4">
      <div class="step-circle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="12" y1="1" x2="12" y2="23"></line>
          <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
        </svg>
      </div>
      <span><?= t('payment','Payment') ?></span>
    </div>
  </div>

  <!-- Form -->
  <form id="registrationForm" method="POST" enctype="multipart/form-data">
    <div class="form-container">

      <!-- Step 1: Student Info -->
      <div class="form-step active" data-step="1">
        <h2 class="form-title"><?= t('student_info','Student Information') ?></h2>

        <div class="form-group">
          <label><?= t('select_school','Select Your School') ?> <span class="req"><?= t('required','*') ?></span></label>

          <div class="search-wrapper">
            <input type="text" name="school" id="schoolInput" list="schools"
                   placeholder="<?= t('search_school','Search for your school...') ?>" required>

            <datalist id="schools">
              <?php foreach ($schools as $school): ?>
                <option value="<?= htmlspecialchars($school['name']) ?>"></option>
              <?php endforeach; ?>
            </datalist>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label><?= t('first_name','First Name') ?> <span class="req"><?= t('required','*') ?></span></label>
            <input type="text" name="student_first_name" required>
          </div>
          <div class="form-group">
            <label><?= t('last_name','Last Name') ?> <span class="req"><?= t('required','*') ?></span></label>
            <input type="text" name="student_last_name" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label><?= t('date_of_birth','Date of Birth') ?> <span class="req"><?= t('required','*') ?></span></label>
            <input type="date" name="date_of_birth" required>
          </div>

          <div class="form-group">
            <label><?= t('class','Class') ?> <span class="req"><?= t('required','*') ?></span></label>
            <select name="class" required>
              <option value=""><?= t('select_class','Select class') ?></option>
              <option value="maternelle"><?= t('maternelle','Kindergarten') ?></option>
              <option value="cp"><?= t('cp','CP') ?></option>
              <option value="ce1"><?= t('ce1','CE1') ?></option>
              <option value="ce2"><?= t('ce2','CE2') ?></option>
              <option value="cm1"><?= t('cm1','CM1') ?></option>
              <option value="cm2"><?= t('cm2','CM2') ?></option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label><?= t('phone_optional','Phone Number (Optional)') ?></label>
          <input type="tel" name="student_phone" placeholder="+237 6 XX XX XX XX">
        </div>
      </div>

      <!-- KEEP your Step 2, 3, 4 HTML here -->
       <!-- Step 2: Parent/Guardian Info -->
<div class="form-step" data-step="2">
  <h2 class="form-title">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
      <circle cx="9" cy="7" r="4"></circle>
      <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
      <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
    </svg>
    <?= t('parent_info', 'Parent/Guardian Information') ?>
  </h2>

  <!-- Parent 1 Section -->
  <div class="parent-section parent1">
    <h3><?= t('parent1', 'Parent 1') ?></h3>

    <div class="form-row">
      <div class="form-group">
        <label><?= t('first_name', 'First Name') ?> <?= t('required', '*') ?></label>
        <input
          type="text"
          name="parent1_first_name"
          id="parent1_first_name"
          placeholder="Marie"
          required
        >
      </div>

      <div class="form-group">
        <label><?= t('last_name', 'Last Name') ?> <?= t('required', '*') ?></label>
        <input
          type="text"
          name="parent1_last_name"
          id="parent1_last_name"
          placeholder="Kamga"
          required
        >
      </div>
    </div>

    <div class="form-group">
      <label><?= t('whatsapp', 'WhatsApp Phone Number') ?> <?= t('required', '*') ?></label>
      <div class="phone-wrapper">
        <svg class="phone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
        </svg>

        <input
          type="tel"
          name="parent1_whatsapp"
          id="parent1_whatsapp"
          placeholder="+237 677 123 456"
          inputmode="tel"
          autocomplete="tel"
          pattern="^\+?[0-9\s]{6,20}$"
          required
        >
      </div>
      <small class="form-hint">Example: +237 677 123 456</small>
    </div>
  </div>

  <!-- Parent 2 Section (Optional) -->
  <div class="parent-section parent2">
    <h3><?= t('parent2', 'Parent 2 (Optional)') ?></h3>

    <div class="form-row">
      <div class="form-group">
        <label><?= t('first_name', 'First Name') ?></label>
        <input
          type="text"
          name="parent2_first_name"
          id="parent2_first_name"
          placeholder="Paul"
        >
      </div>

      <div class="form-group">
        <label><?= t('last_name', 'Last Name') ?></label>
        <input
          type="text"
          name="parent2_last_name"
          id="parent2_last_name"
          placeholder="Kamga"
        >
      </div>
    </div>

    <div class="form-group">
      <label><?= t('whatsapp', 'WhatsApp Phone Number') ?></label>
      <div class="phone-wrapper">
        <svg class="phone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
        </svg>

        <input
          type="tel"
          name="parent2_whatsapp"
          id="parent2_whatsapp"
          placeholder="+237 677 123 456"
          inputmode="tel"
          autocomplete="tel"
          pattern="^\+?[0-9\s]{6,20}$"
        >
      </div>
      <small class="form-hint">Example: +237 677 123 456</small>
    </div>
  </div>

  <div class="info-box">
    <p>
      <strong>Note:</strong>
      At least one parent/guardian contact is required. WhatsApp number will be used for important school communications.
    </p>
  </div>
</div>
<!-- java Script--->
<script>
// Phone number formatting
document.addEventListener('DOMContentLoaded', function() {
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            // Remove all non-numeric characters except +
            let value = e.target.value.replace(/[^\d\+]/g, '');
            
            // Ensure + is only at the beginning
            if (value.indexOf('+') > 0) {
                value = value.replace(/\+/g, '');
                value = '+' + value;
            }
            
            e.target.value = value;
        });
    });
});

</script>

<!-- Photo section -->
<div class="form-step" data-step="3">
  <h2 class="form-title">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
      <circle cx="12" cy="13" r="4"></circle>
    </svg>
    <?= t('student_photo', 'Student Portrait Photo') ?>
  </h2>

  <div class="upload-area" id="photoUploadArea">
    <!-- Upload Content (shown by default) -->
    <div class="upload-content" id="photoUploadContent">
      <div class="upload-icon-wrapper">
        <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
          <circle cx="12" cy="13" r="4"></circle>
        </svg>
      </div>

      <h3><?= t('upload_take', 'Upload or Take a Photo') ?></h3>
      <p><?= t('photo_desc', 'Portrait photo (JPG, PNG - Max 5MB)') ?></p>

      <div class="upload-buttons">
        <!-- Upload from Device -->
        <label class="btn btn-primary" for="photoUpload">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="17 8 12 3 7 8"></polyline>
            <line x1="12" y1="3" x2="12" y2="15"></line>
          </svg>
          <?= t('upload_photo', 'Upload Photo') ?>
        </label>

        <input
          type="file"
          name="student_photo"
          id="photoUpload"
          accept="image/jpeg,image/png,image/jpg"
          hidden
          required
        >

        <!-- Take Photo (Mobile) -->
        <label class="btn btn-secondary" for="photoCapture">
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
            <circle cx="12" cy="13" r="4"></circle>
          </svg>
          <?= t('take_photo', 'Take Photo') ?>
        </label>

        <input
          type="file"
          id="photoCapture"
          accept="image/*"
          capture="user"
          hidden
        >
      </div>

      <p class="file-size-info"><?= t('photo_max_size', 'Maximum file size: 5MB') ?></p>
    </div>

    <!-- Preview Content (shown after upload) -->
    <div class="preview-content" id="photoPreview" style="display:none;">
      <div class="image-preview-wrapper">
        <img id="photoPreviewImg" src="" alt="<?= t('student_photo', 'Student Photo') ?>">
        <div class="image-overlay">
          <button type="button" class="btn btn-danger" onclick="removePhoto()">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
            <?= t('remove_photo', 'Remove Photo') ?>
          </button>
        </div>
      </div>

      <div class="photo-info">
        <p><strong><?= t('file_name', 'File name:') ?></strong> <span id="photoFileName"></span></p>
        <p><strong><?= t('file_size', 'File size:') ?></strong> <span id="photoFileSize"></span></p>
      </div>
    </div>
  </div>

  <!-- Photo Guidelines -->
  <div class="info-box">
    <h4>📸 <?= t('photo_tips', 'Photo Tips') ?></h4>
    <ul class="photo-guidelines">
      <li>✓ <?= t('photo_tip_1', 'Face should be clearly visible and centered') ?></li>
      <li>✓ <?= t('photo_tip_2', 'Good lighting (natural light works best)') ?></li>
      <li>✓ <?= t('photo_tip_3', 'Plain background preferred') ?></li>
      <li>✓ <?= t('photo_tip_4', 'No filters or heavy editing') ?></li>
      <li>✓ <?= t('photo_tip_5', 'Recent photo (taken within the last 6 months)') ?></li>
      <li>✗ <?= t('photo_tip_6', 'Avoid blurry or pixelated images') ?></li>
      <li>✗ <?= t('photo_tip_7', 'No group photos') ?></li>
    </ul>
  </div>

  <!-- Drag and Drop Zone (Optional Enhancement) -->
  <div class="drag-drop-zone" id="dragDropZone" style="display:none;">
    <p><?= t('photo_drag_drop', 'Or drag and drop your photo here') ?></p>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const photoUpload      = document.getElementById('photoUpload');
  const photoCapture     = document.getElementById('photoCapture');
  const uploadContent    = document.getElementById('photoUploadContent');
  const previewContent   = document.getElementById('photoPreview');
  const previewImg       = document.getElementById('photoPreviewImg');
  const fileNameEl       = document.getElementById('photoFileName');
  const fileSizeEl       = document.getElementById('photoFileSize');
  const dragDropZone     = document.getElementById('dragDropZone');

  if (!photoUpload || !uploadContent || !previewContent || !previewImg) return;

  const validTypes = new Set(['image/jpeg', 'image/png']); // jpg is image/jpeg
  const maxSize = 5 * 1024 * 1024; // 5MB

  // Handle upload from device
  photoUpload.addEventListener('change', (e) => {
    const file = e.target.files?.[0];
    handlePhotoUpload(file);
  });

  // Handle camera capture (mobile)
  if (photoCapture) {
    photoCapture.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;

      // Copy captured file into the real required input (#photoUpload)
      const dt = new DataTransfer();
      dt.items.add(file);
      photoUpload.files = dt.files;

      handlePhotoUpload(file);
    });
  }

  // Optional drag & drop
  if (dragDropZone) {
    dragDropZone.style.display = 'block';

    dragDropZone.addEventListener('dragover', (e) => {
      e.preventDefault();
      dragDropZone.classList.add('dragover');
    });

    dragDropZone.addEventListener('dragleave', () => {
      dragDropZone.classList.remove('dragover');
    });

    dragDropZone.addEventListener('drop', (e) => {
      e.preventDefault();
      dragDropZone.classList.remove('dragover');

      const file = e.dataTransfer.files?.[0];
      if (!file) return;

      // Put dropped file into required input
      const dt = new DataTransfer();
      dt.items.add(file);
      photoUpload.files = dt.files;

      handlePhotoUpload(file);
    });
  }

  // Make removePhoto available to your button onclick
  window.removePhoto = function removePhoto() {
    // Clear inputs
    photoUpload.value = '';
    if (photoCapture) photoCapture.value = '';

    // Reset preview
    previewImg.src = '';
    if (fileNameEl) fileNameEl.textContent = '';
    if (fileSizeEl) fileSizeEl.textContent = '';

    // Show upload UI again
    previewContent.style.display = 'none';
    uploadContent.style.display = 'block';
  };

  function handlePhotoUpload(file) {
    if (!file) return;

    // Validate type
    if (!validTypes.has(file.type)) {
      alert('Please upload a valid image file (JPG or PNG).');
      photoUpload.value = '';
      if (photoCapture) photoCapture.value = '';
      return;
    }

    // Validate size
    if (file.size > maxSize) {
      alert(`File size must be less than 5MB. Your file is ${(file.size / 1024 / 1024).toFixed(2)}MB.`);
      photoUpload.value = '';
      if (photoCapture) photoCapture.value = '';
      return;
    }

    // Read and display preview
    const reader = new FileReader();
    reader.onload = (ev) => {
      previewImg.src = ev.target.result;

      if (fileNameEl) fileNameEl.textContent = file.name;
      if (fileSizeEl) fileSizeEl.textContent = formatFileSize(file.size);

      // Toggle UI
      uploadContent.style.display = 'none';
      previewContent.style.display = 'block';
    };
    reader.readAsDataURL(file);
  }

  function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return (bytes / Math.pow(k, i)).toFixed(i === 0 ? 0 : 2) + ' ' + sizes[i];
  }
});
</script>
<!-- Payment section -->
<div class="form-step" data-step="4">
  <h2 class="form-title">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <line x1="12" y1="1" x2="12" y2="23"></line>
      <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
    </svg>
    <?= t('pay_tuition', 'Pay Tuition Deposit') ?>
  </h2>

  <!-- School Payment Information -->
  <div class="payment-info">
    <h3>
      <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="12" y1="16" x2="12" y2="12"></line>
        <line x1="12" y1="8" x2="12.01" y2="8"></line>
      </svg>
      <?= t('school_payment', 'School Payment Information') ?>
    </h3>

    <div class="payment-details">
      <p>
        <strong><?= t('school', 'School') ?>:</strong>
        <span id="selectedSchoolName" class="school-name"></span>
      </p>
      <p>
        <strong><?= t('payment_details', 'Payment Details') ?>:</strong>
        <span id="selectedSchoolPayment" class="payment-method"></span>
      </p>
    </div>

    <div class="payment-warning">
      <svg class="warning-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
        <line x1="12" y1="9" x2="12" y2="13"></line>
        <line x1="12" y1="17" x2="12.01" y2="17"></line>
      </svg>
      <p><?= t('payment_verify_msg', 'Please verify the payment details before making payment.') ?></p>
    </div>
  </div>

  <!-- Deposit Amount -->
  <div class="form-group">
    <label><?= t('deposit_amount', 'Deposit Amount (FCFA)') ?> <?= t('required', '*') ?></label>
    <div class="amount-input-wrapper">
      <span class="currency-symbol">FCFA</span>
      <input
        type="number"
        name="deposit_amount"
        id="depositAmount"
        placeholder="50000"
        min="1000"
        step="1000"
        class="amount-input"
        required
      >
    </div>
    <small class="form-hint"><?= t('min_deposit_hint', 'Minimum deposit: 1,000 FCFA') ?></small>
  </div>

  <!-- Payment Button -->
  <div class="payment-button-wrapper">
    <button type="button" class="btn btn-orange btn-large" id="payButton">
      <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
        <line x1="1" y1="10" x2="23" y2="10"></line>
      </svg>
      <?= t('pay_orange', 'Pay with Orange Money') ?>
    </button>

    <p class="payment-note">
      <svg class="note-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10"></circle>
        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
        <line x1="12" y1="17" x2="12.01" y2="17"></line>
      </svg>
      <?= t('redirect_msg', 'You will be redirected to complete payment') ?>
    </p>
  </div>

  <!-- Payment Confirmation Section -->
  <div class="payment-confirmation">
    <div class="confirmation-header">
      <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="9 11 12 14 22 4"></polyline>
        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
      </svg>
      <h3><?= t('after_payment', 'After Payment') ?></h3>
    </div>

    <!-- Confirmation Number -->
    <div class="form-group">
      <label><?= t('confirmation_number', 'Confirmation Number') ?> <?= t('required', '*') ?></label>
      <div class="confirmation-input-wrapper">
        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
          <polyline points="14 2 14 8 20 8"></polyline>
          <line x1="16" y1="13" x2="8" y2="13"></line>
          <line x1="16" y1="17" x2="8" y2="17"></line>
          <polyline points="10 9 9 9 8 9"></polyline>
        </svg>
        <input
          type="text"
          name="confirmation_number"
          id="confirmationNumber"
          placeholder="<?= t('enter_confirmation', 'Enter confirmation number') ?>"
          pattern="[A-Z0-9]+"
          required
        >
      </div>
      <small class="form-hint"><?= t('confirm_hint', 'Example: OM123456789 or TX987654321') ?></small>
    </div>

    <!-- Receipt Upload -->
    <div class="form-group">
      <label><?= t('upload_screenshot', 'Upload Screenshot of Deposit') ?> <?= t('required', '*') ?></label>

      <div class="upload-area small" id="receiptUploadArea">
        <!-- Upload Content -->
        <div class="upload-content" id="receiptUploadContent">
          <svg class="upload-icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="17 8 12 3 7 8"></polyline>
            <line x1="12" y1="3" x2="12" y2="15"></line>
          </svg>

          <p><?= t('upload_receipt', 'Upload payment receipt screenshot') ?></p>

          <label class="btn btn-primary btn-small" for="receiptUpload">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
              <polyline points="17 8 12 3 7 8"></polyline>
              <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            <?= t('choose_file', 'Choose File') ?>
          </label>

          <input
            type="file"
            name="payment_receipt"
            id="receiptUpload"
            accept="image/jpeg,image/png,image/jpg"
            hidden
            required
          >
        </div>

        <!-- Preview Content -->
        <div class="preview-content" id="receiptPreview" style="display:none;">
          <img id="receiptPreviewImg" src="" alt="<?= t('receipt_alt', 'Payment Receipt') ?>">

          <div class="receipt-info">
            <p><strong><?= t('file_label', 'File:') ?></strong> <span id="receiptFileName"></span></p>
            <p><strong><?= t('size_label', 'Size:') ?></strong> <span id="receiptFileSize"></span></p>
          </div>

          <button type="button" class="btn btn-danger btn-small" id="removeReceiptBtn">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
            <?= t('remove', 'Remove') ?>
          </button>
        </div>
      </div>

      <small class="form-hint"><?= t('receipt_hint', 'Upload a clear screenshot showing transaction details') ?></small>
    </div>

    <!-- Important Notes -->
    <div class="payment-notes">
      <h4>📌 <?= t('payment_instructions_title', 'Important Payment Instructions:') ?></h4>
      <ol>
        <li><?= t('pay_step_1', 'Click the "Pay with Orange Money" button above') ?></li>
        <li><?= t('pay_step_2', 'Complete the payment using the provided details') ?></li>
        <li><?= t('pay_step_3', 'Take a screenshot of the confirmation') ?></li>
        <li><?= t('pay_step_4', 'Return here and enter your confirmation number') ?></li>
        <li><?= t('pay_step_5', 'Upload the screenshot') ?></li>
        <li><?= t('pay_step_6', 'Click "Submit Registration" to complete') ?></li>
      </ol>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const depositInput = document.getElementById('depositAmount');
  const confirmInput = document.getElementById('confirmationNumber');
  const payButton    = document.getElementById('payButton');

  const receiptUpload       = document.getElementById('receiptUpload');
  const receiptUploadContent= document.getElementById('receiptUploadContent');
  const receiptPreview      = document.getElementById('receiptPreview');
  const receiptPreviewImg   = document.getElementById('receiptPreviewImg');
  const receiptFileName     = document.getElementById('receiptFileName');
  const receiptFileSize     = document.getElementById('receiptFileSize');
  const removeReceiptBtn    = document.getElementById('removeReceiptBtn');

  // Format confirmation number (uppercase + alphanumeric)
  if (confirmInput) {
    confirmInput.addEventListener('input', (e) => {
      e.target.value = (e.target.value || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
    });
  }

  // Deposit: digits only (keep number input clean)
  if (depositInput) {
    depositInput.addEventListener('input', (e) => {
      const v = String(e.target.value || '').replace(/[^0-9]/g, '');
      e.target.value = v;
    });
  }

  // Payment initiation (demo behavior)
  if (payButton) {
    payButton.addEventListener('click', () => {
      const amount = Number(depositInput?.value || 0);
      const schoolPayment = document.getElementById('selectedSchoolPayment')?.textContent?.trim() || '';

      if (!amount || amount < 1000) {
        alert('Please enter a valid deposit amount (minimum 1,000 FCFA).');
        return;
      }

      if (!schoolPayment) {
        alert('Please select a school first.');
        return;
      }

      const ok = confirm(`You are about to pay ${amount} FCFA to:\n${schoolPayment}\n\nProceed with payment?`);
      if (!ok) return;

      alert(
        'Please complete the payment using the provided details.\n\nAfter payment:\n1. Note your confirmation number\n2. Take a screenshot\n3. Return here to complete registration'
      );
    });
  }

  // Receipt upload preview
  if (receiptUpload && receiptUploadContent && receiptPreview && receiptPreviewImg) {
    receiptUpload.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;

      const validTypes = new Set(['image/jpeg', 'image/png']);
      const maxSize = 5 * 1024 * 1024;

      if (!validTypes.has(file.type)) {
        alert('Please upload a valid image file (JPG or PNG).');
        receiptUpload.value = '';
        return;
      }

      if (file.size > maxSize) {
        alert('File size must be less than 5MB.');
        receiptUpload.value = '';
        return;
      }

      const reader = new FileReader();
      reader.onload = (ev) => {
        receiptPreviewImg.src = ev.target.result;
        if (receiptFileName) receiptFileName.textContent = file.name;
        if (receiptFileSize) receiptFileSize.textContent = formatFileSize(file.size);

        receiptUploadContent.style.display = 'none';
        receiptPreview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });
  }

  // Remove receipt (no page reload)
  if (removeReceiptBtn && receiptUploadContent && receiptPreview) {
    removeReceiptBtn.addEventListener('click', () => {
      if (receiptUpload) receiptUpload.value = '';
      if (receiptPreviewImg) receiptPreviewImg.src = '';

      receiptUploadContent.style.display = 'block';
      receiptPreview.style.display = 'none';

      if (receiptFileName) receiptFileName.textContent = '';
      if (receiptFileSize) receiptFileSize.textContent = '';
    });
  }

  function formatFileSize(bytes) {
    if (!bytes) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    const val = bytes / Math.pow(k, i);
    return (i === 0 ? val.toFixed(0) : val.toFixed(2)) + ' ' + sizes[i];
  }
});
</script>


      <!-- Just replace every:  <?php echo $t['xyz']; ?>  with:  <?= t('xyz','fallback') ?> -->

      <!-- Navigation Buttons -->
      <div class="form-navigation">
        <button type="button" class="btn btn-secondary" id="prevBtn" onclick="previousStep()" style="display:none;">
          <?= t('previous','Previous') ?>
        </button>

        <button type="button" class="btn btn-primary btn-large" id="nextBtn" onclick="nextStep()">
          <?= t('next','Next') ?>
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>
      </div>

    </div>
  </form>
<script>
let currentStep = 1;
const totalSteps = 4;

function showStep(step){
  document.querySelectorAll(".form-step").forEach(s => s.classList.remove("active"));
  const el = document.querySelector('.form-step[data-step="'+step+'"]');
  if (el) el.classList.add("active");

  document.querySelectorAll(".step-indicator").forEach(i => i.classList.remove("active"));
  const ind = document.querySelector('.step-indicator[data-step="'+step+'"]');
  if (ind) ind.classList.add("active");

  // update progress
  const percent = Math.round((step / totalSteps) * 100);
  const currentStepEl = document.getElementById("currentStep");
  const progressPercentEl = document.getElementById("progressPercent");
  const progressFillEl = document.getElementById("progressFill");

  if (currentStepEl) currentStepEl.textContent = step;
  if (progressPercentEl) progressPercentEl.textContent = percent;
  if (progressFillEl) progressFillEl.style.width = percent + "%";

  // buttons
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");
  if (prevBtn) prevBtn.style.display = (step === 1) ? "none" : "inline-flex";
  if (nextBtn) nextBtn.textContent = (step === totalSteps) ? "Submit" : "Next";
}

function nextStep(){
  // stop "Next" if required fields in current step are empty
  const active = document.querySelector('.form-step.active');
  if (!active) return;

  const requiredFields = active.querySelectorAll("input[required], select[required], textarea[required]");
  for (const field of requiredFields){
    if (!field.checkValidity()){
      field.reportValidity();
      return;
    }
  }

  if (currentStep < totalSteps){
    currentStep++;
    showStep(currentStep);
  } else {
    document.getElementById("registrationForm")?.submit();
  }
}

function previousStep(){
  if (currentStep > 1){
    currentStep--;
    showStep(currentStep);
  }
}

document.addEventListener("DOMContentLoaded", () => showStep(currentStep));
</script>

</div>

<?php
$pageContent = ob_get_clean();
include 'PageSetUp.php';
?>
