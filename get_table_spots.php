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

// Fetch table bookings
$sql = "SELECT table_number, customer_name FROM table_bookings";
$result = $conn->query($sql);

$tables = [];
$occupiedTables = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $occupiedTables[$row['table_number']] = $row['customer_name'];
    }
}

// Initialize all 20 tables
for ($i = 1; $i <= 20; $i++) {
    $tables[] = [
        'id' => $i,
        'booked' => isset($occupiedTables[$i]),
        'name' => $occupiedTables[$i] ?? ''
    ];
}

// Return JSON response
echo json_encode($tables);

$conn->close();
?>
