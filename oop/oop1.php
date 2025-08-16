<?php
class Book{
    // member varible
    public $price;
    public $Title;
    // set    
    public function setPrice($price){
        $this->price = $price;
    }
    public function setTitle($title){
        $this->Title = $title;
    }

    // get
    public function getPrice(){
        echo "Your book price {$this->price} $ <br>";
    }
    public function getTitle(){
        echo "Your book title is {$this->Title}<br> ";
    }
}

$obj = new Book();
$obj->setTitle("7 habbit");
$obj->setPrice(10);
$obj->getTitle();
$obj->getPrice();


?>