<?php
    include "db.php";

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
    include "booking_success_ui.php";
    mysqli_close($conn);
 
?>
