<?php
// PageSetUp.php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/*
  IMPORTANT:
  Include Translations.php BEFORE this file (usually in OnAllPage.php).
  Translations.php provides:
    - $lang
    - $UI
    - t($key, $fallback)
    - lang_link($newLang)
*/

// -------- Defaults --------
$pageTitle = $pageTitle ?? "EDULION";
$activePage = $activePage ?? "";
$pageContent = $pageContent ?? "";
$pageTitleKey = $pageTitleKey ?? null;

$extraCss = $extraCss ?? [];
$extraJs = $extraJs ?? [];

$pageCss = $pageCss ?? "";
$pageJs = $pageJs ?? "";

if (!empty($pageCss)) $extraCss[] = $pageCss;
if (!empty($pageJs)) $extraJs[] = $pageJs;

// Language (prefer Translations.php $lang)
$currentLang = $lang ?? ($_GET['lang'] ?? ($_COOKIE['edulion_lang'] ?? 'en'));
$currentLang = in_array($currentLang, ['en', 'fr'], true) ? $currentLang : 'en';

// Ensure $UI exists
$UI = $UI ?? [];

// -------- Resolve banner/diamond title --------
$resolvedTitle = $pageTitle;

// If a page sets a translation key like 'nav_home'
if (!empty($pageTitleKey) && isset($UI[$pageTitleKey])) {
  $resolvedTitle = $UI[$pageTitleKey];
}

// If your pages use diamond keys like diamond_home
$diamondKey = 'diamond_' . $activePage;
if (isset($UI[$diamondKey])) {
  $resolvedTitle = $UI[$diamondKey];
}

// Banner visibility (default show). Home page will set $hideBanner = true;
$hideBanner = $hideBanner ?? false;
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang, ENT_QUOTES, 'UTF-8') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8') ?></title>

  <link rel="stylesheet" href="/Edulion/CssFiles/PageSetUp.css">

  <?php foreach ($extraCss as $cssUrl): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($cssUrl, ENT_QUOTES, 'UTF-8') ?>">
  <?php endforeach; ?>
</head>

<body class="layout">

  <!-- TOP BAR -->
  <header class="top-bar">
    <a class="logo" href="/Edulion/Home.php" aria-label="EDULION Home">
      <img src="/Edulion/Pictures/EdulionLogo.png" alt="EDULION Logo">
    </a>

    <div class="lang-switch" aria-label="Language switch">
      <?php if (function_exists('lang_link')): ?>
        <a class="lang-btn <?= $currentLang === 'fr' ? 'active' : '' ?>" href="<?= htmlspecialchars(lang_link('fr'), ENT_QUOTES, 'UTF-8') ?>">FR</a>
        <a class="lang-btn <?= $currentLang === 'en' ? 'active' : '' ?>" href="<?= htmlspecialchars(lang_link('en'), ENT_QUOTES, 'UTF-8') ?>">EN</a>
      <?php else: ?>
        <a class="lang-btn <?= $currentLang === 'fr' ? 'active' : '' ?>" href="?lang=fr">FR</a>
        <a class="lang-btn <?= $currentLang === 'en' ? 'active' : '' ?>" href="?lang=en">EN</a>
      <?php endif; ?>
    </div>
  </header>

  <!-- NAV -->
  <nav class="main-nav" aria-label="Main navigation">

   <a href="ITADMIN/ITAdmin.php" class="nav-item <?= $activePage === 'ITAdmin' ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
        <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
    
    <!-- Home -->
    <a href="/Edulion/Home.php" class="nav-item <?= $activePage === 'home' ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
        <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span><?= t('nav_home', 'Home') ?></span>
    </a>

    <!-- Pay Tuition -->
    <a href="/Edulion/ParentAccess.php" class="nav-item <?= $activePage === 'pay_tuition' ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="12" y1="1" x2="12" y2="23"></line>
        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
      </svg>
      <span><?= t('nav_pay', 'Pay Tuition') ?></span>
    </a>

    <!-- Contact -->
    <a href="/Edulion/ContactUs.php" class="nav-item <?= $activePage === 'contact' ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
      </svg>
      <span><?= t('nav_contact', 'Contact') ?></span>
    </a>

    <!-- About - Dropdown -->
    <div class="nav-dropdown">
      <button class="nav-item <?= $activePage === 'about' ? 'active' : '' ?>" onclick="toggleDropdown('about')">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="16" x2="12" y2="12"></line>
          <line x1="12" y1="8" x2="12.01" y2="8"></line>
        </svg>
        <span><?= t('nav_about', 'About') ?></span>
        <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="dropdown-menu" id="dropdown-about">
        <a href="/Edulion/About.php" class="dropdown-item"><?= t('about_us', 'About Us') ?></a>
        <a href="/Edulion/Terms.php" class="dropdown-item"><?= t('about_terms', 'Terms of Service') ?></a>
        <a href="/Edulion/Privacy.php" class="dropdown-item"><?= t('about_privacy', 'Privacy Policy') ?></a>
      </div>
    </div>

    <!-- Demo - Dropdown -->
    <div class="nav-dropdown">
      <button class="nav-item <?= $activePage === 'demo' ? 'active' : '' ?>" onclick="toggleDropdown('demo')">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polygon points="5 3 19 12 5 21 5 3"></polygon>
        </svg>
        <span><?= t('nav_demo', 'Demo') ?></span>
        <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="dropdown-menu" id="dropdown-demo">
        <a href="/Edulion/Demo/Admin.php" class="dropdown-item"><?= t('demo_admin', 'School Admin') ?></a>
        <a href="/Edulion/Demo/Teachers.php" class="dropdown-item"><?= t('demo_teachers', 'Teachers') ?></a>
        <a href="/Edulion/Demo/Students.php" class="dropdown-item"><?= t('demo_students', 'Students') ?></a>
      </div>
    </div>

    <!-- Portal - Dropdown -->
    <div class="nav-dropdown">
      <button class="nav-item <?= $activePage === 'portal' ? 'active' : '' ?>" onclick="toggleDropdown('portal')">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
          <polyline points="10 17 15 12 10 7"></polyline>
          <line x1="15" y1="12" x2="3" y2="12"></line>
        </svg>
        <span><?= t('nav_portal', 'Portal') ?></span>
        <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="dropdown-menu" id="dropdown-portal">
        <a href="LoginPortal/Login.php" class="dropdown-item">
          <?= t('portal_login', 'Login') ?>
          <small class="dropdown-note"><?= t('portal_login_note', 'Admin • Teachers • IT') ?></small>
        </a>
        <a href="/Edulion/StudentsLogin.php" class="dropdown-item"><?= t('portal_students', 'Students') ?></a>
      </div>
    </div>

    <!-- Register School -->
    <a href="/Edulion/SchoolRegistration.php" class="nav-item <?= $activePage === 'join' ? 'active' : '' ?>">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
        <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span><?= t('nav_join', 'Register Your School') ?></span>
    </a>

  </nav>

  <!-- CONTENT -->
  <main class="page-content">

    <?php if (!$hideBanner): ?>
      <section class="banner-wrap" aria-label="Page banner">
        <div class="banner">

          <div class="end-chevrons left" aria-hidden="true">
            <span></span><span></span><span></span>
          </div>

          <div class="banner-line" aria-hidden="true"></div>
          <div class="mid-head right" aria-hidden="true"></div>

          <div class="badge">
            <div class="badge-inner" aria-hidden="true"></div>
            <div class="badge-title"><?= htmlspecialchars($resolvedTitle, ENT_QUOTES, 'UTF-8') ?></div>
          </div>

          <div class="mid-head left" aria-hidden="true"></div>
          <div class="banner-line" aria-hidden="true"></div>

          <div class="end-chevrons right" aria-hidden="true">
            <span></span><span></span><span></span>
          </div>

        </div>
      </section>
    <?php endif; ?>

    <section class="page-body <?= htmlspecialchars($activePage, ENT_QUOTES, 'UTF-8') ?>">
      <?= $pageContent ?>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-inner">
      <div class="footer-brand">
        <div class="footer-title">EDULION</div>
        <div class="footer-tagline"><?= t('foot_tagline', 'Secure tuition payments & school communication — in one platform.') ?></div>
        <div class="footer-mini">EN / FR &nbsp; • &nbsp; © <?= date('Y') ?> EDULION</div>
      </div>

      <div class="footer-col">
        <div class="footer-head"><?= t('foot_contact', 'Contact') ?></div>
        <a class="footer-link" href="tel:+237600000000">📞 +237 600 000 000</a>
        <a class="footer-link" href="mailto:support@edulion.com">✉️ support@edulion.com</a>
        <a class="footer-link" href="#">💬 WhatsApp</a>
      </div>

      <div class="footer-col">
        <div class="footer-head"><?= t('foot_explore', 'Explore') ?></div>
        <a class="footer-link" href="/Edulion/JoinEdulion.php"><?= t('foot_join', 'Join EDULION (Schools)') ?></a>
        <a class="footer-link" href="/Edulion/Login.php"><?= t('nav_portal', 'Portal') ?></a>
        <a class="footer-link" href="/Edulion/demo.php"><?= t('nav_demo', 'Demo') ?></a>
      </div>

      <div class="footer-col">
        <div class="footer-head"><?= t('foot_careers', 'Careers') ?></div>
        <a class="footer-link" href="/Edulion/Careers.php"><?= t('foot_careers_link', 'Career Services') ?></a>
        <a class="footer-link" href="/Edulion/HelpCenter.php"><?= t('foot_help', 'Help Center') ?></a>
      </div>
    </div>
  </footer>

  <!-- JavaScript for Dropdowns -->
  <script>
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
      if (!event.target.closest('.nav-dropdown')) {
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
          menu.classList.remove('show');
        });
      }
    });

    // Toggle dropdown function
    function toggleDropdown(id) {
      event.stopPropagation();
      const dropdown = document.getElementById('dropdown-' + id);
      const allDropdowns = document.querySelectorAll('.dropdown-menu');
      
      // Close all other dropdowns
      allDropdowns.forEach(menu => {
        if (menu !== dropdown) {
          menu.classList.remove('show');
        }
      });
      
      // Toggle current dropdown
      dropdown.classList.toggle('show');
    }
  </script>

  <?php foreach ($extraJs as $jsUrl): ?>
    <script defer src="<?= htmlspecialchars($jsUrl, ENT_QUOTES, 'UTF-8') ?>"></script>
  <?php endforeach; ?>

</body>
</html>