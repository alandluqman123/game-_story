<?php
// Remove item from shopping cart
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
        throw new Exception("Missing required fields");
    }
    
    $user_id = (int)$data['user_id'];
    $game_id = (int)$data['game_id'];
    
    $sql = "DELETE FROM shopping_cart WHERE user_id = ? AND game_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
