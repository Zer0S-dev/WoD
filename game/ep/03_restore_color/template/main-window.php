<?php
require_once 'template/alert-box.php';
$configPath = realpath('../../config.php');
$configExists = file_exists($configPath);

if ($configExists) {
    require_once $configPath;
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 

        // Check if the "users" table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() == 0) {
            header("Location: ../02_restore_db/index.php");
            exit();
        }

        // Check user count in "users" table
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users");
        $stmt->execute();
        $userCount = $stmt->fetchColumn();

        // 3 - Check "life" value in "users" table
        $stmt = $pdo->prepare("SELECT life FROM users LIMIT 1");
        $stmt->execute();
        $userLife = $stmt->fetchColumn();
    } catch (PDOException $e) {
        echo "Database connection failed: " . $e->getMessage();
        exit();
    }
} else {
    header("Location: ../02_restore_db/index.php");
    exit();
}

// CHECK IF USER TRY TO BYPASS BY CHANGING CONFIG.PHP AND USER TABLE
if (!$configExists || $userCount == 0) {
    header("Location: ../02_restore_db/index.php");
    exit();
} else {

    try {
        // 1 - Check if table "options" exists in the database "zeros"
        $stmt = $pdo->query("SHOW TABLES LIKE 'options'");
        if ($stmt->rowCount() > 0) {
            echo '
            <input type="checkbox" id="minimize" class="toggle-input">
            <input type="checkbox" id="maximize" class="toggle-input">
            <div class="window" id="main-window">
            <div class="title-bar">
            <span class="title" id="my-computer-title" style="display:none;">My Computer</span>
            <span class="title" id="settings-title" style="display:none;">Settings</span>
            <span class="title" id="my-documents-title" style="display:none;">My Documents</span>
            <div class="title-bar-controls">
            <label for="minimize" class="control-button">_</label>
            <label for="maximize" class="control-button">□</label>
            <a href="#" id="main-close-button" class="control-button">×</a>
            </div>
            </div>
            <div class="window-body">
            <div id="my-computer">';
            include('my-computer.php');
            echo '</div>
            </div>
            </div>';
        } else {
            // 2 - Else, create table "options" with default values
            $createTableQuery = "
                CREATE TABLE options (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    s3r INT NOT NULL DEFAULT 255,
                    s3g INT NOT NULL DEFAULT 255,
                    s3b INT NOT NULL DEFAULT 255
                )
            ";
            $pdo->exec($createTableQuery);
            $insertDefaultQuery = "
                INSERT INTO options (s3r, s3g, s3b)
                VALUES (255, 255, 255)
            ";
            $pdo->exec($insertDefaultQuery);

            // echo "Table 'options' created and default values inserted.";
        }
    } catch (PDOException $e) {
        header("Location: ../02_restore_db/index.php");
        exit();
    }
}
?>

<!-- Include JavaScript for controlling opacity based on the "life" value -->
<script type="text/javascript">
    // Assign PHP variable to JavaScript
    var userLife = <?php echo json_encode($userLife); ?>;

    // Set body opacity based on "life" value
    if (userLife > 1) {
        document.body.style.opacity = '1';
        document.body.style.filter = 'grayscale(0)';
    } else {
       
    }
</script>
