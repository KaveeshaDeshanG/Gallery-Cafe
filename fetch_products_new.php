<?php
// Include database connection
include_once 'dbconn.php';

// Initialize variables
$adsPerPage = 9; // Number of ads to display per page
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

// Build the SQL query based on search query and category
$sql = "SELECT * FROM products";
$countSql = "SELECT COUNT(*) FROM products"; // For counting total records

$conditions = [];

if (!empty($search)) {
    $conditions[] = "productName LIKE '%$search%'";
}

if (!empty($category)) {
    $conditions[] = "category = '$category'";
}

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
    $countSql .= " WHERE " . implode(" AND ", $conditions);
}

// Execute count query to get total number of records
$resultCount = mysqli_query($conn, $countSql);
$totalAds = mysqli_fetch_array($resultCount)[0];
$totalPages = ceil($totalAds / $adsPerPage);

// Determine the current page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// Calculate the offset for the SQL query
$offset = ($page - 1) * $adsPerPage;

// Add LIMIT and OFFSET to the SQL query
$sql .= " LIMIT $adsPerPage OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Advertisements</title>

    <style>
        .text-decoration-none.text-truncate {
    color: #fff; /* White text color */
}
.d-flex.align-items-center.justify-content-center.mt-2 {
    color: #fff; /* White text color for flex container */
}

.d-flex.align-items-center.justify-content-center.mt-2 h1,
.d-flex.align-items-center.justify-content-center.mt-2 h2,
.d-flex.align-items-center.justify-content-center.mt-2 h3,
.d-flex.align-items-center.justify-content-center.mt-2 h4,
.d-flex.align-items-center.justify-content-center.mt-2 h5,
.d-flex.align-items-center.justify-content-center.mt-2 h6,
.h1,
.h2,
.h3,
.h4,
.h5,
.h6 {
    color: #fff; /* White text color for all headings */
}
.breadcrumb {
    background-color: black !important; /* Set the background color to black */
    color: white; /* Optional: Change text color to white for better readability */
    padding: 10px; /* Adjust padding if needed */
}
.breadcrumb-item {
    color: white !important; /* Set text color to white */
}

.breadcrumb-item a {
    color: white !important; /* Set link text color to white */
}

.breadcrumb-item.active {
    color: white !important; /* Ensure the active breadcrumb item is also white */
}
.page-item.disabled .page-link {
    background-color: black; /* Set background color to black */
    color: white; /* Set text color to white for better contrast */
    border: none; /* Optional: remove border for a cleaner look */
    cursor: not-allowed; /* Indicate that the item is not clickable */
}


        body {
            background-color: #212529;
        }
        .product-item {
            background: #000;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .product-img img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .product-action {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .text-center a {
            color: #333;
        }
    </style>
</head>
<body>
<div class="container-fluid mt-5">
    <form class="form-inline mb-4" method="GET" action="">
        <div class="form-group mx-sm-3 mb-2">
            <label for="search" class="sr-only">Search</label>
            <input type="text" class="form-control" id="search" name="search" placeholder="Search products" value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="form-group mx-sm-3 mb-2">
            <label for="category" class="sr-only">Category</label>
            <select class="form-control" id="category" name="category">
                <option value="">Select Category</option>
                <option value="Sri_Lankan" <?php echo ($category == 'Sri_Lankan') ? 'selected' : ''; ?>>Sri Lankan</option>
                <option value="Chinese" <?php echo ($category == 'Chinese') ? 'selected' : ''; ?>>Chinese</option>
                <option value="Italian" <?php echo ($category == 'Italian') ? 'selected' : ''; ?>>Italian</option>
                <option value="Other" <?php echo ($category == 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary mb-2">Search</button>
    </form>
    
    
    
    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <?php
                // Check if there are any advertisements
                if (mysqli_num_rows($result) > 0) {
                    // Loop through advertisement data and display it
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="col-lg-4 col-md-6 col-sm-6 pb-1">';
                        echo '<div class="product-item mb-4">';
                        echo '<div class="product-img position-relative">';

                        // Check if image data exists
                        if ($row['image']) {
                            // Assuming images are stored in the 'uploads' directory
                            $imagePath = 'uploads/' . htmlspecialchars($row['image']);

                            // Debugging output
                            if (file_exists($imagePath)) {
                                // Display image with fixed size using CSS
                                echo '<img class="img-fluid" src="' . $imagePath . '" alt="Image">';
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
                } else {
                    echo '<p>No advertisements found.</p>';
                }

                // Close the database connection
                mysqli_close($conn);
                ?>
            </div>

            <!-- Pagination Start -->
            <div class="col-12">
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php
                        // Previous page link
                        if ($page > 1) {
                            echo '<li class="page-item"><a class="page-link" href="?page=' . ($page - 1) . '&search=' . urlencode($search) . '&category=' . urlencode($category) . '">Previous</a></li>';
                        } else {
                            echo '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
                        }

                        // Page links
                        for ($i = 1; $i <= $totalPages; $i++) {
                            if ($i == $page) {
                                echo '<li class="page-item active"><a class="page-link" href="#">' . $i . '</a></li>';
                            } else {
                                echo '<li class="page-item"><a class="page-link" href="?page=' . $i . '&search=' . urlencode($search) . '&category=' . urlencode($category) . '">' . $i . '</a></li>';
                            }
                        }

                        // Next page link
                        if ($page < $totalPages) {
                            echo '<li class="page-item"><a class="page-link" href="?page=' . ($page + 1) . '&search=' . urlencode($search) . '&category=' . urlencode($category) . '">Next</a></li>';
                        } else {
                            echo '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                        }
                        ?>
                    </ul>
                </nav>
            </div>
            <!-- Pagination End -->
        </div>
    </div>
</div>

<!-- Include your JavaScript and Bootstrap scripts as before -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
