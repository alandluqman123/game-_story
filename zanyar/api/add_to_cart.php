<?php
// Add item to shopping cart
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
    
    if (!isset($data['user_id']) || !isset($data['game_id'])) {
        throw new Exception("Missing required fields: user_id and game_id");
    }
    
    $user_id = (int)$data['user_id'];
    $game_id = (int)$data['game_id'];
    $quantity = (int)($data['quantity'] ?? 1);
    
    // Check if item already in cart
    $sql = "SELECT cart_id FROM shopping_cart WHERE user_id = ? AND game_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update quantity
        $sql = "UPDATE shopping_cart SET quantity = quantity + ? WHERE user_id = ? AND game_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $quantity, $user_id, $game_id);
        $stmt->execute();
    } else {
        // Insert new item
        $sql = "INSERT INTO shopping_cart (user_id, game_id, quantity) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $user_id, $game_id, $quantity);
        $stmt->execute();
    }
    
    echo json_encode(['success' => true, 'message' => 'Item added to cart']);
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
