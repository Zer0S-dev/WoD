<?php
session_start();
require_once '../../../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';

    if (empty($username)) {
        $_SESSION['message'] = 'Username is required.';
        $_SESSION['message_type'] = 'error';
        header('Location: ../index.php');
        exit;
    }
    $conn = get_db_connection();
    $conn->begin_transaction();
    // Insert the main user
    $stmt = $conn->prepare("INSERT INTO users (username) VALUES (?)");
    if ($stmt === false) {
        $conn->rollback(); // Rollback transaction on error
        die('MySQL prepare error: ' . $conn->error);
    }

    $stmt->bind_param('s', $username);
    if ($stmt->execute()) {
        $_SESSION['message'] = 'User ' . htmlspecialchars($username) . ' registered ! We\'re all set.';
        $_SESSION['message_type'] = 'success';
        // Get the last inserted user ID
        $user_id = $conn->insert_id;
    } else {
        $conn->rollback(); // Rollback transaction on error
        $_SESSION['message'] = 'Error registering user: ' . $stmt->error;
        $_SESSION['message_type'] = 'error';
        $stmt->close();
        $conn->close();
        header('Location: ../index.php');
        exit;
    }

    // Check if ghost ID already exists
    $ghost_id = 666;
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM users WHERE id = ?");
    $stmt_check->bind_param('i', $ghost_id);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        // Handle duplicate ID, you can either skip inserting Phil or use another ID
        $ghost_id = $conn->insert_id + 1; // Use the next available ID for the ghost user
    }

    // Insert the ghost user with a unique ID
    $ghost_username = 'John-W';
    $ghost_life = 1;
    $ghost_created_at = '1995-08-28 17:30:48';
    $stmt_ghost = $conn->prepare("INSERT INTO users (id, username, life, created_at) VALUES (?, ?, ?, ?)");
    if ($stmt_ghost === false) {
        $conn->rollback(); // Rollback transaction on error
        die('MySQL prepare error: ' . $conn->error);
    }

    $stmt_ghost->bind_param('isis', $ghost_id, $ghost_username, $ghost_life, $ghost_created_at);
    if (!$stmt_ghost->execute()) {
        $conn->rollback(); // Rollback transaction on error
        $_SESSION['message'] = 'Error registering ghost user: ' . $stmt_ghost->error;
        $_SESSION['message_type'] = 'error';
        $stmt->close();
        $stmt_ghost->close();
        $conn->close();
        header('Location: ../index.php');
        exit;
    }

    // Commit transaction
    $conn->commit();
    $stmt->close();
    $stmt_ghost->close();
    $conn->close();
        // Set session variables to pass status and message
header('Location: ../../03_restore_color/index.php?message=' . urlencode($_SESSION['message']) . '&message_type=' . urlencode($_SESSION['message_type']));
exit;
}
?>
