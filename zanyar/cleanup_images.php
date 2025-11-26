<?php
require_once 'config.php';

// Get all games with empty/null images
$result = $conn->query('SELECT game_id, title FROM games WHERE image_url IS NULL OR image_url = "" OR image_url = "null"');

if (!$result) {
    echo json_encode(['error' => $conn->error]);
    exit;
}

$updated = 0;
while ($row = $result->fetch_assoc()) {
    $game_id = $row['game_id'];
    $title = $row['title'];
    
    // Create a simple SVG with the game title
    $svg_url = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='250' height='300'%3E%3Crect fill='%23667eea' width='250' height='300'/%3E%3Ctext x='50%25' y='50%25' font-size='16' fill='white' text-anchor='middle' dominant-baseline='middle' style='font-weight: bold;'%3E" . substr(urlencode($title), 0, 60) . "%3C/text%3E%3C/svg%3E";
    
    $stmt = $conn->prepare('UPDATE games SET image_url = ? WHERE game_id = ?');
    $stmt->bind_param('si', $svg_url, $game_id);
    
    if ($stmt->execute()) {
        $updated++;
    }
    $stmt->close();
}

echo json_encode([
    'success' => true,
    'message' => "Cleanup completed. Updated $updated games with SVG placeholders."
]);

$conn->close();
?>
