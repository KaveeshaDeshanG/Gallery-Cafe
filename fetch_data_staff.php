<?php
include("dbconn.php");

if (isset($_POST['type'])) {
    $type = $_POST['type'];

    if ($type == 'tables') {
        $query = "SELECT * FROM table_bookings";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
   
    }elseif ($type == 'parkings') {
        $query = "SELECT * FROM parking_bookings"; // Assuming 'cats' is the table name for cats
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    
    }elseif ($type == 'oders') {
        $query = "SELECT * FROM cart_orders"; // Assuming 'cats' is the table name for cats
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    
    }
    elseif ($type == 'oderss') {
        $query = "SELECT * FROM orders"; // Assuming 'cats' is the table name for cats
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    
    }
}
?>
