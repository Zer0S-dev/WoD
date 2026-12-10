<?php
require_once __DIR__ . '/alert-box.php';
require_once dirname(__DIR__, 3) . '/config.php';

try {
    $pdo = get_pdo_connection();
    $usersTable = DB_TABLE_PREFIX . 'users';

    $usersExists = (bool) $pdo->query(
        "SHOW TABLES LIKE " . $pdo->quote($usersTable)
    )->fetchColumn();

    if (!$usersExists) {
        header('Location: ../02_restore_db/index.php');
        exit;
    }

    $userCount = (int) $pdo->query("SELECT COUNT(*) FROM `{$usersTable}`")->fetchColumn();

    if ($userCount === 0) {
        header('Location: ../02_restore_db/index.php');
        exit;
    }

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
        <div class="window-body"><div id="register_user"><h1>Coming Soon</h1></div></div>
    </div>';

} catch (Throwable $exception) {
    error_log('[Zer0S empty episode] ' . $exception->getMessage());
    header('Location: ../02_restore_db/index.php');
    exit;
}
?>
