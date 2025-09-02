<?php
include("dbconn.php");

$uName=$_POST['uName'];
$email=$_POST['email'];
$password=$_POST['password'];
$phone=$_POST['phone'];


$sql= "Insert into register(username,email,password,phone)values('$uName','$email','$password','$phone')";

if(mysqli_query($conn,$sql)){
    echo"new record created successfully";
    header("Location:login.php");
}
else
{
    echo"Error".$sql."<br>".mysqli_error($conn);

}


?>