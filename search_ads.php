<?php
$servername = "localhost";
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "gallerycafe"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$searchTerm = $_GET['searchTerm'];
$sql = "SELECT * FROM advertisements WHERE category LIKE '%$searchTerm%'";
$result = $conn->query($sql);

$ads = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $ads[] = $row;
    }
}

echo json_encode($ads);

// $conn->close();
?>
