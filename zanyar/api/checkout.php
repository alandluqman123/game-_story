<?php
// Process checkout and create order
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['items']) || !isset($data['total_amount'])) {
        throw new Exception("Missing required fields");
    }
    
    $user_id = (int)($data['user_id'] ?? 1); // Default to user 1 if not specified
    $items = $data['items'];
    $total_amount = (float)$data['total_amount'];
    $tax_amount = (float)($data['tax_amount'] ?? 0);
    $subtotal_amount = (float)($data['subtotal_amount'] ?? 0);
    $payment_method = $data['payment_method'] ?? 'Credit Card';
    
    // Start transaction
    $conn->begin_transaction();
    
    // Create order
    $sql = "INSERT INTO orders (user_id, total_amount, tax_amount, subtotal_amount, payment_method, status)
            VALUES (?, ?, ?, ?, ?, 'Completed')";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("iddds", $user_id, $total_amount, $tax_amount, $subtotal_amount, $payment_method);
    $stmt->execute();
    $order_id = $conn->insert_id;
    
    // Add order items
    $sql = "INSERT INTO order_items (order_id, game_id, quantity, unit_price) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    foreach ($items as $item) {
        $game_id = (int)$item['id'];
        $quantity = (int)$item['quantity'];
        $unit_price = (float)$item['price'];
        
        $stmt->bind_param("iiii", $order_id, $game_id, $quantity, $unit_price);
        $stmt->execute();
    }
    
    // Clear user's cart
    $sql = "DELETE FROM shopping_cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'order_id' => $order_id,
        'message' => 'Order placed successfully!'
    ]);
    
    $stmt->close();
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
