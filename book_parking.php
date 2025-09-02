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

$license = $_POST['license'];
$spot_number = (int)$_POST['spot'];
$reservation_date = $_POST['date']; // Get the reservation date from the form

// Check if the spot is already booked for the selected date
$sql = "SELECT * FROM parking_bookings WHERE spot_number = ? AND reservation_date = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $spot_number, $reservation_date);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Spot $spot_number is already booked on $reservation_date."]);
} else {
    // Insert booking record with the reservation date
    $sql = "INSERT INTO parking_bookings (license_plate, spot_number, reservation_date) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $license, $spot_number, $reservation_date);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Spot $spot_number has been booked for $reservation_date for vehicle with license plate $license."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error booking the spot: " . $stmt->error]);
    }
}

$stmt->close();
$conn->close();
?>
