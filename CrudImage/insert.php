<?php
// insert.php
include "connect.php";
if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $img = $_FILES['img']['name'];
    $tmp=$_FILES['img']['tmp_name'];
    $path="Image/".$img;
    if(move_uploaded_file($tmp,$path)){
        $insert = "Insert into img(username,img)values('$username','$img')";
        $insert_send=$conn->query($insert);
        if(!$insert_send){
            echo "isert not success";
        }else{
            echo "insert success";
            header("location:index.php");
            exit();
        }
    }

}







?>