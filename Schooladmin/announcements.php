<?php
// announcements.php (loaded via index.php?page=announcements)
// DO NOT session_start() here (index.php already does it)

$pageTitle    = "Send Announcement";
$pageSubtitle = "Send WhatsApp message/link to selected audiences (demo).";

// Safe defaults (avoid warnings)
if (!isset($_SESSION['classes']) || !is_array($_SESSION['classes'])) $_SESSION['classes'] = [];
if (!isset($_SESSION['announcements']) || !is_array($_SESSION['announcements'])) $_SESSION['announcements'] = [];

// Build class names safely (supports array items or strings)
$classes = [];
foreach ($_SESSION['classes'] as $c) {
  if (is_array($c) && isset($c['name'])) $classes[] = $c['name'];
  if (is_string($c)) $classes[] = $c;
}
$classes = array_values(array_filter($classes));

// Handle submit
$success = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $aud    = $_POST['audience'] ?? [];
  $type   = $_POST['type'] ?? 'Announcement';
  $msg    = trim($_POST['message'] ?? '');
  $scope  = $_POST['class_scope'] ?? [];

  if (!is_array($aud))   $aud = [];
  if (!is_array($scope)) $scope = [];

  if (empty($aud)) {
    $error = "Please select at least one audience.";
  } elseif ($msg === "") {
    $error = "Please type a message.";
  } else {
    $_SESSION['announcements'][] = [
      'time'     => date('Y-m-d H:i'),
      'audience' => $aud,
      'type'     => $type,
      'classes'  => $scope,
      'message'  => $msg,
      'status'   => 'Sent (demo)'
    ];
    $success = "Announcement saved (demo).";
  }
}

$logs = array_reverse($_SESSION['announcements']);
?>

<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <h2 style="margin:0;"><?php echo htmlspecialchars($pageTitle); ?></h2>
    <div style="margin-top:6px; color: rgba(0,0,0,.6);">
      <?php echo htmlspecialchars($pageSubtitle); ?>
    </div>

    <?php if ($success): ?>
      <div class="notice" style="margin-top:12px; border-left: 6px solid #2e7d32;">
        <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="notice" style="margin-top:12px; border-left: 6px solid #b71c1c;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <div style="height:12px;"></div>

    <form class="form" method="post" action="index.php?page=announcements">
      <div class="field">
        <label>Audience (choose at least one)</label>
        <div class="row" style="flex-wrap:wrap;">
          <?php foreach (['Parents','Teachers','Staff','Specific Classes'] as $a): ?>
            <label class="pill" style="display:flex; gap:8px; align-items:center;">
              <input type="checkbox" name="audience[]" value="<?php echo htmlspecialchars($a); ?>">
              <?php echo htmlspecialchars($a); ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="field">
        <label>Message type</label>
        <select name="type">
          <option>Announcement</option>
          <option>Reminder</option>
          <option>Emergency</option>
        </select>
      </div>

      <div class="field">
        <label>Specific Classes (optional)</label>
        <select name="class_scope[]" multiple size="4">
          <?php if (empty($classes)): ?>
            <option disabled>(No classes yet — set school year/classes first)</option>
          <?php else: ?>
            <?php foreach ($classes as $cname): ?>
              <option value="<?php echo htmlspecialchars($cname); ?>">
                <?php echo htmlspecialchars($cname); ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
        <div style="margin-top:6px; color: rgba(0,0,0,.55); font-size:12px;">
          In a real system, recipients come from the database based on audience + class scope.
        </div>
      </div>

      <div class="field">
        <label>Message</label>
        <textarea name="message" rows="5" placeholder="Write message..." required></textarea>
      </div>

      <div class="row">
        <button class="btn pink" type="submit">Send (demo)</button>

        <!-- Optional WhatsApp quick-open -->
        <a class="btn" target="_blank"
           href="https://wa.me/?text=<?php echo urlencode('EDULION: Please check the latest announcement in the school system.'); ?>">
          Open WhatsApp
        </a>
      </div>
    </form>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Announcement Log (demo)</h3>

    <?php if (empty($logs)): ?>
      <div class="notice">No announcements yet (demo).</div>
    <?php else: ?>
      <div style="overflow:auto;">
        <table class="table">
          <thead>
            <tr>
              <th>Date/Time</th>
              <th>Type</th>
              <th>Audience</th>
              <th>Classes</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($logs as $l): ?>
              <tr>
                <td><?php echo htmlspecialchars($l['time'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($l['type'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars(implode(', ', $l['audience'] ?? [])); ?></td>
                <td>
                  <?php
                    $cls = $l['classes'] ?? [];
                    echo empty($cls) ? '-' : htmlspecialchars(implode(', ', $cls));
                  ?>
                </td>
                <td><?php echo htmlspecialchars($l['status'] ?? ''); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>