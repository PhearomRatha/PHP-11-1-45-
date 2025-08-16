<?PHP
include "connect.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $img = $_FILES['img']['name'];
    $tmp = $_FILES['img']['tmp_name'];
    $path = "Images/" . $img;

    if(move_uploaded_file($tmp,$path)){
        $insert = "insert into ajax (product_name,product_price,product_stock,product_img)
                   values('$name','$price','$stock','$img') ";

        $insert_send = $conn->query($insert);

        if($insert_send){
            echo "done";
        }else{
            echo "fail";
        }
    }
}


?>