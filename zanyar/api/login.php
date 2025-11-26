<?php
/**
 * Login API Endpoint
 * Handles user authentication
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate input
$response = ['success' => false, 'error' => null];

// Check if all required fields are provided
if (empty($data['email']) || empty($data['password'])) {
    http_response_code(400);
    $response['error'] = 'Email/username and password are required';
    echo json_encode($response);
    exit;
}

$emailOrUsername = trim($data['email']);
$password = $data['password'];

try {
    // Check if user exists (by email or username)
    $stmt = $conn->prepare('SELECT user_id, username, email, password_hash, first_name, last_name FROM users WHERE email = ? OR username = ?');
    
    if (!$stmt) {
        throw new Exception('Prepare statement failed: ' . $conn->error);
    }

    $stmt->bind_param('ss', $emailOrUsername, $emailOrUsername);
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }

    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(401);
        $response['error'] = 'Invalid email/username or password';
        echo json_encode($response);
        $stmt->close();
        exit;
    }

    $user = $result->fetch_assoc();
    $stmt->close();

    // Verify password
    if (!password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        $response['error'] = 'Invalid email/username or password';
        echo json_encode($response);
        exit;
    }

    // Login successful
    http_response_code(200);
    $response['success'] = true;
    $response['message'] = 'Login successful';
    $response['user_id'] = $user['user_id'];
    $response['username'] = $user['username'];
    $response['email'] = $user['email'];
    $response['first_name'] = $user['first_name'];
    $response['last_name'] = $user['last_name'];
    
    // Log successful login
    error_log("User logged in - User ID: {$user['user_id']}, Username: {$user['username']}");

    echo json_encode($response);

} catch (Exception $e) {
    // Log error
    error_log("Login error: " . $e->getMessage());
    
    http_response_code(500);
    $response['error'] = 'An error occurred during login. Please try again later.';
    echo json_encode($response);
}

$conn->close();
?>
