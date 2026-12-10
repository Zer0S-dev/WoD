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
    // If the config file doesn't exist, show the install form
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
    <div id="restore_db">
            <h1>Welcome to the ZerOS installer.</h1>
            <p>It seems that your ZerOS 95 has encountered a serious problem... Don\'t worry, just a few details are needed to fix it. But be warned, not everything is as it seems.</p>
            <form action="controllers/db-install.php" method="post">
                <label for="db-host">Host Name:</label><br>
                <input type="text" id="db-host" name="db_host" placeholder="localhost" required><br><br>
                <label for="db-name">Database Name:</label><br>
                <input type="text" id="db-name" name="db_name" placeholder="zeros" required><br><br>
                <label for="db-user">Username:</label><br>
                <input type="text" id="db-user" name="db_user" placeholder="root" required><br><br>
                <label for="db-password">Password:</label><br>
                <input type="password" id="db-password" name="db_password" placeholder="root" required><br><br>
                <input type="submit" class="button" value="Installer">
            </form>
          </div>

            </div>
</div>';
} elseif ($userCount == 0) {
    // If no users exist, show the register form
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
            <h1>Register a new user:</h1>
            <p>You are about to become the sole user of this system. Proceeding will bind your identity to it. Are you sure?</p>
            <form method="POST" action="controllers/register.php">
                <label for="name">Name:</label>
                <input type="text" id="name" name="username" required><br><br>
                <input type="submit" class="button" value="Register">
            </form>
          </div>
            </div>
</div>';
} else {
    // Redirect to 03_restore_color/index.php if the user exists
    header("Location: ../03_restore_color/index.php");
    exit();
}
?>
