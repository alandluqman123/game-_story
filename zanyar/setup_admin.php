<?php
/**
 * Setup Admin Column in Users Table
 * This script adds the is_admin column if it doesn't exist
 * and sets up a default admin account
 */

header('Content-Type: application/json');

require_once 'config.php';

// Check if is_admin column exists
$stmt = $conn->prepare("SHOW COLUMNS FROM users LIKE 'is_admin'");
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Column doesn't exist, add it
    $alterQuery = "ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0 AFTER password_hash";
    if ($conn->query($alterQuery)) {
        echo json_encode([
            'success' => true,
            'message' => 'is_admin column added successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to add is_admin column: ' . $conn->error
        ]);
    }
} else {
    echo json_encode([
        'success' => true,
        'message' => 'is_admin column already exists'
    ]);
}

$stmt->close();
$conn->close();
?>
