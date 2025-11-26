<?php
/**
 * Admin - Delete Product
 * Deletes a product
 */

// Suppress error display
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

// Verify admin user
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!isset($data['admin_id']) || !isset($data['product_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Check if user is admin
$admin_id = intval($data['admin_id']);
$stmt = $conn->prepare('SELECT is_admin FROM users WHERE user_id = ? AND is_admin = 1');
$stmt->bind_param('i', $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Admin access required']);
    exit;
}
$stmt->close();

$product_id = intval($data['product_id']);

try {
    // Delete product
    $stmt = $conn->prepare('DELETE FROM games WHERE game_id = ?');
    
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    $stmt->bind_param('i', $product_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    
    if ($stmt->affected_rows === 0) {
        $stmt->close();
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Product not found']);
        exit;
    }
    
    $stmt->close();
    
    // Log action
    error_log("Admin $admin_id deleted product ID: $product_id");
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Product deleted successfully'
    ]);
    
} catch (Exception $e) {
    error_log('Delete product error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to delete product']);
}

$conn->close();
?>
