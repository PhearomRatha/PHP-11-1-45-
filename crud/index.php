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
    
    $insert = ("insert into user
    (id,username,email,phone)
    values(null,'nika','nika@gmail.com',09876543),
          (null,'noka','noka@gmail.com',09876543)");
    $insert_send = $conn->query($insert);
    if(!$insert_send){
        echo "insert fail";
    }else{
            echo "insert success";
    }


}catch(Exception $e){
    echo "error fail" . $e->getMessage();
}


?>