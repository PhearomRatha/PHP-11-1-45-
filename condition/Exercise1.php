<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <form action="" method="post">
        <h1>Produt From</h1>
        <div class="form-group">
            <label for="">Input code</label>
            <input type="text" name="code" class="form-control w-50">
        </div>
        <div class="form-group">
            <label for="">Product Name</label>
            <input type="text" name="name"  class="form-control w-50">
        </div>

        <div class="form-group">
            <label for="">Input QTY</label>
            <input type="text" name="qty"  class="form-control w-50">
        </div>
        <div class="form-group">
            <label for="">Price</label>
            <input type="text" name="price"  class="form-control w-50">
        </div>
        <button>submit</button>


    </form>
    <?php

    $code = $_POST['code'];
    $name = $_POST['name'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    $total= $price * $qty;
    if($total>=1 && $total<=10){
        $dis = 10; 
    }else if($total>10 && $total<=20){
        $dis = 0.2;
    }
    $pay= $total - ($total * $dis);




    echo "<table>
              <tr>
              <th>Code</th>
              <th>Name</th>
              <th>QTY</th>
              <th>Price</th>
              <th>Total</th>
              <th>Pay</th> 
              </tr>
              <tr>
              <td>$code</td>
              <td>$name</td>
              <td>$qty</td>
              <td>$price</td>
              <td>$total</td>
              <td>$pay $</td>
              </tr>
    </table>"


    
    
    
    ?>

</body>

</html>