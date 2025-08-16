<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post">
        <input type="text" name="code" placeholder="coee">
        <input type="text" name="name" placeholder=" product name">
        <input type="number" name="qty" placeholder="quantity">
        <input type="number" name="price" placeholder="price">
        <input type="submit" value="submit" name="submit">
    </form>
</body>

</html>
<?php

if (isset($_POST['submit'])) {
    class Store
    {
        // datamember
        public $code;
        public $productName;
        public $price;
        public $qty;
   
        public function setData($c, $n, $pr, $qty)
        {
            $this->code = $c;
            $this->productName = $n;
            $this->price = $pr;
            $this->qty = $qty;
        }
        public function information()
        {
            echo "Product ID :{$this->code} <br>";
            echo "Product Name:{$this->productName} <br>";
            echo "Product qty :{$this->qty} <br>";
            echo "Product price :{$this->price} $<br>";
        }
    }
    $code = $_POST["code"];
    $Pro_Name = $_POST["name"];
    $qty = $_POST["qty"];
    $price = $_POST["price"];


    $obj = new Store();
    $obj->setData($code,$Pro_Name,$qty,$price);
    $obj->information();





}


?>