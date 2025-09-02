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
        
        
        if ($row['promotion_image']) {
            $imagePath = 'uploads/' . htmlspecialchars($row['promotion_image']);
            echo '<img class="img-fluid w-100" src="' . $imagePath . '" alt="Image"';
        } else {
            echo '<p>No image available</p>';
        }
        
    } else {
        echo 'Product not found.';
    }
} else {
    echo 'No product ID provided.';
}

// Close the database connection
// mysqli_close($conn);
?>
