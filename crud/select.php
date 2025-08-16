<?php
include "connect.php";

$select = "select * from user";
$select_send=$conn->query($select);

while($row = mysqli_fetch_assoc($select_send)){
    echo '
    <tr>
    <td>'. $row['id'] .'</td>
    <td>'. $row['username'] .'</td>
    <td>'. $row['email'] .'</td>
    <td>'. $row['phone'] .'</td>
    <td><a href="update.php?id='.$row['id'].'">Update</a></td>
    <td><a href="delete.php?id='.$row['id'].'">delete</a></td>
  
    </tr>
    ';

}



?>