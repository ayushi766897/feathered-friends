<?php
// Database setup script with improved error handling
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP/WAMP password is empty

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Setup</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body>
    <div class='container mt-5'>
        <div class='row justify-content-center'>
            <div class='col-md-8'>
                <div class='card'>
                    <div class='card-header'>
                        <h3>Database Setup</h3>
                    </div>
                    <div class='card-body'>";

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "<div class='alert alert-success'>Connected successfully to MySQL server</div>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS ayushiuserdata";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Database 'ayushiuserdata' created successfully or already exists</div>";
    } else {
        throw new Exception("Error creating database: " . $conn->error);
    }
    
    // Select database
    if (!$conn->select_db("ayushiuserdata")) {
        throw new Exception("Error selecting database: " . $conn->error);
    }
    
    echo "<div class='alert alert-info'>Selected database 'ayushiuserdata'</div>";
    
    // Create user info table
    $sql = "CREATE TABLE IF NOT EXISTS userinfodata (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user VARCHAR(50) NOT NULL,
        Email VARCHAR(50) NOT NULL,
        Mobile VARCHAR(15),
        message TEXT,
        reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Table 'userinfodata' created successfully or already exists</div>";
    } else {
        throw new Exception("Error creating table: " . $conn->error);
    }
    
    // Create users table for login system
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(30) NOT NULL,
        email VARCHAR(50) NOT NULL,
        password VARCHAR(255) NOT NULL,
        reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_email (email)
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Table 'users' created successfully or already exists</div>";
    } else {
        throw new Exception("Error creating table: " . $conn->error);
    }
    
    // Create wishlist table
    $sql = "CREATE TABLE IF NOT EXISTS wishlist (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(6) UNSIGNED NOT NULL,
        bird_id INT(6) NOT NULL,
        bird_name VARCHAR(100) NOT NULL,
        bird_image VARCHAR(255),
        bird_price VARCHAR(20),
        added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Table 'wishlist' created successfully or already exists</div>";
    } else {
        throw new Exception("Error creating table: " . $conn->error);
    }

    // Create bird_health_tracker table
    $sql = "CREATE TABLE IF NOT EXISTS bird_health_tracker (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(6) UNSIGNED NOT NULL,
        bird_name VARCHAR(100) NOT NULL,
        bird_species VARCHAR(100),
        last_checkup DATE,
        next_checkup DATE,
        weight DECIMAL(5,2),
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Table 'bird_health_tracker' created successfully or already exists</div>";
    } else {
        throw new Exception("Error creating table: " . $conn->error);
    }

    echo "<div class='alert alert-success'><strong>Database setup completed successfully!</strong></div>";
    echo "<a href='index.php' class='btn btn-primary'>Go to Homepage</a>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    echo "<a href='setup_database.php' class='btn btn-warning'>Try Again</a>";
}

// Close connection
if (isset($conn)) {
    $conn->close();
}

echo "                </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>";
?>