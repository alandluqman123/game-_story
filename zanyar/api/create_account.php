<?php
/**
 * Account Creation API Endpoint
 * Handles user registration and account creation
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
$requiredFields = ['firstName', 'lastName', 'username', 'email', 'password'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        $response['error'] = ucfirst($field) . ' is required';
        echo json_encode($response);
        exit;
    }
}

// Sanitize inputs
$firstName = trim($data['firstName']);
$lastName = trim($data['lastName']);
$username = trim($data['username']);
$email = trim($data['email']);
$phone = isset($data['phone']) ? trim($data['phone']) : '';
$password = $data['password'];

// Validation rules
$errors = [];

// Validate first name
if (strlen($firstName) < 2 || strlen($firstName) > 50) {
    $errors[] = 'First name must be between 2 and 50 characters';
}

// Validate last name
if (strlen($lastName) < 2 || strlen($lastName) > 50) {
    $errors[] = 'Last name must be between 2 and 50 characters';
}

// Validate username
if (strlen($username) < 3 || strlen($username) > 50) {
    $errors[] = 'Username must be between 3 and 50 characters';
}
if (!preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
    $errors[] = 'Username can only contain letters, numbers, hyphens, and underscores';
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email address';
}

// Validate phone if provided
if (!empty($phone)) {
    if (strlen($phone) < 7 || strlen($phone) > 15) {
        $errors[] = 'Phone number must be between 7 and 15 characters';
    }
}

// Validate password
if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters long';
}

// Return validation errors
if (!empty($errors)) {
    http_response_code(400);
    $response['error'] = implode('; ', $errors);
    echo json_encode($response);
    exit;
}

try {
    // Check if username already exists
    $stmt = $conn->prepare('SELECT user_id FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        http_response_code(409);
        $response['error'] = 'Username already exists. Please choose a different username.';
        echo json_encode($response);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Check if email already exists
    $stmt = $conn->prepare('SELECT user_id FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        http_response_code(409);
        $response['error'] = 'Email already registered. Please use a different email or log in.';
        echo json_encode($response);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Hash password using bcrypt
    $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

    // Insert new user
    $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, first_name, last_name, phone) VALUES (?, ?, ?, ?, ?, ?)');
    
    if (!$stmt) {
        throw new Exception('Prepare statement failed: ' . $conn->error);
    }

    $stmt->bind_param('ssssss', $username, $email, $passwordHash, $firstName, $lastName, $phone);
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }

    $userId = $stmt->insert_id;
    $stmt->close();

    // Log successful account creation
    error_log("New account created - User ID: {$userId}, Username: {$username}, Email: {$email}");

    // Return success response
    http_response_code(201);
    $response['success'] = true;
    $response['message'] = 'Account created successfully';
    $response['user_id'] = $userId;
    echo json_encode($response);

} catch (Exception $e) {
    // Log error
    error_log("Account creation error: " . $e->getMessage());
    
    http_response_code(500);
    $response['error'] = 'An error occurred while creating your account. Please try again later.';
    echo json_encode($response);
}

$conn->close();
?>
