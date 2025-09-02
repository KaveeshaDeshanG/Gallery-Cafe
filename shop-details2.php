<?php
// Start the session at the very beginning
// session_start();

// Include database connection
include_once 'dbconn.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Get the product ID from the URL and sanitize it
    $productId = intval($_GET['id']);

    // Use prepared statements for security
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the product exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Display the product details
        echo '<div class="product-details">';
        echo '<h2>Product Name : &nbsp;</h2><h1>' . htmlspecialchars($row['productName']) . '</h1>';
        echo '<br>';
        echo '<h2>Category : &nbsp;</h2><h1>' . htmlspecialchars($row['category']) . '</h1>';
        echo '<br>';
        echo '</div>';
        echo '<div class="product-info">';
        echo '<h2>Price: LKR ' . htmlspecialchars(number_format($row['price'], 2)) . '</h2>';
        echo '<br>';
        echo '<p><h2>Details :</h2>' . htmlspecialchars($row['details']) . '</p>';
        echo '<br>';
        echo '<a class="btn btn-primary px-3" href="product_payment.php?id=' . htmlspecialchars($row['id']) . '"><i class="fa fa-shopping-cart mr-1"></i> Buy</a>';
        echo '&nbsp;&nbsp;';
        
        // Add to Cart button
        echo '<form action="save_cart.php" method="post" style="display: inline;">';
        echo '<input type="hidden" name="id" value="' . htmlspecialchars($row['id']) . '">';
        echo '<button type="submit" class="btn btn-secondary px-3"><i class="fa fa-cart-plus mr-1"></i> Add to Cart</button>';
        echo '</form>';

        // Add more product details here as needed
        echo '</div>';
    } else {
        echo 'Product not found.';
    }

    $stmt->close();
} else {
    echo 'No product ID provided.';
}

// Display the notification if the session variable is set
if (isset($_SESSION['cart_notification'])) {
    echo '<div id="cart-notification">' . htmlspecialchars($_SESSION['cart_notification']) . '</div>';
    // Unset the session variable to prevent the notification from showing again
    unset($_SESSION['cart_notification']);
}

// Close the database connection
$conn->close();
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var notification = document.getElementById('cart-notification');
    if (notification) {
        alert(notification.innerText);
    }
});
</script>
