<?php
//delete.php
include "connect.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $remove = "Delete from img where id = '$id'";
    $remove_send=$conn->query($remove);
    if(!$remove){    
        echo "remove not success";
    }else{
        header("location:index.php");
        exit();
    }
}


?>
