<?php
// Safe session start
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Start output buffering so we can inject into PageSetUp.php
ob_start();

// Demo init
if(!isset($_SESSION['__demo_init'])){
  $_SESSION['__demo_init'] = true;
  $_SESSION['school_name'] = 'Lycee Bilingue - Demo';
  $_SESSION['staff'] = [];
  $_SESSION['students'] = [];
  $_SESSION['teachers'] = [];
  $_SESSION['classes'] = [];
  $_SESSION['active_year'] = null;
  $_SESSION['announcements'] = [];
  $_SESSION['attendance'] = [];
  $_SESSION['teacher_rating'] = [
    'campaigns' => [],
    'reports' => []
  ];
}

$page = $_GET['page'] ?? 'dashboard';

// Reset demo
if($page === 'reset_demo'){
  session_destroy();
  header("Location: /Edulion/Schooladmin/index.php");
  exit;
}

$pages = [
  'dashboard'      => 'dashboard.php',
  'students'       => 'students.php',
  'teachers'       => 'teachers.php',
  'staff'          => 'staff.php',
  'announcements'  => 'announcements.php',
  'school_year'    => 'school_year.php',
  'attendance'     => 'attendance.php',
  'teacher_rating' => 'teacher_rating.php',
  'settings'       => 'settings.php',
];

$file = $pages[$page] ?? $pages['dashboard'];

// If OnAllPage contains helper variables, translation arrays, etc.
require_once __DIR__ . '/../OnAllPage.php';
?>

<!-- IMPORTANT: content only (no html/head/body here) -->
<div class="wrapper">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <?php include __DIR__ . '/' . $file; ?>
  <!-- DO NOT include footer.php here if PageSetUp already has footer -->
</div>

<?php
// Capture the content
$pageContent = ob_get_clean();

// Layout variables for PageSetUp.php
$pageTitle  = "EDULION - School Admin";
$activePage = "demo"; // or "portal" etc

// Add Schooladmin CSS/JS on top of PageSetUp.css
$extraCss = [
  "/Edulion/Schooladmin/admin.css?v=3"
];

$extraJs = [
  "/Edulion/Schooladmin/admin.js?v=3"
];

// Render master layout
include __DIR__ . '/../PageSetUp.php';
