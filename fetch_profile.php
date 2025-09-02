<?php
session_start();
header('Content-Type: application/json');

include_once 'dbconn.php';

if (!isset($_SESSION['uname'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$uname = $_SESSION['uname'];

$query = "SELECT username, email, phone FROM register WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $uname);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo json_encode(['success' => true, 'user' => $user]);
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}

$stmt->close();
$conn->close();
?>
