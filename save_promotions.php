<?php
echo "sadasdasdas";
// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include database connection
    include_once 'dbconn.php';

    // Get form data
    $promotionName = $_POST['promotionName'];
    $promotionDetails = $_POST['promotionDetails'];
    $discount = $_POST['discount'];
    $price = $_POST['price']; 

    // Initialize $imagePath
    $imagePath = null;

    // Check if an image file was uploaded
    if (isset($_FILES['promotionImage']) && $_FILES['promotionImage']['error'] === UPLOAD_ERR_OK) {
        // Define upload directory
        $uploadDir = 'uploads/';

        // Ensure the directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate a unique file name for the uploaded image
        $fileExtension = pathinfo($_FILES['promotionImage']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExtension;
        $uploadFilePath = $uploadDir . $fileName;

        // Move the uploaded file to the specified directory
        if (move_uploaded_file($_FILES['promotionImage']['tmp_name'], $uploadFilePath)) {
            $imagePath = $fileName; // Save only the file name in the database
        } else {
            echo "Error uploading the image.";
            exit;
        }
    }

    
    $stmt = $conn->prepare("INSERT INTO promotions (promotion_name, promotion_details, discount, price, promotion_image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $promotionName, $promotionDetails, $discount, $price, $imagePath);

    
    if ($stmt->execute()) {
        echo "New promotion added successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    
    $stmt->close();
    $conn->close();

} else {
    // If the request method is not POST, handle the invalid request
    echo "Invalid request.";
}
?>
