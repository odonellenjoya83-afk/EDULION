<?php
$pageTitle = "School Settings";
$pageSubtitle = "Demo settings (no DB): change school name.";


if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['school_name'] ?? '');
  if($name!=='') $_SESSION['school_name'] = $name;
}
?>
<div class="grid">
  <div class="card" style="grid-column: span 12;">
    <h3>School Profile</h3>
    <form class="form" method="post">
      <div class="field">
        <label>School name</label>
        <input name="school_name" value="<?php echo htmlspecialchars($_SESSION['school_name']); ?>">
      </div>
      <button class="btn" type="submit">Save</button>
    </form>
  </div>
</div>
