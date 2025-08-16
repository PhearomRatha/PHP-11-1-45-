<?php
include "connect.php";
if(isset($_POST['submit'])){
    $username = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $insert = "INSERT INTO user
    (username,email,phone)
    values('$username','$email','$phone')";
    $insert_send = $conn->query($insert);
    if(!$insert_send){
        echo "insert not success";
    }else{
        // redirect
        header("location:table.php");
        exit();
    }


 }
?>