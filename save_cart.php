<?php
session_start();

include_once 'dbconn.php';

// Check if the user is logged in
if (!isset($_SESSION['uname'])) {
    echo 'Not logged in';
    header("location:login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Log POST data for debugging
    error_log(print_r($_POST, true)); // Log POST data to PHP error log

    // Check if id is set and not empty
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo 'Product ID is missing';
        exit();
    }

    $id = intval($_POST['id']); // Ensure ID is an integer
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1; // Default quantity to 1 if not provided

    // Get the username from the session
    $uname = $_SESSION['uname'];

    // Prepare the statement to get product details
    $query = "SELECT productName, price FROM products WHERE id = ?";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        echo 'Database prepare error';
        exit();
    }

    $stmt->bind_param('i', $id);
    if (!$stmt->execute()) {
        echo 'Database execute error';
        exit();
    }

    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        echo 'Product not found';
        exit();
    }

    // Prepare the statement to check if the product is already in the cart
    $query = "SELECT id FROM cart WHERE username = ? AND productName = ?";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        echo 'Database prepare error';
        exit();
    }

    $stmt->bind_param('ss', $uname, $product['productName']);
    if (!$stmt->execute()) {
        echo 'Database execute error';
        exit();
    }

    $result = $stmt->get_result();
    $existingItem = $result->fetch_assoc();

    if ($existingItem) {
        // Product already in the cart, update quantity
        $query = "UPDATE cart SET quantity = quantity + ?, total_price = price * (quantity + ?) WHERE id = ?";
        $stmt = $conn->prepare($query);

        if (!$stmt) {
            echo 'Database prepare error';
            exit();
        }

        $stmt->bind_param('iii', $quantity, $quantity, $existingItem['id']);
        if ($stmt->execute()) {
            // Redirect to the cart page
            header('Location: cart.php');
            exit();
        } else {
            echo 'Error updating cart: ' . $stmt->error;
        }
    } else {
        // Product not in the cart, insert a new record
        $query = "INSERT INTO cart (username, productName, price, quantity, total_price) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);

        if (!$stmt) {
            echo 'Database prepare error';
            exit();
        }

        $totalPrice = $product['price'] * $quantity;
        $stmt->bind_param('ssdid', $uname, $product['productName'], $product['price'], $quantity, $totalPrice);
        if ($stmt->execute()) {
            // Redirect to the cart page
            header('Location: cart.php');
            exit();
        } else {
            echo 'Error adding to cart: ' . $stmt->error;
        }
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    echo 'Invalid request method';
}
?>
