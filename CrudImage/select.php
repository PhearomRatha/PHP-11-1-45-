<?php
//select.php

include "connect.php";
$select = "select * from img";
$select_send=$conn->query($select);
while($row=mysqli_fetch_assoc($select_send)){
    echo '
        <div class="col-12 col-lg-3 col-md-3 col-sm-4">
                <div class="card">
                    <img src="Image/'. $row['img'] .'" alt="" 
                    class="card-img-top">
                    <div class="card-body">
                        <h2 class="card-title">'. $row['username'] .'</h2>
                        <a href="delete.php?id='.$row['id'].'" class="btn btn-primary">remove</a>
                        <a href="update.php?id='.$row['id'].'" class="btn btn-success">update</a>
                    </div>
                </div>
            </div>
    ';
      
         
}





?>