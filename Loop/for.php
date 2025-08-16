<?php
//for loop
for($i=1;$i<5;$i++){
    echo "$i <br>";
}

//foreach

$fruits = [
    //key     //value
    "Apple"=>"red",
    "Banana"=>"yellow"

];
foreach($fruits as $key => $value){
    echo "Fruits  $key have color $value <br>";
}



?>