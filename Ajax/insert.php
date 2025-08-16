<?php
// insert.php
include "conneect.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST["stock"];

    $insert = "insert into products 
    (product_name,product_price,product_stock)
    values('$name','$price','$stock')";
    $insert_send= $conn->query($insert);
    if($insert_send){
        echo "added";
    }else{
        echo "add fail";
    }
}


?>