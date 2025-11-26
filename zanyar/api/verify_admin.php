<?php
/**
 * Admin Authentication & Verification
 * Ensures only admin users can access admin panel
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config.php';

// Check if user is authenticated as admin
function isAdminUser() {
    // Check if user_id is provided (from client-side session)
    $userId = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
    
    if (!$userId) {
        return false;
    }

    global $conn;
    
    // Query user to check admin status
    $stmt = $conn->prepare('SELECT user_id, is_admin FROM users WHERE user_id = ?');
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user && $user['is_admin'] == 1;
}

// Get admin user info
function getAdminUser() {
    $userId = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
    
    if (!$userId) {
        return null;
    }

    global $conn;
    
    $stmt = $conn->prepare('SELECT user_id, username, email, first_name FROM users WHERE user_id = ? AND is_admin = 1');
    if (!$stmt) {
        return null;
    }
    
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

// Verify admin access
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isAdminUser()) {
        $user = getAdminUser();
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'user' => $user
        ]);
    } else {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Unauthorized - Admin access required'
        ]);
    }
    exit;
}

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
?>
