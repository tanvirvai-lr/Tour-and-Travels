<?php
    $db_hostname="127.0.0.1";
    $db_username="root";
    $db_password="";
    $db_name="travel_db";

    $conn=mysqli_connect($db_hostname,$db_username,$db_password,$db_name);
    if(!$conn)
    {
        echo"Connection Failed:",mysqli_connect_error();
        exit;
    }

    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $package_name=$_POST['package_name'];
    $message=$_POST['message'];

    $sql = "INSERT INTO contact_messages (name, email, phone, package_name, message)
VALUES ('$name', '$email', '$phone', '$package_name', '$message')";
    $result=mysqli_query($conn,$sql);
    if(!$result)
    {
        echo "error: ",mysqli_error($conn);
        exit;
    }
    include "../booking_success_ui.php";
    mysqli_close($conn);
 
?>
