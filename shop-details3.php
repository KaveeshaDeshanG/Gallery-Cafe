<?php
// Include database connection
include_once 'dbconn.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Get the product ID from the URL
    $productId = intval($_GET['id']);

    // Fetch the product data from the database
    $sql = "SELECT * FROM products WHERE id = $productId";
    $result = mysqli_query($conn, $sql);

    // Check if the product exists
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Display the product details
        echo '<div class="product-details">';
        echo '<h2>Product Name : &nbsp;</h2><h1>' . htmlspecialchars($row['productName']) . '</h1>';
        echo '<br>';
        echo '</div>';
        echo '<div class="product-info">';
        echo '<h2>Price: LKR ' . htmlspecialchars(number_format($row['price'], 2)) . '</h2>';
        echo '<br>';
        echo '<p><h2>Details :</h2>' . htmlspecialchars($row['details']) . '</p>';

        echo '<br>';
        echo '<a class="btn btn-primary px-3" href="login.php"><i class="fa fa-shopping-cart mr-1"></i> Need to Log</a>';

        // Add more product details here as needed
        echo '</div>';
        echo '</div>';
        
    } else {
        echo 'Product not found.';
    }
} else {
    echo 'No product ID provided.';
}

// Close the database connection
// mysqli_close($conn);
?>
