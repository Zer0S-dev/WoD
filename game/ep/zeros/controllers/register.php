<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');

    if ($username === '') {
        $_SESSION['message'] = 'Username is required.';
        $_SESSION['message_type'] = 'error';
        header('Location: ../index.php');
        exit;
    }

    try {
        $conn = get_db_connection();
        $usersTable = DB_TABLE_PREFIX . 'users';
        $stmt = $conn->prepare("INSERT INTO `{$usersTable}` (username) VALUES (?)");
        $stmt->bind_param('s', $username);
        $stmt->execute();

        $_SESSION['message'] = 'User registered successfully!';
        $_SESSION['message_type'] = 'success';
        $stmt->close();
        $conn->close();
    } catch (Throwable $exception) {
        error_log('[Zer0S legacy registration] ' . $exception->getMessage());
        $_SESSION['message'] = 'Registration failed. Please try again.';
        $_SESSION['message_type'] = 'error';
    }

    header('Location: ../index.php');
    exit;
}
