<?php
if(session_status()===PHP_SESSION_NONE){ session_start(); }
$page = $_GET['page'] ?? 'dashboard';

function nav_item($key, $label){
  global $page;
  $active = ($page === $key) ? 'active' : '';
  echo '<a class="'.$active.'" href="index.php?page='.$key.'">'.$label.'</a>';
}
?>
<aside class="sidebar">
  <div class="brand">
    <div class="logo-dot"></div>
    <h1>EDULION - School Admin</h1>
  </div>

  <nav class="nav">
    <?php nav_item('dashboard', 'Dashboard'); ?>
    <?php nav_item('school_year', 'Set School Year'); ?>
     <?php nav_item('settings', 'School Settings'); ?>
    <?php nav_item('students', 'Students'); ?>
    <?php nav_item('teachers', 'Teachers'); ?>
    <?php nav_item('staff', 'Staff'); ?>
    <?php nav_item('attendance', 'Attendance'); ?>
    <?php nav_item('teacher_rating', 'Teacher Rating'); ?>
    <?php nav_item('announcements', 'Send Announcement'); ?>
  
  
  </nav>

  <div style="padding:10px 10px 0;">
    <div class="pill">Demo-only (no database)</div>
    <div style="height:8px"></div>
    <a class="btn gold" href="index.php?page=reset_demo" style="width:100%;">Reset Demo Data</a>
  </div>
</aside>
