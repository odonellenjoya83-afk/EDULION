<?php
require_once 'db_config.php';
require_once 'translations.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>EDULION - <?php echo ucfirst(str_replace('_', ' ', basename(__FILE__, '.php'))); ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 2rem; background: #f8fafc; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; }
        .btn { padding: 0.75rem 1.5rem; background: #2563eb; color: white; text-decoration: none; border-radius: 0.5rem; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo ucfirst(str_replace('_', ' ', basename(__FILE__, '.php'))); ?></h1>
        <p>This is a template page. Build your functionality here.</p>
        <a href="manage_schools.php" class="btn">← Back to Manage Schools</a>
    </div>
</body>
</html>
