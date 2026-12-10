<div id="message-box">
    <div class="title-bar">
        <span class="title">La Team DWWM 95</span>
        <div class="title-bar-controls">
            <a href="#" onclick="closeMessageBox()" class="control-button">×</a>
        </div>
    </div>
    <?php
    session_start();
    if (isset($_SESSION['message'])) {
        $message_type = $_SESSION['message_type'] ?? 'info';
        echo "<div class='message $message_type'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
    ?>
    <button onclick="closeMessageBox()" class="control-button accept">OK</button>
</div>

<input type="checkbox" id="minimize" class="toggle-input">
<input type="checkbox" id="maximize" class="toggle-input">
<div class="window" id="main-window">
    <div class="title-bar">
        <span class="title">La Team DWWM 95</span>
        <div class="title-bar-controls">
            <label for="minimize" class="control-button">_</label>
            <label for="maximize" class="control-button">□</label>
            <a href="../../index.php" class="control-button">×</a>
        </div>
    </div>
    <div class="window-body">
        <h1>Réparer ZerOS 95</h1>
        <p>Il semble que votre ZerOS 95 ait rencontré un problème ! Pas de panique, quelques informations suffiront pour le réparer rapidement.</p>
        <form action="controllers/db-install.php" method="post">
            <label for="db-host">Nom de l'hôte (Host):</label><br>
            <input type="text" id="db-host" name="db_host" placeholder="ex: localhost" required><br><br>
            <label for="db-name">Nom de la base de données (Database Name):</label><br>
            <input type="text" id="db-name" name="db_name" placeholder="ex: my_database" required><br><br>
            <label for="db-user">Nom d'utilisateur (Username):</label><br>
            <input type="text" id="db-user" name="db_user" placeholder="ex: root" required><br><br>
            <label for="db-password">Mot de passe (Password):</label><br>
            <input type="password" id="db-password" name="db_password" placeholder="Votre mot de passe" required><br><br>
            <input type="submit" class="button" value="Installer">
        </form>
    </div>
</div>
</div>
