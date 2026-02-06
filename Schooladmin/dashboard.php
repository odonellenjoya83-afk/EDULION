<?php
$pageTitle = "Dashboard";
$pageSubtitle = "Overview and quick actions.";



$students_count = 0;
foreach($_SESSION['students'] as $class => $list){ $students_count += count($list); }
$teachers_count = count($_SESSION['teachers']);
$staff_count = count($_SESSION['staff']);
$payments_today = 0; // demo placeholder

$setup_ok = isset($_SESSION['active_year']) && !empty($_SESSION['classes']);
?>
<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <?php if(!$setup_ok): ?>
      <div class="notice">Setup incomplete: go to <strong>Set School Year</strong> to activate the year and define classes.</div>
    <?php endif; ?>
    <div style="height:10px"></div>
    <div class="kpis">
      <div class="kpi"><div class="n"><?php echo $students_count; ?></div><div class="l">Total Students</div></div>
      <div class="kpi"><div class="n"><?php echo $teachers_count; ?></div><div class="l">Total Teachers</div></div>
      <div class="kpi"><div class="n"><?php echo $staff_count; ?></div><div class="l">Total Staff</div></div>
      <div class="kpi"><div class="n"><?php echo $payments_today; ?></div><div class="l">Payments Today (demo)</div></div>
    </div>
    <div style="height:12px"></div>
    <div class="row">
      <a class="btn" href="index.php?page=students">+ Add Student</a>
      <a class="btn" href="index.php?page=teachers">+ Add Teacher</a>
      <a class="btn pink" href="index.php?page=announcements">Send Announcement</a>
      <a class="btn gold" href="index.php?page=school_year">Set School Year</a>
    </div>
  </div>

  <div class="card" style="grid-column: span 7;">
    <h3>Recent Activity (demo)</h3>
    <ul style="margin:0; padding-left:18px; color:rgba(0,0,0,.70); font-size:13px;">
      <li>System ready. Start by setting the academic year.</li>
      <li>Then add classes, students, teachers, and staff.</li>
      <li>Announcements and attendance will log actions here later.</li>
    </ul>
  </div>

  <div class="card" style="grid-column: span 5;">
    <h3>Alerts & Reminders</h3>
    <ul style="margin:0; padding-left:18px; color:rgba(0,0,0,.70); font-size:13px;">
      <?php if(!$setup_ok): ?>
        <li>Academic year not active or classes not defined.</li>
      <?php else: ?>
        <li>No critical alerts (demo).</li>
      <?php endif; ?>
      <li>Tip: use Staff page to create secretary/vice accounts and toggle access.</li>
    </ul>
  </div>
</div>

