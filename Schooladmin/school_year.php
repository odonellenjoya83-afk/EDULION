<?php
$pageTitle = "Set School Year";
$pageSubtitle = "Create and activate the academic year, then define classes and expected student counts.";


if($_SERVER['REQUEST_METHOD']==='POST'){
  $action = $_POST['action'] ?? '';
  if($action === 'save_year'){
    $name = trim($_POST['year_name'] ?? '');
    $start = $_POST['start_date'] ?? '';
    $end = $_POST['end_date'] ?? '';
    if($name !== ''){
      $_SESSION['active_year'] = ['name'=>$name,'start'=>$start,'end'=>$end,'active'=>true];
    }
  }

  if($action === 'add_class'){
    $cname = trim($_POST['class_name'] ?? '');
    $cap = intval($_POST['expected'] ?? 0);
    if($cname !== '' && $cap > 0){
      $_SESSION['classes'][] = ['name'=>$cname,'expected'=>$cap];
    }
  }

  if($action === 'clear_classes'){
    $_SESSION['classes'] = [];
    $_SESSION['students'] = [];
  }
}

$year = $_SESSION['active_year'];
$classes = $_SESSION['classes'];
?>
<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <h3>Academic Year</h3>
    <form class="form" method="post">
      <input type="hidden" name="action" value="save_year">
      <div class="split">
        <div class="field">
          <label>Academic Year Name</label>
          <input name="year_name" placeholder="2026-2027" value="<?php echo htmlspecialchars($year['name'] ?? ''); ?>">
        </div>
        <div class="field">
          <label>Status</label>
          <input value="<?php echo $year ? 'Active' : 'Not set'; ?>" disabled>
        </div>
      </div>
      <div class="split">
        <div class="field">
          <label>Start date</label>
          <input type="date" name="start_date" value="<?php echo htmlspecialchars($year['start'] ?? ''); ?>">
        </div>
        <div class="field">
          <label>End date</label>
          <input type="date" name="end_date" value="<?php echo htmlspecialchars($year['end'] ?? ''); ?>">
        </div>
      </div>
      <div class="row">
        <button class="btn gold" type="submit">Save / Activate Year</button>
      </div>
    </form>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Classes and Expected Student Counts</h3>
    <form class="form" method="post" style="margin-bottom:10px;">
      <input type="hidden" name="action" value="add_class">
      <div class="split">
        <div class="field">
          <label>Class name</label>
          <input name="class_name" placeholder="Form 1 / 6e / CM2">
        </div>
        <div class="field">
          <label>Expected students</label>
          <input name="expected" type="number" min="1" placeholder="60">
        </div>
      </div>
      <div class="row">
        <button class="btn" type="submit">+ Add Class</button>
        <button class="btn pink" type="submit" name="action" value="clear_classes" formaction="index.php?page=school_year">Clear Classes (demo)</button>
      </div>
    </form>

    <?php if(empty($classes)): ?>
      <div class="notice">No classes added yet. Add at least one class to unlock class-first student enrollment.</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Class</th><th>Expected Students</th></tr></thead>
        <tbody>
          <?php foreach($classes as $c): ?>
            <tr>
              <td><?php echo htmlspecialchars($c['name']); ?></td>
              <td><?php echo intval($c['expected']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
