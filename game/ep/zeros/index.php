<?php include('header.php'); ?>
<?php
require_once __DIR__ . '/config.php';

try {
    $conn = get_db_connection();
    $usersTable = DB_TABLE_PREFIX . 'users';
    $result = $conn->query("SELECT id FROM `{$usersTable}` LIMIT 1");

    if ($result && $result->num_rows > 0) {
        include('content.php');
    } else {
        include('user.php');
    }

    $conn->close();
} catch (Throwable $exception) {
    error_log('[Zer0S legacy episode] ' . $exception->getMessage());
    include('installer.php');
}
?>
<?php include('footer.php'); ?>
