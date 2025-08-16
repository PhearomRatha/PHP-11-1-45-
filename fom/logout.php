 <?php 
    session_start();            
    echo "Name:" .  $_SESSION["name"] . "<br>";
    echo "Password:" . $_SESSION["psw"] . "<br>";


?>