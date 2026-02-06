
<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}


/**
 * OnAllPage.php
 * Included at the top of EVERY page
 * Handles language + shared UI text
 */

/* ---------------------------
   1) Detect language
---------------------------- */

$supported = ['en', 'fr'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $supported, true)) {
    $lang = $_GET['lang'];
    setcookie('edulion_lang', $lang, time() + 60*60*24*365, '/');
} elseif (isset($_COOKIE['edulion_lang']) && in_array($_COOKIE['edulion_lang'], $supported, true)) {
    $lang = $_COOKIE['edulion_lang'];
} else {
    $accept = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    $lang = (strpos($accept, 'fr') === 0 || strpos($accept, 'fr-') !== false) ? 'fr' : 'en';
}

/* ---------------------------
   2) Load translations
---------------------------- */

require_once __DIR__ . '/Translations.php';

/* ---------------------------
   3) Select UI language
---------------------------- */

$ui = $T[$lang] ?? $T['en'];