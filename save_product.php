<?php
// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include database connection
    include_once 'dbconn.php';

    // Get form data
    $productName = $_POST['productName'];
    $details = $_POST['details'];
    $price = $_POST['price'];
    $category = $_POST['category']; // Add this line

    // Check if an image file was uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Define upload directory
        $uploadDir = 'uploads/';

        // Ensure the directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate a unique file name for the uploaded image
        $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExtension;
        $uploadFilePath = $uploadDir . $fileName;

        // Move the uploaded file to the specified directory
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFilePath)) {
            $imagePath = $fileName; // Save only the file name in the database
        } else {
            echo "Error uploading the image.";
            exit;
        }
    } else {
        echo "No image uploaded or upload error.";
        exit;
    }

    // Prepare SQL statement for inserting data into the database
    $stmt = $conn->prepare("INSERT INTO products (productName, details, price, category, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $productName, $details, $price, $category, $imagePath); // Update the bind_param

    // Execute the prepared statement
    if ($stmt->execute()) {
        echo "New product added successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the prepared statement and database connection
    $stmt->close();
   

} else {
    // If the request method is not POST, handle the invalid request
    echo "Invalid request.";
}
?>
