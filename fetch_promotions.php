<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotions</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
.feature-item.d-flex.align-items-center.bg-light.mb-4 {
    background-color: black !important;
    color: white; /* Optional: change text color to white for better readability */
}
.product-item.bg-light.mb-4.p-3 {
    background-color: black !important;
    color: white; /* Optional: change text color to white for better readability */
}
.h6.text-decoration-none.text-truncate {
    color: white !important;
}


        
        .promotion-container {
    display: flex;
    align-items: center;
    overflow: hidden;
    padding: 20px;
    background-color: #212529;
}

.product-scroller {
    display: flex;
    overflow-x: auto;
    scroll-behavior: smooth;
    flex-grow: 1;
}

.product-item-container {
    flex: 0 0 auto;
    width: 300px;
}

.product-item {
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    background-color: #ffffff;
}

.product-img img.fixed-size {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.product-action {
    position: absolute;
    bottom: 10px;
    right: 10px;
}

.product-action .btn {
    background-color: rgba(0, 0, 0, 0.5);
    color: #fff;
    border: none;
}

.product-action .btn:hover {
    background-color: rgba(0, 0, 0, 0.8);
}

h5 {
    margin: 5px 0;
}

.text-danger {
    color: #dc3545;
}

.text-success {
    color: #28a745;
}

    </style>
</head>
<body>
    <!-- Include the PHP code for displaying promotions here -->
    <?php
// Include database connection
include_once 'dbconn.php';

// Fetch advertisement data from the database
$sql = "SELECT * FROM promotions";
$result = mysqli_query($conn, $sql);

// Check if there are any advertisements
if (mysqli_num_rows($result) > 0) {
    echo '<div class="promotion-container">';
    echo '<button id="scrollLeftButton" class="btn btn-primary mx-2">←</button>';
    echo '<div class="product-scroller d-flex" id="productScroller">';

    // Loop through advertisement data and display it
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="product-item-container mx-3">';
        echo '<div class="product-item bg-light mb-4 p-3">';
        echo '<div class="product-img position-relative overflow-hidden">';
        
        // Check if image data exists
        if ($row['promotion_image']) {
            $imagePath = 'uploads/' . htmlspecialchars($row['promotion_image']);
            echo '<img class="img-fluid fixed-size" src="' . $imagePath . '" alt="Image">';
        } else {
            echo '<p>No image available</p>';
        }

        echo '<div class="product-action">';
        echo '<a class="btn btn-outline-dark btn-square" href="detail.php?id=' . htmlspecialchars($row['id']) . '"><i class="fa fa-info-circle"></i></a>';
        echo '</div>';
        echo '</div>';
        echo '<div class="text-center py-4">';
        echo '<a class="h6 text-decoration-none text-truncate" >' . htmlspecialchars($row['promotion_name']) . '</a>';
        echo '<div class="mt-2">';
        echo '<h5 class="text-danger">Discount: ' . htmlspecialchars(number_format($row['discount'])) . '%</h5>';
        echo '<h5 class="text-success">LKR ' . htmlspecialchars(number_format($row['price'], 2)) . '</h5>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    echo '</div>';
    echo '<button id="scrollRightButton" class="btn btn-primary mx-2">→</button>';
    echo '</div>';
} else {
    echo '<p>No special promotions Today.</p>';
}

// Close the database connection
// mysqli_close($conn);
?>
 <script>
    document.getElementById('scrollLeftButton').addEventListener('click', function() {
    document.getElementById('productScroller').scrollBy({
        left: -300,
        behavior: 'smooth'
    });
});

document.getElementById('scrollRightButton').addEventListener('click', function() {
    document.getElementById('productScroller').scrollBy({
        left: 300,
        behavior: 'smooth'
    });
});
    </script>

    <script src="scripts.js"></script>
</body>
</html>
