<?php 
class Student{
    public function study(){
        echo "Hello I am your parent <br>";
    }
}
class Person extends Student{
    public function sad(){
        echo "Hello I am your child <br>";
    }
}
$obj = new Person();
$obj->sad();
$obj->study();

$obj1 = new Student();
$obj1->study();
// $obj1->sad(); error




?>