<?php
session_start();

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode([
        'success' => false, 
        'message' => 'Please log in to add items to your wishlist.',
        'title' => 'Authentication Required',
        'type' => 'warning'
    ]);
    exit();
}

// Include database configuration
require_once 'config/db.php';

// Get database connection
$con = getDBConnection();

// Check if we have a valid database connection
if ($con === null) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database connection failed. Please try again later.',
        'title' => 'Connection Error',
        'type' => 'error'
    ]);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid request method. Please use the wishlist button to add items.',
        'title' => 'Request Error',
        'type' => 'error'
    ]);
    $con->close();
    exit();
}

// Get POST data
$birdId = isset($_POST['bird_id']) ? (int)$_POST['bird_id'] : 0;
$birdName = isset($_POST['bird_name']) ? trim($_POST['bird_name']) : '';
$birdImage = isset($_POST['bird_image']) ? trim($_POST['bird_image']) : '';
$birdPrice = isset($_POST['bird_price']) ? trim($_POST['bird_price']) : '';

// Validate data
if (empty($birdId) || empty($birdName) || empty($birdImage) || empty($birdPrice)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Missing required data. Please try again.',
        'title' => 'Validation Error',
        'type' => 'error'
    ]);
    $con->close();
    exit();
}

// Sanitize inputs
$birdName = htmlspecialchars($birdName, ENT_QUOTES, 'UTF-8');
$birdImage = htmlspecialchars($birdImage, ENT_QUOTES, 'UTF-8');
$birdPrice = htmlspecialchars($birdPrice, ENT_QUOTES, 'UTF-8');

// Check if item is already in wishlist
$stmt = $con->prepare("SELECT id FROM wishlist WHERE user_id = ? AND bird_id = ?");
$stmt->bind_param("ii", $_SESSION['user_id'], $birdId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        'success' => false, 
        'message' => '"' . $birdName . '" is already in your wishlist.',
        'title' => 'Already Added',
        'type' => 'info'
    ]);
    $stmt->close();
    $con->close();
    exit();
}

$stmt->close();

// Add item to wishlist
$stmt = $con->prepare("INSERT INTO wishlist (user_id, bird_id, bird_name, bird_image, bird_price) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iisss", $_SESSION['user_id'], $birdId, $birdName, $birdImage, $birdPrice);

if ($stmt->execute()) {
    // Get the total count of items in wishlist for the user
    $countStmt = $con->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
    $countStmt->bind_param("i", $_SESSION['user_id']);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $countRow = $countResult->fetch_assoc();
    $wishlistCount = $countRow['count'];
    $countStmt->close();
    
    echo json_encode([
        'success' => true, 
        'message' => '"' . $birdName . '" has been added to your wishlist!',
        'title' => 'Added Successfully',
        'type' => 'success',
        'wishlistCount' => $wishlistCount
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Error adding "' . $birdName . '" to wishlist. Please try again.',
        'title' => 'Add Failed',
        'type' => 'error'
    ]);
}

$stmt->close();
$con->close();
?>