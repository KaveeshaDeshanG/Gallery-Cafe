<?php
// Include database connection
include_once 'dbconn.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Get the product ID from the URL
    $productId = intval($_GET['id']);

    // Fetch the product data from the database
    $sql = "SELECT * FROM promotions WHERE id = $productId";
    $result = mysqli_query($conn, $sql);

    // Check if the product exists
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Display the product details
        echo '<div class="product-details">';
        echo '<h2>Product Name : &nbsp;</h2><h1>' . htmlspecialchars($row['promotion_name']) . '</h1>';
        echo '<br>';
        echo '</div>';
        echo '<div class="product-info">';
        echo '<h2>Discount :  &nbsp;</h2><h5>' . htmlspecialchars(number_format($row['discount'])) . '%</h5>';
        echo '<br>';
        echo '<h2>Price : &nbsp;</h2><h1>LKR ' . htmlspecialchars(number_format($row['price'], 2)) . '</h1>';
        echo '<br>';
        echo '<p><h2>Details :</h2>' . htmlspecialchars($row['promotion_details']) . '</p>';

        echo '<br>';
        echo '<a class="btn btn-primary px-3" href="Promotion_payment.php?id=' . htmlspecialchars($row['id']) . '"><i class="fa fa-shopping-cart mr-1"></i> Buy</a>';

        echo '&nbsp;&nbsp;';
        
        // Add to Cart button
        echo '<form action="cart.php" method="post" style="display: inline;">';
        echo '<input type="hidden" name="product_id" value="' . htmlspecialchars($row['id']) . '">';
        
        echo '</form>';

        // Add more product details here as needed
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
