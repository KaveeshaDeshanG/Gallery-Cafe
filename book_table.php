<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gallerycafe";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$tableNumber = $_POST['table'];
$reservationDate = $_POST['date']; // Get the reservation date

// Check if the table is already booked on the given date
$sql = "SELECT * FROM table_bookings WHERE table_number = ? AND reservation_date = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $tableNumber, $reservationDate);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $response = ['message' => 'This table is already booked for the selected date. Please choose another table or date.'];
} else {
    // Book the table
    $sql = "INSERT INTO table_bookings (table_number, customer_name, reservation_date) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $tableNumber, $name, $reservationDate);
    
    if ($stmt->execute()) {
        $response = ['message' => 'Table booked successfully!'];
    } else {
        $response = ['message' => 'Error booking table. Please try again.'];
    }
}

echo json_encode($response);

$stmt->close();
$conn->close();
?>
