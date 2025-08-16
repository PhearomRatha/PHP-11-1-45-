<?php
include "connect.php";
//update.php

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $select = "select * from img where id = '$id'";
    $select_send=$conn->query($select);
    $row = mysqli_fetch_assoc($select_send);

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="text" name="name" value="<?= $row['username'] ?>">
        <img src="image/<?= $row['img'] ?>" alt="">
        <input type="file" name="img">
        <button type="submit" name="submit">Edit</button>
    </form>
    
</body>
</html>