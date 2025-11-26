<?php
require_once 'config.php';

$image_url = 'https://www.pngall.com/wp-content/uploads/2/Video-Game-PNG-HD-Image.png';

// Update all games with this image URL
$stmt = $conn->prepare('UPDATE games SET image_url = ?');
$stmt->bind_param('s', $image_url);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => "Updated all products with test image",
        'affected_rows' => $stmt->affected_rows
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
