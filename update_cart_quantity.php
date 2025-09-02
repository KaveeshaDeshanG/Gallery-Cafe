<?php
include("dbconn.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ensure POST data is available
    if (isset($_POST['id']) && isset($_POST['quantity'])) {
        $ids = $_POST['id'];
        $quantities = $_POST['quantity'];

        if (is_array($ids) && is_array($quantities) && count($ids) === count($quantities)) {
            // Loop through each item and update its quantity
            foreach ($ids as $index => $id) {
                $id = intval($id); // Ensure ID is an integer
                $quantity = intval($quantities[$index]); // Ensure quantity is an integer

                // Get the price for the current item
                $sql = "SELECT price FROM cart WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $stmt->bind_result($price);
                $stmt->fetch();
                $stmt->close();

                if ($price !== null) {
                    $totalPrice = $price * $quantity; // Calculate the total price

                    // Prepare and execute the update query
                    $sql = "UPDATE cart SET quantity = ?, total_price = ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("idi", $quantity, $totalPrice, $id);

                    if (!$stmt->execute()) {
                        echo "Error updating item with ID $id: " . $stmt->error;
                        exit;
                    }
                } else {
                    echo "Item with ID $id not found.";
                    exit;
                }
            }
            echo "Cart updated successfully.";
        } else {
            echo "Invalid data.";
        }
    } else {
        echo "Required data not provided.";
    }
} else {
    echo "Invalid request method.";
}
?>
