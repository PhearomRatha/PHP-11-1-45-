<?php
include "connect.php";
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $remove = "delete from user where id = $id";
    $remove_send=$conn->query($remove);
    if(!$remove_send){
        echo"no remove";

    }else{
        header("location:index.php");
        exit();
    }
             
}


?>