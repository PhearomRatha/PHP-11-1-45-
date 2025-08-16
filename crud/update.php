<?php
include "connect.php";
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $select="select * from user where id = $id";
    $select_send= $conn->query($select);

   $row = mysqli_fetch_assoc($select_send);

   include "updateForm.php";
}

if(isset($_POST['submit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $update = "UPDATE user SET username='$name',email='$email',phone='$phone' WHERE id = $id";
    $update_send= $conn->query($update);
    if(!$update_send){
        echo "<script>alert('sorry can not update')</script>";
    }else{
        header("location:table.php");
        exit();
    }
}





?>