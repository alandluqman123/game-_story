<?php
/**
 * Make User Admin Script
 * Promotes a user to admin status
 * Usage: Run this script with user_id parameter
 * Example: http://localhost/zanyar/make_admin.php?user_id=1
 */

header('Content-Type: application/json');

require_once 'config.php';

if (!isset($_GET['user_id'])) {
    http_response_code(400);
    echo json_encode([
        'error' => 'user_id parameter required',
        'usage' => 'make_admin.php?user_id=1'
    ]);
    exit;
}

$user_id = intval($_GET['user_id']);

try {
    // Check if user exists
    $stmt = $conn->prepare('SELECT username, email FROM users WHERE user_id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
        exit;
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // Update user to admin
    $stmt = $conn->prepare('UPDATE users SET is_admin = 1 WHERE user_id = ?');
    $stmt->bind_param('i', $user_id);
    
    if ($stmt->execute()) {
        $stmt->close();
        error_log("User $user_id ({$user['username']}) promoted to admin");
        
        echo json_encode([
            'success' => true,
            'message' => "User '{$user['username']}' ({$user['email']}) is now an admin",
            'user_id' => $user_id
        ]);
    } else {
        throw new Exception($stmt->error);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
}

$conn->close();
?>
