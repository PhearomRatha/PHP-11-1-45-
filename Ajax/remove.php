<?PHP
//remove.php
include "conneect.php";

if($_SERVER['REQUEST_METHOD'] == 'GET'){
    $id = $_GET['id'];
    $remove= "delete from products where id = '$id'";
    $remove_send= $conn->query($remove);
    if($remove_send){
        echo "លុបរួចហើយមេ";
    }else{
        echo "can not remove";
    }
}



?>