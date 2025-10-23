<?php
session_start();

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

// Include database configuration
require_once 'config/db.php';

// Get database connection
$con = getDBConnection();

// Check if we have a valid database connection
if ($con === null) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Get wishlist count for the user
$stmt = $con->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

echo json_encode(['success' => true, 'count' => $row['count']]);

$stmt->close();
$con->close();
?>