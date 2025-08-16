<?php
// connect.php
$server = "localhost";
$username= "root";
$psw="";
$db="crudimage";
$conn= mysqli_connect($server,$username,$psw,$db);

if(!$conn){
    echo "<script>alert('You connect fail')</script>";
}else{
       echo "<script>alert('You connect success')</script>";

}



?>