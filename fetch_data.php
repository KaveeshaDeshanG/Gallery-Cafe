<?php
include("dbconn.php");

if (isset($_POST['type'])) {
    $type = $_POST['type'];

    if ($type == 'users') {
        $query = "SELECT * FROM register";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    } elseif ($type == 'products') {
        $query = "SELECT * FROM products";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    } elseif ($type == 'promotions') {
        $query = "SELECT * FROM promotions";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    
    
    }
}
?>
