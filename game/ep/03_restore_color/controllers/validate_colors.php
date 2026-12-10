<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('../../../config.php');

// Fetch RGB values from the database
function get_rgb_values() {
    $conn = get_db_connection();
    $sql = "SELECT s3r, s3g, s3b FROM options LIMIT 1"; // Assuming there's only one row for the RGB values
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row;
    } else {
        return null;
    }
}

// Update the "life" value for all users
function update_user_life() {
    $conn = get_db_connection();
    $sql = "UPDATE users SET life = 2"; // Update the life value for all users
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Handling GET requests
header('Content-Type: application/json');
if (isset($_GET['update']) && $_GET['update'] === 'true') {
    // Perform update for all users
    if (update_user_life()) {
        echo json_encode(['success' => 'Life updated successfully for all users.']);
    } else {
        echo json_encode(['error' => 'Failed to update life value.']);
    }
} else {
    // Fetch and return the RGB values
    $rgb_values = get_rgb_values();
    if ($rgb_values) {
        echo json_encode([
            'red' => $rgb_values['s3r'],
            'green' => $rgb_values['s3g'],
            'blue' => $rgb_values['s3b']
        ]);
    } else {
        echo json_encode(['error' => 'RGB values not found.']);
    }
}
?>
