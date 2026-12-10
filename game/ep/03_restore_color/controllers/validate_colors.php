<?php
require_once '../../../config.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $conn = get_db_connection();
    $optionsTable = DB_TABLE_PREFIX . 'options';
    $usersTable = DB_TABLE_PREFIX . 'users';

    if (isset($_GET['update']) && $_GET['update'] === 'true') {
        // Legacy progression behavior retained for now; per-player progression
        // and a POST/CSRF-protected endpoint are the next audit item.
        $stmt = $conn->prepare("UPDATE `{$usersTable}` SET life = 2");
        $stmt->execute();
        echo json_encode(['success' => 'Life updated successfully.']);
    } else {
        $result = $conn->query(
            "SELECT s3r, s3g, s3b FROM `{$optionsTable}` ORDER BY id ASC LIMIT 1"
        );

        if ($result->num_rows > 0) {
            $rgb = $result->fetch_assoc();
            echo json_encode([
                'red' => (int) $rgb['s3r'],
                'green' => (int) $rgb['s3g'],
                'blue' => (int) $rgb['s3b'],
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'RGB values not found.']);
        }
    }

    $conn->close();
} catch (Throwable $exception) {
    error_log('[Zer0S colors] ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database operation failed.']);
}
