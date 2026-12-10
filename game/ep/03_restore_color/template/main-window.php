<?php
require_once __DIR__ . '/alert-box.php';
require_once dirname(__DIR__, 3) . '/config.php';

try {
    $pdo = get_pdo_connection();
    $usersTable = DB_TABLE_PREFIX . 'users';
    $optionsTable = DB_TABLE_PREFIX . 'options';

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

    $userLife = (int) $pdo->query(
        "SELECT life FROM `{$usersTable}` ORDER BY id ASC LIMIT 1"
    )->fetchColumn();

    $optionsExists = (bool) $pdo->query(
        "SHOW TABLES LIKE " . $pdo->quote($optionsTable)
    )->fetchColumn();

    if (!$optionsExists) {
        $pdo->exec("
            CREATE TABLE `{$optionsTable}` (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                s3r SMALLINT UNSIGNED NOT NULL DEFAULT 255,
                s3g SMALLINT UNSIGNED NOT NULL DEFAULT 255,
                s3b SMALLINT UNSIGNED NOT NULL DEFAULT 255
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $pdo->exec(
            "INSERT INTO `{$optionsTable}` (s3r, s3g, s3b) VALUES (255, 255, 255)"
        );
    }

    echo '
    <div class="window" id="main-window">
      <div class="title-bar">
        <span class="title" id="my-computer-title" style="display:none;">My Computer</span>
        <span class="title" id="settings-title" style="display:none;">Settings</span>
        <span class="title" id="my-documents-title" style="display:none;">My Documents</span>
        <div class="title-bar-controls">
          <a href="#" class="control-button" data-window-action="minimize" data-window="main-window" aria-label="Réduire">_</a>
          <a href="#" class="control-button" data-window-action="maximize" data-window="main-window" aria-label="Agrandir">□</a>
          <a href="#" id="main-close-button" class="control-button">×</a>
        </div>
      </div>
      <div class="window-body"><div id="my-computer">';
    include __DIR__ . '/my-computer.php';
    echo '</div></div></div>';

} catch (Throwable $exception) {
    error_log('[Zer0S color episode] ' . $exception->getMessage());
    header('Location: ../02_restore_db/index.php');
    exit;
}
?>

<script>
    const userLife = <?= json_encode($userLife ?? 1) ?>;
    if (userLife > 1) {
        document.body.style.opacity = '1';
        document.body.style.filter = 'grayscale(0)';
    }
</script>
