<?php
session_start();
// Check if 'message' and 'message_type' are set in the URL
if (isset($_GET['message']) && isset($_GET['message_type'])) {
    // Sanitize the input to prevent XSS
    $_SESSION['status'] = htmlspecialchars($_GET['message_type']);
    $_SESSION['message'] = htmlspecialchars($_GET['message']);
}
?>
<div id="alert-box-db" style="display: <?php echo isset($_SESSION['status']) && isset($_SESSION['message']) ? 'block' : 'none'; ?>;">
    <div class="title-bar">
        <span class="title"><?php echo isset($_SESSION['status']) ? $_SESSION['status'] : ''; ?></span>
        <div class="title-bar-controls">
            <a href="#" id="close-btn" class="control-button">×</a>
        </div>
    </div>
    
    <?php
    // Display the message if it exists in the session
    if (isset($_SESSION['status']) && isset($_SESSION['message'])) {
        echo '<p style="margin: 20px">' . $_SESSION['message'] . '</p>';
    }
    ?>
    
    <button class="control-button accept">OK</button>
</div>

<audio id="popup-audio" src="../../audio/popup.mp3"></audio>

<script>
// Play the audio when the page loads
window.addEventListener('load', function() {
    document.getElementById('popup-audio').play().catch(function(error) {
        console.log('Audio playback failed:', error);
    });
});

// Close the alert box when the close button or OK button is clicked
document.getElementById('close-btn').addEventListener('click', function() {
    document.getElementById('alert-box-db').style.display = 'none';
});

document.querySelector('.accept').addEventListener('click', function() {
    document.getElementById('alert-box-db').style.display = 'none';
});
</script>
