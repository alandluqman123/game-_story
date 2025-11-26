<?php
require_once 'config.php';

// Get games table structure
$result = $conn->query("DESCRIBE games");

if (!$result) {
    echo json_encode(['error' => 'Failed to describe table: ' . $conn->error]);
    exit;
}

echo "<h2>Games Table Structure:</h2>";
echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
    echo "</tr>";
}
echo "</table>";

// Try to insert a test product to see the exact error
echo "<h2>Test Insert:</h2>";
$stmt = $conn->prepare('
    INSERT INTO games (title, description, price, discount_percentage, platform, category, image_url, stock_quantity)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
');

if (!$stmt) {
    echo "Prepare error: " . $conn->error;
} else {
    $title = "Test Game";
    $description = "Test Description";
    $price = 29.99;
    $discount = 10;
    $platform = "PC";
    $category = "Action";
    $image_url = "test.jpg";
    $stock = 50;
    
    echo "<pre>";
    echo "Values being inserted:\n";
    echo "Title: '" . $title . "'\n";
    echo "Description: '" . $description . "'\n";
    echo "Price: " . $price . "\n";
    echo "Discount: " . $discount . "\n";
    echo "Platform: '" . $platform . "' (length: " . strlen($platform) . ")\n";
    echo "Category: '" . $category . "'\n";
    echo "Image: '" . $image_url . "'\n";
    echo "Stock: " . $stock . "\n";
    echo "</pre>";
    
    $stmt->bind_param('ssdsissi', $title, $description, $price, $discount, $platform, $category, $image_url, $stock);
    
    if (!$stmt->execute()) {
        echo "Execute error: " . $stmt->error;
    } else {
        echo "Test insert successful! Product ID: " . $stmt->insert_id;
    }
    $stmt->close();
}

$conn->close();
?>
