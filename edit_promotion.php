<?php
include("dbconn.php");
session_start();

if (!isset($_SESSION['id']) && !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

// Get the promotion ID from the URL
$promotion_id = $_GET['id'];

// Fetch promotion details from the database
$query = "SELECT * FROM promotions WHERE id = $promotion_id";
$result = mysqli_query($conn, $query);
$promotion = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $promotionName = $_POST['promotionName'];
    $promotionDetails = $_POST['promotionDetails'];
    $discount = $_POST['discount'];
    $price = $_POST['price'];
    
    // Handle file upload
    if ($_FILES['promotionImage']['name']) {
        $image = $_FILES['promotionImage']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['promotionImage']['tmp_name'], $target);
    } else {
        $image = $promotion['promotion_image']; // Use existing image if no new image is uploaded
    }

    // Update promotion in the database
    $update_query = "UPDATE promotions SET promotion_name='$promotionName', promotion_details='$promotionDetails', discount='$discount', price='$price', promotion_image='$image' WHERE id=$promotion_id";
    mysqli_query($conn, $update_query);

    header("Location: dashbord.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Promotion</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f7f6;
            color: #333;
            padding-top: 60px;
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .container:hover {
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }
        .form-group {
            margin-bottom: 24px;
        }
        label {
            font-weight: bold;
            color: #0056b3;
        }
        input[type="text"], input[type="number"], textarea {
            border: 1px solid #d1d5da;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus, input[type="number"]:focus, textarea:focus {
            border-color: #0056b3;
            outline: none;
        }
        input[type="file"] {
            border: none;
            background-color: #f4f7f6;
            padding: 6px 12px;
        }
        #promotionImagePreview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #0056b3;
            margin-top: 10px;
            transition: border-color 0.3s ease;
        }
        #promotionImagePreview:hover {
            border-color: #003d7a;
        }
        .btn-primary {
            background-color: #0056b3;
            border-color: #0056b3;
            color: #ffffff;
            width: 100%;
            padding: 14px;
            font-size: 18px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #003d7a;
            border-color: #003d7a;
        }
        .form-header {
            margin-bottom: 20px;
            text-align: center;
            color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="form-header">
        <h2>Edit Promotion</h2>
        <p class="lead">Update the promotion details below.</p>
    </div>
    <form method="POST" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?id=" . $promotion_id; ?>">
        <div class="form-group">
            <label for="promotionName">Promotion Name</label>
            <input type="text" class="form-control" id="promotionName" name="promotionName" value="<?php echo htmlspecialchars($promotion['promotion_name']); ?>" required>
        </div>
       
        <div class="form-group">
            <label for="promotionDetails">Details</label>
            <textarea class="form-control" id="promotionDetails" name="promotionDetails" rows="4" required><?php echo htmlspecialchars($promotion['promotion_details']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="discount">Discount (%)</label>
            <input type="number" class="form-control" id="discount" name="discount" value="<?php echo htmlspecialchars($promotion['discount']); ?>" required>
        </div>

        <div class="form-group">
            <label for="price">Price (LKR)</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">LKR</span>
                </div>
                <input type="number" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($promotion['price']); ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="promotionImage">Image</label>
            <input type="file" class="form-control-file" id="promotionImage" name="promotionImage" onchange="previewImage(event)">
            <img id="promotionImagePreview" src="uploads/<?php echo htmlspecialchars($promotion['promotion_image']); ?>" alt="Promotion Image">
        </div>
        
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('promotionImagePreview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</body>
</html>
