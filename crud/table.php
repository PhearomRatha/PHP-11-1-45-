<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    form{
        display: none;
    }
</style>
<body>
    <form id="form" method="post" action="insert.php">
        <input type="text" name="name" placeholder="username">
        <input type="text" name="email" placeholder="email">
        <input type="text" name="phone" placeholder="phone">
        <button type="submit" name="submit">send</button>

    </form>
<button type="button" onclick="clickme()"> add new user</button>
<script>
    function clickme(){
        document.getElementById("form").style.display="block"
    }
</script>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>username</th>
            <th>email</th>
            <th>phone</th>
            <th>action</th>
        </tr>
        <?php
        include "select.php";
        
        ?>
    </table>
    
</body>
</html>