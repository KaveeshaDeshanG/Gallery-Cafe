<?php
session_start();
include_once 'dbconn.php';

// Check if the user is logged in
if (!isset($_SESSION['uname'])) {
    echo 'Not logged in';
    exit();
}

$uname = $_SESSION['uname'];
$email = $_POST['email'];
$address = $_POST['address'];
$totalAmount = $_POST['totalAmount'];
$paymentMethod = $_POST['payment'];
$cardNumber = $_POST['cardNumber'];
$expirationMonth = $_POST['expirationMonth'];
$expirationYear = $_POST['expirationYear'];
$cvv = $_POST['cvv'];

// Debugging
error_log("Total Amount Received: " . $totalAmount);

// Prepare the statement to insert the order into the database
$query = "INSERT INTO cart_orders (username, email, address, total_amount, payment_method, card_number, expiration_month, expiration_year, cvv)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo 'Database prepare error';
    exit();
}

$stmt->bind_param('sssssssss', $uname, $email, $address, $totalAmount, $paymentMethod, $cardNumber, $expirationMonth, $expirationYear, $cvv);
if (!$stmt->execute()) {
    echo 'Database execute error';
    exit();
}

// Clear the cart after order is placed
$deleteQuery = "DELETE FROM cart WHERE username = ?";
$deleteStmt = $conn->prepare($deleteQuery);
if ($deleteStmt) {
    $deleteStmt->bind_param('s', $uname);
    $deleteStmt->execute();
}

// Close the statement and connection
$stmt->close();
$deleteStmt->close();
$conn->close();

echo 'Payment successful!';
header("Location: index.php");
