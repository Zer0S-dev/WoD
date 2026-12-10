<div id="message-box">
    <div class="title-bar">
        <span class="title">La Team DWWM 95</span>
        <div class="title-bar-controls">
            <a href="#" onclick="closeMessageBox()" class="control-button">×</a>
        </div>
    </div>
    <?php
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (isset($_SESSION['message'])) {
        $messageType = $_SESSION['message_type'] ?? 'info';
        echo "<div class='message " . htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') . "'>" .
            htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') . "</div>";
        unset($_SESSION['message'], $_SESSION['message_type']);
    }
    ?>
    <button onclick="closeMessageBox()" class="control-button accept">OK</button>
</div>

<input type="checkbox" id="minimize" class="toggle-input">
<input type="checkbox" id="maximize" class="toggle-input">
<div class="window" id="main-window">
    <div class="title-bar">
        <span class="title">ZerOS 95 - Database repair</span>
        <div class="title-bar-controls">
            <label for="minimize" class="control-button">_</label>
            <label for="maximize" class="control-button">□</label>
            <a href="../../index.php" class="control-button">×</a>
        </div>
    </div>
    <div class="window-body">
        <h1>Réparer ZerOS 95</h1>
        <p>La base de données du jeu doit être initialisée avant de continuer.</p>
        <p>Les identifiants MySQL sont configurés par l'administrateur du site, pas par le joueur.</p>
        <a class="button" href="../../install.php">Initialiser les tables du jeu</a>
    </div>
</div>
