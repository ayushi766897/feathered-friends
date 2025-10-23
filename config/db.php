<?php
// Database configuration with multiple fallback options
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'ayushiuserdata');

// Alternative configurations for different environments
$configs = [
    // Default XAMPP/WAMP configuration
    [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'database' => 'ayushiuserdata'
    ],
    // Alternative localhost configuration
    [
        'host' => '127.0.0.1',
        'username' => 'root',
        'password' => '',
        'database' => 'ayushiuserdata'
    ],
    // Default configuration with port
    [
        'host' => 'localhost:3306',
        'username' => 'root',
        'password' => '',
        'database' => 'ayushiuserdata'
    ]
];

// Create database connection with fallback options
function getDBConnection() {
    global $configs;
    
    foreach ($configs as $config) {
        try {
            // Create connection
            $conn = new mysqli($config['host'], $config['username'], $config['password'], $config['database']);
            
            // Check connection
            if ($conn->connect_error) {
                error_log("Database connection failed with config: " . $config['host'] . " - " . $conn->connect_error);
                continue; // Try next configuration
            }
            
            // Test the connection by pinging
            if ($conn->ping()) {
                return $conn;
            } else {
                error_log("Database ping failed with config: " . $config['host']);
                $conn->close();
                continue;
            }
        } catch (Exception $e) {
            error_log("Database connection exception with config: " . $config['host'] . " - " . $e->getMessage());
            if (isset($conn)) {
                $conn->close();
            }
            continue;
        }
    }
    
    // If all configurations fail, return null
    return null;
}

// Function to test database connection and provide detailed error information
function testDatabaseConnection() {
    global $configs;
    $results = [];
    
    foreach ($configs as $index => $config) {
        try {
            $conn = new mysqli($config['host'], $config['username'], $config['password']);
            
            if ($conn->connect_error) {
                $results[] = [
                    'config' => $config['host'],
                    'status' => 'Failed',
                    'error' => $conn->connect_error
                ];
                $conn->close();
                continue;
            }
            
            // Check if database exists
            $dbExists = $conn->select_db($config['database']);
            
            if ($dbExists) {
                $results[] = [
                    'config' => $config['host'],
                    'status' => 'Success',
                    'error' => null
                ];
            } else {
                $results[] = [
                    'config' => $config['host'],
                    'status' => 'Database Not Found',
                    'error' => $conn->error
                ];
            }
            
            $conn->close();
        } catch (Exception $e) {
            $results[] = [
                'config' => $config['host'],
                'status' => 'Exception',
                'error' => $e->getMessage()
            ];
        }
    }
    
    return $results;
}
?>