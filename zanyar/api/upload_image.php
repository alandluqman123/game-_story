<?php
/**
 * Admin - Upload Product Image
 * Handles image file uploads for products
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
if (!isset($_POST['admin_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Check if user is admin
$admin_id = intval($_POST['admin_id']);
$stmt = $conn->prepare('SELECT is_admin FROM users WHERE user_id = ? AND is_admin = 1');
if (!$stmt) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Admin access required']);
    exit;
}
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

// Check if file was uploaded
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No image file provided or upload error']);
    exit;
}

$file = $_FILES['image'];
$filename = $file['name'];
$filetype = $file['type'];
$filesize = $file['size'];
$filetmp = $file['tmp_name'];

// Validate file type
$allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($filetype, $allowed_types)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed']);
    exit;
}

// Validate file size (max 5MB)
if ($filesize > 5242880) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'File size exceeds 5MB limit']);
    exit;
}

// Create uploads directory if it doesn't exist
$upload_dir = '../uploads/';
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0755, true)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to create upload directory']);
        exit;
    }
}

// Generate unique filename
$file_ext = pathinfo($filename, PATHINFO_EXTENSION);
$new_filename = 'game_' . time() . '_' . uniqid() . '.' . $file_ext;
$file_path = $upload_dir . $new_filename;

// Move uploaded file
if (!move_uploaded_file($filetmp, $file_path)) {
    http_response_code(500);
    error_log("Failed to move uploaded file from $filetmp to $file_path");
    echo json_encode(['success' => false, 'error' => 'Failed to save uploaded file']);
    exit;
}

// Verify the file exists
if (!file_exists($file_path)) {
    http_response_code(500);
    error_log("File does not exist after upload: $file_path");
    echo json_encode(['success' => false, 'error' => 'File was not saved correctly']);
    exit;
}

// Return the relative URL path
$image_url = 'uploads/' . $new_filename;

error_log("Admin $admin_id uploaded image: $new_filename to $file_path");

http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Image uploaded successfully',
    'image_url' => $image_url,
    'file_path' => $file_path,
    'filename' => $new_filename
]);

$conn->close();
?>
