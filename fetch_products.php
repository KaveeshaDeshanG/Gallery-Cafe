<?php
// Include database connection
include_once 'dbconn.php';

// Fetch advertisement data from the database
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

// Check if there are any advertisements
if (mysqli_num_rows($result) > 0) {
    echo '<div class="col-12 d-flex align-items-center">';
    echo '<button id="scrollLeftButton" class="btn btn-primary mx-2">←</button>';
    echo '<div class="product-scroller d-flex" id="productScroller">';

    // Loop through advertisement data and display it
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="product-item-container mx-3">'; // Add margin here for spacing
        echo '<div class="product-item bg-light mb-4 p-3">'; // Add padding for more space
        echo '<div class="product-img position-relative overflow-hidden">';

        // Check if image data exists
        if ($row['image']) {
            // Assuming images are stored in the 'uploads' directory
            $imagePath = 'uploads/' . htmlspecialchars($row['image']);
            
            // Debugging output
            if (file_exists($imagePath)) {
                echo '<img class="img-fluid fixed-size" src="' . $imagePath . '" alt="Image">';
            } else {
                echo '<p>Image file not found: ' . $imagePath . '</p>';
            }
        } else {
            // If no image data is found
            echo '<p>No image available</p>';
        }

        echo '<div class="product-action">';
        // Add your product action buttons here
        
        echo '<a class="btn btn-outline-dark btn-square" href="detail2.php?id=' . htmlspecialchars($row['id']) . '"><i class="fa fa-info-circle"></i></a>';

        echo '</div>'; // Close product-action div
        echo '</div>'; // Close product-img div
        echo '<div class="text-center py-4">';
        // Display other advertisement details here
        echo '<a class="h6 text-decoration-none text-truncate" >' . htmlspecialchars($row['productName']) . '</a>';
        echo '<br>';
        echo '<div class="d-flex align-items-center justify-content-center mt-2">';
        echo '<h5>LKR ' . htmlspecialchars(number_format($row['price'], 2)) . '</h5>'; // Display price in LKR
        echo '</div>';
        // Add your star rating and other details here
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    echo '</div>'; // Close product-scroller div
    echo '<button id="scrollRightButton" class="btn btn-primary mx-2">→</button>';
    echo '</div>'; // Close col-12 div
} else {
    echo 'No advertisements found.';
}

// Close the database connection
// mysqli_close($conn);
?>