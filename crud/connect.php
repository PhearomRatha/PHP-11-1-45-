<?php
$severr = "localhost";
$username = "root";
$psw = "";
$db ="web_php";
try{
    $conn =new mysqli($severr,$username,$psw,$db);
    
    if($conn){
        echo "connect succes";

    }else{
        echo "connect fail". mysqli_connect_error();

    } 

}catch(Exception $e){
    echo "error fail" . $e->getMessage();
}


?>