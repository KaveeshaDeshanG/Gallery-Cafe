<?php
include("dbconn.php");

session_start();

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email and password are empty
    if (empty($email) || empty($password)) {
        header("Location:login.php");
        exit();
    }

    // Check if email and password match hardcoded values
    if ($email == 'admin' && $password == 'admin') {
        $_SESSION['email'] = $email; 
        header("Location:dashbord.php");
        exit();
    } elseif ($email == 'staf' && $password == 'staf') {
        $_SESSION['email'] = $email; 
        header("Location:staf.php");
        exit();
    } else {
        // Use prepared statements to avoid SQL injection
        $stmt = $conn->prepare("SELECT * FROM register WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['uname'] = $row['username']; 
            header("Location:index.php");
            exit();
        } else {
            header("Location:login.php");
            exit();
        }
    }
} else {
    header("Location:login.php");
    exit();
}
?>
