<?php
$pageTitle = "Teacher Rating";
$pageSubtitle = "Monthly (28th) reporting campaign: WhatsApp sends a link; reporting happens on a web form (demo).";


// Campaign create
if($_SERVER['REQUEST_METHOD']==='POST'){
  $action = $_POST['action'] ?? '';
  if($action==='create_campaign'){
    $period = trim($_POST['period'] ?? '');
    $group = $_POST['group'] ?? 'Francophone';
    $token = bin2hex(random_bytes(8));
    $_SESSION['teacher_rating']['campaigns'][] = [
      'created_at'=>date('Y-m-d H:i'),
      'period'=>$period,
      'group'=>$group,
      'token'=>$token,
      'status'=>'Sent (demo)'
    ];
  }

  if($action==='submit_report'){
    $token = $_POST['token'] ?? '';
    $teacher = trim($_POST['teacher'] ?? '');
    if($token!=='' && $teacher!==''){
      $_SESSION['teacher_rating']['reports'][] = [
        'token'=>$token,
        'teacher'=>$teacher,
        'submitted_at'=>date('Y-m-d H:i')
      ];
    }
  }
}

$campaigns = array_reverse($_SESSION['teacher_rating']['campaigns']);
$reports = $_SESSION['teacher_rating']['reports'];

// build count per teacher for latest campaign token (if exists)
$latestToken = $campaigns[0]['token'] ?? '';
$counts = [];
if($latestToken){
  foreach($reports as $r){
    if($r['token']===$latestToken){
      $counts[$r['teacher']] = ($counts[$r['teacher']] ?? 0) + 1;
    }
  }
}
?>
<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <h3>Create Monthly Campaign (demo)</h3>
    <form class="form" method="post">
      <input type="hidden" name="action" value="create_campaign">
      <div class="split">
        <div class="field">
          <label>Period (e.g., September 2026)</label>
          <input name="period" placeholder="September 2026" required>
        </div>
        <div class="field">
          <label>Group</label>
          <select name="group">
            <option>Francophone</option>
            <option>Anglophone</option>
          </select>
        </div>
      </div>
      <div class="row">
        <button class="btn" type="submit">Generate Link & Send (demo)</button>
      </div>
      <div style="margin-top:6px; color:rgba(239, 25, 25, 0.74); font-size:21px;">
        📢👉: The system auto-sends every 28th of month for active school months. | Le system envoie automatiquement le 28 de chaque moi.
      </div>
    </form>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Campaign Log</h3>
    <?php if(empty($campaigns)): ?>
      <div class="notice">No campaigns yet (demo).</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Created</th><th>Period</th><th>Group</th><th>Token</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach($campaigns as $c): ?>
            <tr>
              <td><?php echo htmlspecialchars($c['created_at']); ?></td>
              <td><?php echo htmlspecialchars($c['period']); ?></td>
              <td><?php echo htmlspecialchars($c['group']); ?></td>
              <td><code><?php echo htmlspecialchars($c['token']); ?></code></td>
              <td><?php echo htmlspecialchars($c['status']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Demo Reporting Form (simulates the public link page)</h3>
    <?php if(!$latestToken): ?>
      <div class="notice">Create a campaign first to get a token/link.</div>
    <?php else: ?>
      <div class="notice">In real life, parents/students receive a WhatsApp link and submit this form without login.</div>
      <form class="form" method="post">
        <input type="hidden" name="action" value="submit_report">
        <div class="split">
          <div class="field">
            <label>Campaign token</label>
            <input name="token" value="<?php echo htmlspecialchars($latestToken); ?>" readonly>
          </div>
          <div class="field">
            <label>Teacher name (report if often absent)</label>
            <input name="teacher" placeholder="Teacher name" required>
          </div>
        </div>
        <button class="btn pink" type="submit">Submit Report</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Results for Latest Campaign (demo)</h3>
    <?php if(!$latestToken): ?>
      <div class="notice">No data yet.</div>
    <?php else: ?>
      <?php if(empty($counts)): ?>
        <div class="notice">No reports yet for the latest campaign.</div>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>Teacher</th><th># Reports</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach($counts as $teacher=>$n):
              $status = ($n >= 8) ? 'RED' : (($n >= 3) ? 'YELLOW' : 'GREEN');
            ?>
              <tr>
                <td><?php echo htmlspecialchars($teacher); ?></td>
                <td><?php echo intval($n); ?></td>
                <td><?php echo $status; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
