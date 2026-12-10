<?php
include_once('config.php');
?>
<input type="checkbox" id="minimize" class="toggle-input">
<input type="checkbox" id="maximize" class="toggle-input">
<div class="window" id="main-window">
    <div class="title-bar">
        <span class="title">La Team DWWM 95</span>
        <div class="title-bar-controls">
            <label for="minimize" class="control-button">_</label>
            <label for="maximize" class="control-button">□</label>
            <!--modifier lien pour ajout icon-->
            <a href="../desktop.php" class="control-button">×</a>
        </div>
    </div>
    <div class="window-body">
        <?php
        $conn = get_db_connection();
        $result = $conn->query("SELECT username FROM users ORDER BY id ASC LIMIT 1");
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $username = $row['username'];
            echo "<h1>Salut, $username</h1>";
        } else {
            echo "<h1>On se connait ?</h1>";
        }
        ?>
        <p>Super de te voir ici, je crois qu'il y a du nouveau sur le bureau.</p>
    </div>
</div>
