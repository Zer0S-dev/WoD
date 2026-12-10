<?php include('header.php'); ?>
<?php
if (file_exists('config.php')) {
    include('config.php');
    $conn = get_db_connection();
    $result = $conn->query("SELECT id FROM users LIMIT 1");
    if ($result && $result->num_rows > 0) {
        // If any user ID exists, include content.php
        include('content.php');
    } else {
        // If no user ID exists, include installer.php
        include('user.php');
    }
} else {
    // If config.php doesn't exist, show installer.php
    include('installer.php');
}
?>
<?php include('footer.php'); ?>
