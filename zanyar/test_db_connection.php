<?php
/**
 * Database Connection Test Script
 * This script tests the connection to the MySQL database
 */

// Import database configuration
require_once 'config.php';

// Test Results Array
$results = [
    'timestamp' => date('Y-m-d H:i:s'),
    'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'php_version' => phpversion(),
    'connection' => []
];

// Test 1: Check if MySQLi is installed
$results['mysqli_installed'] = extension_loaded('mysqli') ? 'Yes' : 'No';

// Test 2: Database Connection
if ($conn->connect_error) {
    $results['connection']['status'] = 'FAILED';
    $results['connection']['error'] = $conn->connect_error;
    $results['connection']['code'] = $conn->connect_errno;
} else {
    $results['connection']['status'] = 'SUCCESS';
    $results['connection']['host'] = $servername;
    $results['connection']['username'] = $username;
    $results['connection']['database'] = $database;
    $results['connection']['charset'] = $conn->get_charset()->charset;
    
    // Test 3: Check if tables exist
    $tables = [];
    $tableQuery = "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = '$database'";
    $tableResult = $conn->query($tableQuery);
    
    if ($tableResult) {
        while ($row = $tableResult->fetch_assoc()) {
            $tables[] = $row['TABLE_NAME'];
        }
    }
    
    $results['tables'] = [
        'count' => count($tables),
        'list' => $tables
    ];
    
    // Test 4: Check users table structure
    if (in_array('users', $tables)) {
        $columnQuery = "DESCRIBE users";
        $columnResult = $conn->query($columnQuery);
        $columns = [];
        
        if ($columnResult) {
            while ($row = $columnResult->fetch_assoc()) {
                $columns[] = [
                    'field' => $row['Field'],
                    'type' => $row['Type'],
                    'null' => $row['Null'],
                    'key' => $row['Key']
                ];
            }
        }
        
        $results['users_table'] = [
            'exists' => true,
            'columns' => $columns
        ];
    }
    
    // Test 5: Test query execution
    $testQuery = "SELECT COUNT(*) as total FROM users";
    $testResult = $conn->query($testQuery);
    
    if ($testResult) {
        $row = $testResult->fetch_assoc();
        $results['query_test'] = [
            'status' => 'SUCCESS',
            'total_users' => $row['total']
        ];
    } else {
        $results['query_test'] = [
            'status' => 'FAILED',
            'error' => $conn->error
        ];
    }
}

// Output results
header('Content-Type: application/json');
echo json_encode($results, JSON_PRETTY_PRINT);

$conn->close();
?>
