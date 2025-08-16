<?PHP

$server = "localhost";
$username = "root";
$psw ="";
$db="ajaximage";
$conn = mysqli_connect($server,$username,$psw,$db);
if(!$conn){
    echo "success";
}


?>