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
        <h1>User Registration</h1>
        <form method="POST" action="controllers/register.php">
      <label for="name">Name:</label>
      <input type="text" id="name" name="username" required><br><br>
      <input type="submit" class="button" value="Register">
  </form>

    </div>
</div>
