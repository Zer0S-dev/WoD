<?php
session_start();
require_once '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    if (empty($username)) {
        $_SESSION['message'] = 'Username is required.';
        $_SESSION['message_type'] = 'error';
        header('Location: ../index.php');
        exit;
    }
    $conn = get_db_connection();
    $stmt = $conn->prepare("INSERT INTO users (username) VALUES (?)");
    if ($stmt === false) {
        die('MySQL prepare error: ' . $conn->error);
    }
    $stmt->bind_param('s', $username);
    if ($stmt->execute()) {
        $_SESSION['message'] = 'User registered successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Error registering user: ' . $stmt->error;
        $_SESSION['message_type'] = 'error';
    }
    $user_id = $stmt->insert_id;
    $stmt->close();
    $conn->close();
    header('Location: ../index.php');
    exit;
}
?>
