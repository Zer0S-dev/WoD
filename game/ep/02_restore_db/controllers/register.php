<?php
session_start();
require_once '../../../config.php';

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
        $conn->begin_transaction();

        $stmt = $conn->prepare("INSERT INTO `{$usersTable}` (username) VALUES (?)");
        $stmt->bind_param('s', $username);
        $stmt->execute();

        $_SESSION['message'] = 'User ' . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') .
            ' registered! We\'re all set.';
        $_SESSION['message_type'] = 'success';

        // Create the narrative ghost user once, without forcing a fixed primary key.
        $ghostUsername = 'John-W';
        $ghostLife = 1;
        $ghostCreatedAt = '1995-08-28 17:30:48';
        $check = $conn->prepare("SELECT id FROM `{$usersTable}` WHERE username = ? LIMIT 1");
        $check->bind_param('s', $ghostUsername);
        $check->execute();
        $ghostExists = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$ghostExists) {
            $ghost = $conn->prepare(
                "INSERT INTO `{$usersTable}` (username, life, created_at) VALUES (?, ?, ?)"
            );
            $ghost->bind_param('sis', $ghostUsername, $ghostLife, $ghostCreatedAt);
            $ghost->execute();
            $ghost->close();
        }

        $conn->commit();
        $stmt->close();
        $conn->close();

        header('Location: ../../03_restore_color/index.php?' . http_build_query([
            'message' => $_SESSION['message'],
            'message_type' => $_SESSION['message_type'],
        ]));
        exit;

    } catch (Throwable $exception) {
        if (isset($conn) && $conn instanceof mysqli) {
            try { $conn->rollback(); } catch (Throwable $ignored) {}
            $conn->close();
        }
        error_log('[Zer0S registration] ' . $exception->getMessage());
        $_SESSION['message'] = 'Registration failed. Please try again.';
        $_SESSION['message_type'] = 'error';
        header('Location: ../index.php');
        exit;
    }
}
