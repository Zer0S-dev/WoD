<?php
require_once __DIR__ . '/config.php';
$usersTable = DB_TABLE_PREFIX . 'users';
?>
<input type="checkbox" id="minimize" class="toggle-input">
<input type="checkbox" id="maximize" class="toggle-input">
<div class="window" id="main-window">
    <div class="title-bar">
        <span class="title">La Team DWWM 95</span>
        <div class="title-bar-controls">
            <label for="minimize" class="control-button">_</label>
            <label for="maximize" class="control-button">□</label>
            <a href="../desktop.php" class="control-button">×</a>
        </div>
    </div>
    <div class="window-body">
        <?php
        try {
            $conn = get_db_connection();
            $result = $conn->query(
                "SELECT username FROM `{$usersTable}` ORDER BY id ASC LIMIT 1"
            );
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo '<h1>Salut, ' .
                    htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') . '</h1>';
            } else {
                echo '<h1>On se connait ?</h1>';
            }
            $conn->close();
        } catch (Throwable $exception) {
            error_log('[Zer0S legacy content] ' . $exception->getMessage());
            echo '<h1>Database unavailable</h1>';
        }
        ?>
        <p>Super de te voir ici, je crois qu'il y a du nouveau sur le bureau.</p>
    </div>
</div>
