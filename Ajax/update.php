<?PHP
include "conneect.php";

if($_SERVER['REQUEST_METHOD'] == 'GET'){
   if(isset($_GET['Id'])){
     $id = $_GET['Id'];
    $select = "select * from products where id = '$id'";
    $select_send = $conn->query($select);
    $row =mysqli_fetch_assoc($select_send);
    echo json_encode($row);
   }

}



if($_SERVER['REQUEST_METHOD']=='POST'){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock =$_POST['stock'];
    $update = "update products set product_name ='$name',product_price='$price',product_stock='$stock' where id = '$id'";
    $update_send = $conn->query($update);
    if($update_send){
        echo "done";
    }else{
        echo "un done";
    }
}



?>