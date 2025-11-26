<?php
/**
 * Get All Users
 * Returns all registered users
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config.php';

try {
    $stmt = $conn->prepare('
        SELECT 
            user_id, 
            username, 
            email, 
            first_name, 
            last_name, 
            phone,
            created_at,
            is_admin
        FROM users
        ORDER BY created_at DESC
        LIMIT 200
    ');
    
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $users = [];
    
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    
    $stmt->close();
    
    http_response_code(200);
    echo json_encode($users);
    
} catch (Exception $e) {
    error_log('Get users error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch users']);
}

$conn->close();
?>
