<?php
$pageTitle = "Staff";
$pageSubtitle = "Create staff accounts and toggle module access (ON/OFF only).";


$allModules = ['Dashboard','Students','Teachers','Staff','Announcements','SchoolYear','Attendance','TeacherRating','Payments'];
$roleDefaults = [
  'Vice-Directeur' => ['Dashboard','Students','Teachers','Announcements'],
  'Secretaire' => ['Dashboard','Students','Teachers','Announcements'],
  'Censeur' => ['Dashboard','Teachers','Announcements'],
  'Surveillant' => ['Dashboard','Students','Attendance','Announcements'],
  'Econome/Comptable' => ['Dashboard','Payments'],
  'Other' => ['Dashboard']
];

if($_SERVER['REQUEST_METHOD']==='POST'){
  $action = $_POST['action'] ?? '';
  if($action==='add_staff'){
    $name = trim($_POST['name'] ?? '');
    $role = $_POST['role'] ?? 'Secretaire';
    $phone = trim($_POST['phone'] ?? '');
    $useDefault = isset($_POST['use_default']);
    $mods = $useDefault ? ($roleDefaults[$role] ?? ['Dashboard']) : ($_POST['modules'] ?? []);

    if($name!=='' && $phone!==''){
      $_SESSION['staff'][] = [
        'name'=>$name,
        'role'=>$role,
        'phone'=>$phone,
        'modules'=>$mods,
        'status'=>'Active'
      ];
    }
  }

  if($action==='toggle_status'){
    $idx = intval($_POST['idx'] ?? -1);
    if(isset($_SESSION['staff'][$idx])){
      $_SESSION['staff'][$idx]['status'] = ($_SESSION['staff'][$idx]['status']==='Active') ? 'Inactive' : 'Active';
    }
  }
}

$staff = $_SESSION['staff'];
?>
<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <h3>Add Staff Account</h3>
    <form class="form" method="post">
      <input type="hidden" name="action" value="add_staff">
      <div class="split">
        <div class="field">
          <label>Full name</label>
          <input name="name" placeholder="Name" required>
        </div>
        <div class="field">
          <label>Role/Title</label>
          <select name="role">
            <?php foreach(array_keys($roleDefaults) as $r): ?>
              <option value="<?php echo htmlspecialchars($r); ?>"><?php echo htmlspecialchars($r); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="split">
        <div class="field">
          <label>WhatsApp number (login)</label>
          <input name="phone" placeholder="+237..." required>
        </div>
        <div class="field">
          <label>Permissions</label>
          <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <label style="display:flex; gap:8px; align-items:center; font-weight:800; color:#4a5a73; font-size:20px;">
              <input type="checkbox" name="use_default" checked> Use default role access
            </label>
          </div>
        </div>
      </div>

      <div class="card" style="padding:12px; margin-top:6px;">
        <h3 style="margin:0 0 8px; font-size:25px;">Module Access (if you uncheck "default")</h3>
        <div class="row">
          <?php foreach($allModules as $m): ?>
            <label class="pill" style="display:flex; gap:8px; align-items:center;">
              <input type="checkbox" name="modules[]" value="<?php echo htmlspecialchars($m); ?>"> <?php echo htmlspecialchars($m); ?>
            </label>
          <?php endforeach; ?>
        </div>
        <div style="margin-top:8px; color:rgba(0,0,0,.55); font-size:25px;">
          Note: Payments should be enabled only for Econome/Comptable when needed.
        </div>
      </div>

      <div class="row" style="margin-top:10px;">
        <button class="btn" type="submit">+ Create Staff Account</button>
      </div>
    </form>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Staff Accounts</h3>
    <?php if(empty($staff)): ?>
      <div class="notice">No staff accounts yet (demo).</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Name</th><th>Role</th><th>WhatsApp</th><th>Modules</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach($staff as $i=>$s): ?>
          <tr>
            <td><?php echo htmlspecialchars($s['name']); ?></td>
            <td><?php echo htmlspecialchars($s['role']); ?></td>
            <td><?php echo htmlspecialchars($s['phone']); ?></td>
            <td><?php echo htmlspecialchars(implode(', ', $s['modules'])); ?></td>
            <td><?php echo htmlspecialchars($s['status']); ?></td>
            <td>
              <form method="post">
                <input type="hidden" name="action" value="toggle_status">
                <input type="hidden" name="idx" value="<?php echo $i; ?>">
                <button class="btn pink" type="submit"><?php echo ($s['status']==='Active') ? 'Deactivate' : 'Activate'; ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
