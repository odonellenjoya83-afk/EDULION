<?php
$pageTitle = "Students";
$pageSubtitle = "Class-first enrollment. Select a class to view/add students.";


$classes = $_SESSION['classes'];
$selected = $_GET['class'] ?? ($classes[0]['name'] ?? '');

if($_SERVER['REQUEST_METHOD']==='POST'){
  $action = $_POST['action'] ?? '';
  if($action==='add_student'){
    $class = $_POST['class'] ?? '';
    $name = trim($_POST['student_name'] ?? '');
    $parent = trim($_POST['parent_phone'] ?? '');
    if($class!=='' && $name!=='' && $parent!==''){
      if(!isset($_SESSION['students'][$class])) $_SESSION['students'][$class]=[];
      $_SESSION['students'][$class][] = [
        'name'=>$name,
        'matricule'=>trim($_POST['matricule'] ?? ''),
        'parent_phone'=>$parent,
        'status'=>'Active'
      ];
    }
  }
}

$list = ($selected && isset($_SESSION['students'][$selected])) ? $_SESSION['students'][$selected] : [];
?>
<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <?php if(empty($classes)): ?>
      <div class="notice">No classes found. Go to <strong>Set School Year</strong> and add classes first.</div>
    <?php endif; ?>

    <form class="form" method="get" action="index.php">
      <input type="hidden" name="page" value="students">
      <div class="split">
        <div class="field">
          <label>Select Class (required)</label>
          <select name="class">
            <?php foreach($classes as $c):
              $n=$c['name']; ?>
              <option value="<?php echo htmlspecialchars($n); ?>" <?php echo ($n===$selected)?'selected':''; ?>>
                <?php echo htmlspecialchars($n); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Search (demo)</label>
          <input placeholder="Search by name or matricule (not implemented)">
        </div>
      </div>
      <div class="row">
        <button class="btn" type="submit">View Class</button>
      </div>
    </form>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Add Student (Class First)</h3>
    <?php if($selected===''): ?>
      <div class="notice">Select a class first.</div>
    <?php else: ?>
      <form class="form" method="post">
        <input type="hidden" name="action" value="add_student">
        <div class="split">
          <div class="field">
            <label>Class</label>
            <input name="class" value="<?php echo htmlspecialchars($selected); ?>" readonly>
          </div>
          <div class="field">
            <label>Matricule (optional)</label>
            <input name="matricule" placeholder="STU-001">
          </div>
        </div>
        <div class="split">
          <div class="field">
            <label>Student full name</label>
            <input name="student_name" placeholder="Student name" required>
          </div>
          <div class="field">
            <label>Parent/Guardian WhatsApp</label>
            <input name="parent_phone" placeholder="+237..." required>
          </div>
        </div>
        <div class="row">
          <button class="btn" type="submit">+ Add Student</button>
        </div>
      </form>
    <?php endif; ?>
  </div>

  <div class="card" style="grid-column: span 12;">
    <h3>Students in <?php echo htmlspecialchars($selected ?: '(no class selected)'); ?></h3>
    <?php if(empty($list)): ?>
      <div class="notice">No students yet for this class (demo).</div>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr><th>Name</th><th>Matricule</th><th>Parent WhatsApp</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach($list as $s): ?>
            <tr>
              <td><?php echo htmlspecialchars($s['name']); ?></td>
              <td><?php echo htmlspecialchars($s['matricule']); ?></td>
              <td><?php echo htmlspecialchars($s['parent_phone']); ?></td>
              <td><?php echo htmlspecialchars($s['status']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
