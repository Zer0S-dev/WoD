<?php
session_start();

require_once dirname(__DIR__, 2) . '/config.php';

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

    $user = $pdo->query(
        "SELECT life FROM `{$usersTable}` ORDER BY id ASC LIMIT 1"
    )->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header('Location: ../02_restore_db/index.php');
        exit;
    }

    if ((int) $user['life'] < 2) {
        header('Location: ../03_restore_color/index.php');
        exit;
    }
} catch (Throwable $exception) {
    error_log('[Zer0S EP04] ' . $exception->getMessage());
    header('Location: ../02_restore_db/index.php');
    exit;
}

if (empty($_SESSION['wod_ep04_csrf'])) {
    $_SESSION['wod_ep04_csrf'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['wod_ep04_files'])) {
    $_SESSION['wod_ep04_files'] = [
        'image_01' => ['renamed' => false, 'opened' => false],
        'image_02' => ['renamed' => false, 'opened' => false],
        'image_03' => ['renamed' => false, 'opened' => false],
    ];
}

$ep04Files = $_SESSION['wod_ep04_files'];

require_once __DIR__ . '/template/header.php';
require_once __DIR__ . '/template/main-window.php';
require_once __DIR__ . '/template/content.php';
require_once __DIR__ . '/template/footer.php';
?>