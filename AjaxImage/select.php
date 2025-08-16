<?PHP

include "connect.php";
if($_SERVER['REQUEST_METHOD'] == 'GET'){
    $select = "select * from ajax";
    $select_send = $conn->query($select);
    $data=[];
    while($row = mysqli_fetch_assoc($select_send)){
        $data[]=$row;
    }
    echo json_encode($data);
}


?>