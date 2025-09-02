<?php
session_start();
include_once 'dbconn.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in
if (!isset($_SESSION['uname'])) {
    echo json_encode(['error' => 'Not logged in']);
    header("location:login.php");
    exit();
}

// Get the username from the session
$uname = $_SESSION['uname'];

// Prepare the statement to get cart details
$query = "SELECT id, productName, price, quantity FROM cart WHERE username = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo json_encode(['error' => 'Database prepare error']);
    exit();
}

$stmt->bind_param('s', $uname);
if (!$stmt->execute()) {
    echo json_encode(['error' => 'Database execute error']);
    exit();
}

$result = $stmt->get_result();
$cartItems = $result->fetch_all(MYSQLI_ASSOC);

// Return JSON response
echo json_encode($cartItems);

// Close the statement and connection
$stmt->close();
$conn->close();
?>
