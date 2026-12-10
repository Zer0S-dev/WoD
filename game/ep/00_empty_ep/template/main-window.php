<?php
require_once 'template/alert-box.php';
$configPath = realpath('../../config.php');
$configExists = file_exists($configPath);
if ($configExists) {
    require_once $configPath;
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users");
        $stmt->execute();
        $userCount = $stmt->fetchColumn();
    } catch (PDOException $e) {
        echo "Database connection failed: " . $e->getMessage();
        exit;
    }
} else {
    //echo 'Configuration file not found.';
}

if (!$configExists) {
  header("Location: ../02_restore_db/index.php");
    exit();
} elseif ($userCount == 0) {
   header("Location: ../02_restore_db/index.php");
    exit();
} else {
       echo '
<input type="checkbox" id="minimize" class="toggle-input">
<input type="checkbox" id="maximize" class="toggle-input">
<div class="window" id="main-window">
    <div class="title-bar">
        <span class="title">ZerOS Installer</span>
        <div class="title-bar-controls">
            <label for="minimize" class="control-button">_</label>
            <label for="maximize" class="control-button">□</label>
            <a href="#" id="main-close-button" class="control-button">×</a>
        </div>
    </div>
    <div class="window-body">
    <div id="register_user">
            <h1>Coming Soon</h1>
           
          </div>
            </div>
</div>';
}
?>
