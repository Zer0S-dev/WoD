<?php
$configPath = dirname(__DIR__, 3) . '/config.php';
$dbError = false;
$schemaReady = false;
$userCount = 0;

try {
    if (!is_file($configPath)) {
        throw new RuntimeException('Fichier de configuration absent.');
    }

    require_once $configPath;
    $pdo = get_pdo_connection();
    $usersTable = DB_TABLE_PREFIX . 'users';
    $optionsTable = DB_TABLE_PREFIX . 'options';

    $usersTableExists = (bool) $pdo->query(
        "SHOW TABLES LIKE " . $pdo->quote($usersTable)
    )->fetchColumn();
    $optionsTableExists = (bool) $pdo->query(
        "SHOW TABLES LIKE " . $pdo->quote($optionsTable)
    )->fetchColumn();

    $schemaReady = $usersTableExists && $optionsTableExists;

    if ($schemaReady) {
        $userCount = (int) $pdo->query("SELECT COUNT(*) FROM `{$usersTable}`")->fetchColumn();
    }
} catch (Throwable $exception) {
    error_log('[Zer0S DB episode] ' . $exception->getMessage());
    $dbError = true;
}

if (!$dbError && $schemaReady && $userCount > 0) {
    header('Location: ../03_restore_color/index.php');
    exit;
}

require_once __DIR__ . '/alert-box.php';

if ($dbError) {
    echo '
    <div class="window" id="main-window">
        <div class="title-bar"><span class="title">ZerOS Installer</span></div>
        <div class="window-body">
            <h1>Database connection failed</h1>
            <p>La base de données est inaccessible. Vérifie le fichier
            <code>game/config.local.php</code> et les droits MySQL.</p>
        </div>
    </div>';
} elseif (!$schemaReady) {
    echo '
    <div class="window" id="main-window">
        <div class="title-bar"><span class="title">ZerOS Installer</span></div>
        <div class="window-body">
            <h1>Database structure not found</h1>
            <p>Les tables du jeu doivent être initialisées avant de poursuivre.</p>
            <p><a class="button" href="../../install.php">Initialiser la base de données</a></p>
        </div>
    </div>';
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
                <h1>Register a new user:</h1>
                <p>You are about to become the sole user of this system. Proceeding will bind your identity to it. Are you sure?</p>
                <form method="POST" action="controllers/register.php">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="username" maxlength="255" required>
                    <br><br>
                    <input type="submit" class="button" value="Register">
                </form>
            </div>
        </div>
    </div>';
}
?>
