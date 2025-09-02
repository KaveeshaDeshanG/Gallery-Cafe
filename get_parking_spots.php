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

// Fetch parking spots
$sql = "SELECT spot_number, license_plate FROM parking_bookings";
$result = $conn->query($sql);

$spots = [];
$occupiedSpots = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $occupiedSpots[$row['spot_number']] = $row['license_plate'];
    }
}

// Initialize all 20 spots
for ($i = 1; $i <= 20; $i++) {
    $spots[] = [
        'id' => $i,
        'booked' => isset($occupiedSpots[$i]),
        'license' => $occupiedSpots[$i] ?? ''
    ];
}

// Return JSON response
echo json_encode($spots);

$conn->close();
?>
