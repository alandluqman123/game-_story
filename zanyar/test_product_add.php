<?php
/**
 * Test the product add endpoint directly
 */

// Suppress error display
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json');

require_once 'config.php';

// Test data
$data = [
    'admin_id' => 1,
    'title' => 'Test Game Title',
    'description' => 'Test game description',
    'price' => 29.99,
    'platform' => 'PC',
    'category' => 'Action',
    'stock_quantity' => 50,
    'discount_percentage' => 10,
    'image_url' => 'https://example.com/game.jpg'
];

echo json_encode(['test' => 'starting', 'data' => $data], JSON_PRETTY_PRINT);
echo "\n";

// Verify admin user
$input = json_encode($data);
$decoded = json_decode($input, true);

if (!isset($decoded['admin_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Check if user is admin
$admin_id = intval($decoded['admin_id']);
$stmt = $conn->prepare('SELECT is_admin FROM users WHERE user_id = ? AND is_admin = 1');
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $conn->error]);
    exit;
}
$stmt->bind_param('i', $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    echo json_encode(['success' => false, 'error' => 'User is not admin or does not exist']);
    exit;
}
$stmt->close();
echo json_encode(['admin_check' => 'passed']) . "\n";

// Validate input
$title = trim($decoded['title'] ?? '');
$price = floatval($decoded['price'] ?? 0);
$platform = trim($decoded['platform'] ?? '');
$category = trim($decoded['category'] ?? '');
$stock = intval($decoded['stock_quantity'] ?? 0);
$discount = intval($decoded['discount_percentage'] ?? 0);
$description = trim($decoded['description'] ?? '');
$image_url = trim($decoded['image_url'] ?? '');

echo json_encode([
    'validation' => [
        'title' => $title,
        'price' => $price,
        'platform' => $platform,
        'category' => $category,
        'stock' => $stock,
        'discount' => $discount,
        'description' => $description,
        'image_url' => $image_url
    ]
], JSON_PRETTY_PRINT) . "\n";

if (empty($title) || $price <= 0 || empty($platform)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

try {
    // Insert product
    echo json_encode(['step' => 'preparing insert statement']) . "\n";
    
    $stmt = $conn->prepare('
        INSERT INTO games (title, description, price, discount_percentage, platform, category, image_url, stock_quantity)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ');
    
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    echo json_encode(['step' => 'binding parameters']) . "\n";
    
    $stmt->bind_param('ssdissi', $title, $description, $price, $discount, $platform, $category, $image_url, $stock);
    
    echo json_encode(['step' => 'executing statement']) . "\n";
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    
    echo json_encode(['step' => 'getting insert id']) . "\n";
    
    $product_id = $stmt->insert_id;
    $stmt->close();
    
    // Log action
    error_log("Admin $admin_id added product: $title (ID: $product_id)");
    
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Product added successfully',
        'product_id' => $product_id
    ]);
    
} catch (Exception $e) {
    error_log('Add product error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to add product: ' . $e->getMessage()]);
}

$conn->close();
?>
