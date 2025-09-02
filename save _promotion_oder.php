<?php
include_once 'dbconn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = mysqli_real_escape_string($conn, $_POST['UserName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $paymentMethod = mysqli_real_escape_string($conn, $_POST['payment']);
    $cardNumber = mysqli_real_escape_string($conn, $_POST['cardNumber']);
    $expirationMonth = mysqli_real_escape_string($conn, $_POST['expirationMonth']);
    $expirationYear = mysqli_real_escape_string($conn, $_POST['expirationYear']);
    $cvv = mysqli_real_escape_string($conn, $_POST['cvv']);
    
    $productName = mysqli_real_escape_string($conn, $_POST['product_name']);
    $productPrice = floatval($_POST['product_price']);
    $productImage = mysqli_real_escape_string($conn, $_POST['product_image']);

    $sqlOrder = "INSERT INTO orders (
                    userName, email, address, paymentMethod, cardNumber, expirationMonth, expirationYear, cvv, 
                    productName, productPrice, productImage
                 ) VALUES (
                    '$userName', '$email', '$address', '$paymentMethod', '$cardNumber', '$expirationMonth', 
                    '$expirationYear', '$cvv', '$productName', '$productPrice', '$productImage'
                 )";

    if (mysqli_query($conn, $sqlOrder)) {
        echo "Order placed successfully.";
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sqlOrder . "<br>" . mysqli_error($conn);
    }
}

// mysqli_close($conn);
?>
