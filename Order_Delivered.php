<?php
// Order_Delivered.php

// Include database connection
include('dbconn.php');

if (isset($_GET['id'])) {
    $orderId = intval($_GET['id']);

    // SQL query to delete the order
    $sql = "DELETE FROM cart_orders WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $orderId);

    if ($stmt->execute()) {
        // Redirect to a page with a success message or show an alert
        echo '<script>alert("Order delivered successfully."); window.location.href = "staf.php";</script>';
    } else {
        // Handle errors
        echo '<script>alert("Error delivered the order."); window.location.href = "staf.php";</script>';
    }

    $stmt->close();
}

$conn->close();
?>
