 <?php include "header.php"; 
    if(isset($_POST["login"])){
        session_start();
        $_SESSION["name"]= $_POST["username"];
        $_SESSION["psw"]= $_POST["psw"];

        // Redirect to logout.php
        header( "location: logout.php");
    }    
    ?>