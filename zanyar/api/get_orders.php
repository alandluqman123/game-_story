<?php
/**
 * Get All Orders
 * Returns all orders in the system
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config.php';

try {
    $stmt = $conn->prepare('
        SELECT 
            o.order_id, 
            o.user_id, 
            o.order_date, 
            o.total_amount, 
            o.status,
            u.username,
            u.first_name
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.user_id
        ORDER BY o.order_date DESC
        LIMIT 100
    ');
    
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = [];
    
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    $stmt->close();
    
    http_response_code(200);
    echo json_encode($orders);
    
} catch (Exception $e) {
    error_log('Get orders error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch orders']);
}

$conn->close();
?>
