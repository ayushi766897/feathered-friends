<?php
// Include database configuration
require_once 'config/db.php';

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session for flash messages
session_start();

// Log form submission
error_log("Form submission received at " . date('Y-m-d H:i:s'));

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get database connection with fallback options
    $con = getDBConnection();
    
    if ($con === null) {
        $error = "Database connection failed. Please check that MySQL is running and the database is set up correctly.";
        error_log("Database connection failed in userinfo.php");
        $_SESSION['error'] = $error;
        header('Location: index.php');
        exit();
    }
    
    // Get form data and sanitize
    $user = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $mobile = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Log received data
    error_log("Received data - Name: $user, Email: $email, Mobile: $mobile");
    
    // Validate required fields
    if (empty($user) || empty($email)) {
        $error = "Please fill in all required fields (Name and Email).";
        $_SESSION['error'] = $error;
        header('Location: index.php');
        exit();
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
        $_SESSION['error'] = $error;
        header('Location: index.php');
        exit();
    }
    
    // Use prepared statements to prevent SQL injection
    $query = "INSERT INTO userinfodata (user, Email, Mobile, message) VALUES (?, ?, ?, ?)";
    
    if ($stmt = mysqli_prepare($con, $query)) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "ssss", $user, $email, $mobile, $message);
        
        // Execute statement
        if (mysqli_stmt_execute($stmt)) {
            $success = "Thank you! Your information has been submitted successfully.";
            $_SESSION['success'] = $success;
            error_log("Data inserted successfully for user: $user");
        } else {
            $error = "Error submitting your information: " . mysqli_stmt_error($stmt);
            $_SESSION['error'] = $error;
            error_log("Error executing statement: " . mysqli_stmt_error($stmt));
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    } else {
        $error = "Error preparing statement: " . mysqli_error($con);
        $_SESSION['error'] = $error;
        error_log("Error preparing statement: " . mysqli_error($con));
    }
    
    // Close connection
    mysqli_close($con);
} else {
    // If accessed directly, set error and redirect
    $_SESSION['error'] = "Invalid request method.";
}

// Redirect to index page
header('Location: index.php');
exit();
?>