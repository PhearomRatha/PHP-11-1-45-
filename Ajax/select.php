<?Php
include "conneect.php";

if($_SERVER['REQUEST_METHOD'] == 'GET'){
    $select = "select * from products";
    $select_send=$conn->query($select);
    $products = [];
    while($row=mysqli_fetch_assoc($select_send)){
        $products[]=$row;
    }

    echo json_encode($products);
}



?> 