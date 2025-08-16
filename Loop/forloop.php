<?php


for($i=1;$i<=20;$i++){
    if($i%2==0){
        echo "Even number $i <br>";
    }else{
        echo "odd number $i <br>";
    }
   
}
// foreach
// array
$DATA=[
    //key       // value
    'japan' => 'Toyou',
    "France" => "paris"
];
                   //kry        //value
foreach($DATA as $country =>$capital){
    echo "The capitals city of $country is $capital <br> ";
}
//function
function addfunction($num1,$num2){
    $sum = $num1 + $num2;
    return $sum;
}
echo "function return value is :" . addfunction(10,20);



//local

function sum( $x, $y){
   return  $x +$y;
}
echo sum(10,5);



function familyname($name){
echo "$name is my family<br>";
    
}

// calling function , pass argument
familyname("BOpha");
familyname("PHP");



//global
$n=10;
function show(){
    global $n;
    echo $n;
}

function sum1(){
     global $n;
    $s= $n + $n;
    echo $s;
}
// remember
function count1(){
   static $count=0;
    $count++;
    echo   "$count <br>";
}
show();
sum1();
count1();
count1();
count1();


?>


