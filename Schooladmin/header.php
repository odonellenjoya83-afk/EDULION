<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$school_name = $_SESSION['school_name'] ?? 'Your School';
$year_name   = $_SESSION['active_year']['name'] ?? 'Not set';
$setup_ok    = !empty($_SESSION['active_year']) && !empty($_SESSION['classes']);

// Optional page variables (set these in each page)
$pageTitle    = $pageTitle ?? 'School Admin';
$pageSubtitle = $pageSubtitle ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($pageTitle) ?></title>

  <!-- CSS -->
  <link rel="stylesheet" href="admin.css" />
</head>
<body>

<div class="topbar">
  <div>
    <h2><?= htmlspecialchars($pageTitle) ?></h2>
    <?php if ($pageSubtitle): ?>
      <p><?= htmlspecialchars($pageSubtitle) ?></p>
    <?php endif; ?>
  </div>

  <div class="pill">
    <div class="pill"><strong>School:</strong> <?= htmlspecialchars($school_name) ?></div>
    <div class="pill"><strong>Year:</strong> <?= htmlspecialchars($year_name) ?></div>
    <div class="pill"><strong>Setup:</strong> <?= $setup_ok ? 'Active' : 'Setup incomplete' ?></div>
  </div>
</div>

<div class="layout">
