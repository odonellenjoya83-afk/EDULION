<?php
$pageTitle = "Teachers";
$pageSubtitle = "Add teachers and assign them to classes (MVP: classes only).";


if($_SERVER['REQUEST_METHOD']==='POST'){
  $action = $_POST['action'] ?? '';
  if($action==='add_teacher'){
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if($name!=='' && $phone!==''){
      $_SESSION['teachers'][] = ['name'=>$name,'phone'=>$phone,'status'=>'Active','classes'=>[]];
    }
  }
  if($action==='assign_classes'){
    $idx = intval($_POST['idx'] ?? -1);
    $classes = $_POST['classes'] ?? [];
    if(isset($_SESSION['teachers'][$idx])){
      $_SESSION['teachers'][$idx]['classes'] = $classes;
    }
  }
}

$classes = array_map(fn($c)=>$c['name'], $_SESSION['classes']);
$teachers = $_SESSION['teachers'];
?>
<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <?php if(empty($_SESSION['classes'])): ?>
      <div class="notice">Add classes first in <strong>Set School Year</strong> to enable class assignments.</div>
    <?php endif; ?>
    <h3>Add Teacher</h3>
    <form class="form" method="post">
      <input type="hidden" name="action" value="add_teacher">
      <div class="split">
        <div class="field">
          <label>Full name</label>
          <input name="name" placeholder="Mr/Mme ..." required>
        </div>
        <div class="field">
          <label>Phone / WhatsApp</label>
          <input name="phone" placeholder="+237..." required>
        </div>
      </div>
      <div class="row">
        <button class="btn" type="submit">+ Add Teacher</button>
      </div>
    </form>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Teacher List</h3>
    <?php if(empty($teachers)): ?>
      <div class="notice">No teachers yet (demo).</div>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr><th>Name</th><th>Phone</th><th>Assigned classes</th><th>Assign</th></tr>
        </thead>
        <tbody>
        <?php foreach($teachers as $i=>$t): ?>
          <tr>
            <td><?php echo htmlspecialchars($t['name']); ?></td>
            <td><?php echo htmlspecialchars($t['phone']); ?></td>
            <td><?php echo empty($t['classes']) ? 'None' : htmlspecialchars(implode(', ', $t['classes'])); ?></td>
            <td>
              <form method="post" class="form">
                <input type="hidden" name="action" value="assign_classes">
                <input type="hidden" name="idx" value="<?php echo $i; ?>">
                <div class="field">
                  <label>Pick classes</label>
                  <select name="classes[]" multiple size="4">
                    <?php foreach($classes as $c): ?>
                      <option value="<?php echo htmlspecialchars($c); ?>" <?php echo in_array($c, $t['classes'])?'selected':''; ?>>
                        <?php echo htmlspecialchars($c); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <button class="btn" type="submit">Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
