<?php

function sum(){
    $a=10;
    $b=20;

    return $a+$b;  
}

$result = sum();

echo "Result: $result <br>";


// num1 num2 parameter
function Test($num1,$num2){
    return $num1 +$num2;
}   

     //calling funcion ,10,20 argument
echo Test(10,20) . "<br>";


// global varible

$x1=20;
$x2=30;
function test1(){
    global $x1,$x2;
    return $x1 + $x2;
}

echo test1();


//local 

function test2() {
    $x3= 100;
}

echo $x3 + $x2 . "<br>";


//remember
function count1(){
   static $count=0;
    $count++;
    echo   "$count <br>";
}


count1();//1
count1();//2
count1();//3
count1();//4



function family($name){
    echo "$name is my family <br>";


}
family("MOka");
family("Tin Tin");








?>