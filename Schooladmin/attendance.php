<?php
// attendance.php
// Loaded via index.php?page=attendance

$pageTitle    = "Attendance";
$pageSubtitle = "Record absences per class and send WhatsApp absence notification (demo).";

// Safe defaults
if (!isset($_SESSION['classes']) || !is_array($_SESSION['classes'])) {
  $_SESSION['classes'] = [];
}
if (!isset($_SESSION['attendance']) || !is_array($_SESSION['attendance'])) {
  $_SESSION['attendance'] = [];
}

// Build class list safely
$classes = [];
foreach ($_SESSION['classes'] as $c) {
  if (is_array($c) && isset($c['name'])) $classes[] = $c['name'];
  if (is_string($c)) $classes[] = $c;
}
$classes = array_values(array_filter($classes));

// Selected filters
$date     = $_GET['date']  ?? date('Y-m-d');
$selected = $_GET['class'] ?? ($classes[0] ?? '');

$notice = "";

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_absent') {
  $d = $_POST['date']  ?? date('Y-m-d');
  $c = $_POST['class'] ?? '';
  $raw = trim($_POST['absent_list'] ?? '');

  $absent = array_values(array_filter(array_map('trim', explode("\n", $raw))));

  if ($c !== '') {
    $_SESSION['attendance'][$d][$c] = $absent;
    $notice = "Absences saved (demo).";
  }
}

$existing = $_SESSION['attendance'][$date][$selected] ?? [];
?>

<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <h2 style="margin:0;"><?php echo htmlspecialchars($pageTitle); ?></h2>
    <div style="margin-top:6px; color: rgba(0,0,0,.6);">
      <?php echo htmlspecialchars($pageSubtitle); ?>
    </div>

    <?php if ($notice): ?>
      <div class="notice" style="margin-top:12px;">
        <?php echo htmlspecialchars($notice); ?>
      </div>
    <?php endif; ?>

    <?php if (empty($classes)): ?>
      <div class="notice" style="margin-top:12px;">
        Add classes first in <strong>Set School Year</strong>.
      </div>
    <?php endif; ?>

    <div style="height:12px;"></div>

    <!-- VIEW FILTER -->
    <form class="form" method="get" action="index.php">
      <input type="hidden" name="page" value="attendance">

      <div class="split">
        <div class="field">
          <label>Date</label>
          <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
        </div>

        <div class="field">
          <label>Class</label>
          <select name="class">
            <?php foreach ($classes as $c): ?>
              <option value="<?php echo htmlspecialchars($c); ?>"
                <?php if ($c === $selected) echo 'selected'; ?>>
                <?php echo htmlspecialchars($c); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <button class="btn" type="submit">View</button>
    </form>
  </div>

  <!-- RECORD -->
  <div class="card" style="grid-column: span 12;">
    <h3>Record Absences (demo)</h3>

    <form class="form" method="post">
      <input type="hidden" name="action" value="save_absent">

      <div class="split">
        <div class="field">
          <label>Date</label>
          <input name="date" value="<?php echo htmlspecialchars($date); ?>">
        </div>

        <div class="field">
          <label>Class</label>
          <input name="class" value="<?php echo htmlspecialchars($selected); ?>">
        </div>
      </div>

      <div class="field">
        <label>Absent students (one name per line)</label>
        <textarea name="absent_list" rows="6"
          placeholder="Student Name"><?php echo htmlspecialchars(implode("\n", $existing)); ?></textarea>
      </div>

      <div class="row">
        <button class="btn pink" type="submit">Save Absences</button>

        <a class="btn" target="_blank"
           href="https://wa.me/?text=<?php echo urlencode('EDULION: Absence notice has been recorded.'); ?>">
          Open WhatsApp
        </a>
      </div>
    </form>
  </div>
</div>


