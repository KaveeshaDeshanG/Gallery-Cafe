<?php
include("dbconn.php");
session_start();

if (!isset($_SESSION['id']) && !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Get the product ID from the URL
$product_id = intval($_GET['id']); // Use intval to ensure it's an integer

// Fetch product details from the database
$query = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productName = $_POST['productName'];
    $details = $_POST['details'];
    $price = $_POST['price'];
    $category = $_POST['category']; // Get category from form
    
    // Handle file upload
    if ($_FILES['image']['name']) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $product['image']; // Use existing image if no new image is uploaded
    }

    // Update product in the database with category
    $update_query = "UPDATE products SET productName='$productName', details='$details', price='$price', category='$category', image='$image' WHERE id=$product_id";
    if (mysqli_query($conn, $update_query)) {
        header("Location: dashbord.php"); // Redirect to dashboard after update
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Dog</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            color: #495057;
            padding-top: 50px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #007bff;
        }
        input[type="text"], input[type="number"], textarea {
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
        }
        input[type="file"] {
            border: none;
            background-color: #f8f9fa;
        }
        #dogImage {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #007bff;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            color: #ffffff;
            width: 100%;
            padding: 12px;
            font-size: 16px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">Edit Product</h2>
    <form method="POST" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?id=" . $product_id; ?>">
        <div class="form-group">
            <label for="productName">Product Name</label>
            <input type="text" class="form-control" id="productName" name="productName" value="<?php echo htmlspecialchars($product['productName']); ?>">
        </div>
       
        <div class="form-group">
            <label for="details">Details</label>
            <textarea class="form-control" id="details" name="details"><?php echo htmlspecialchars($product['details']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Price (LKR)</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">LKR</span>
                </div>
                <input type="number" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="category">Category</label>
            <select class="form-control" id="category" name="category">
                <option value="">Select Category</option>
                <option value="sri_lankan" <?php echo ($product['category'] == 'sri_lankan') ? 'selected' : ''; ?>>Sri Lankan</option>
                <option value="chinese" <?php echo ($product['category'] == 'chinese') ? 'selected' : ''; ?>>Chinese</option>
                <option value="italian" <?php echo ($product['category'] == 'italian') ? 'selected' : ''; ?>>Italian</option>
                <option value="other" <?php echo ($product['category'] == 'other') ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" class="form-control-file" id="image" name="image" onchange="previewImage(event)">
            <img id="dogImage" src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image" style="max-width: 200px; margin-top: 10px;">
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('dogImage');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</body>
</html>