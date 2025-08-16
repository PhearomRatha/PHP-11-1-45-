<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    table{
        width: 100%;

    }
    th,td{
        padding: 10px
    }
    img{
        width: 150px;
        height: 100px;
    }
</style>
<body>
  
    <form>
        <label for="">Name</label><br><br>
        <input type="text" id="name" placeholder="name"><br>
        <label for="">Price</label><br>
        <input type="text" id="price" placeholder="price"><br>
        <label for="stock"></label><br>
        <input type="number" id="stock"><br>
        <label for="">File Image</label><br>
        <input type="file" id="img"><br>
        <button type="button" id="send">Add</button>
        <button type="reset">cancel</button>
    </form>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>ProductName</th>
               <th>ProductImage</th>
            <th>ProductPrice</th>
            <th>ProductStock</th>
            <th colspan="2">action</th>
         
        </tr>
        <tbody id="body">
           
        </tbody>
    </table>
    <script>
        show();
        document.getElementById("send").addEventListener("click",function(){
            let name = document.getElementById("name").value;
            let price = document.getElementById("price").value;
            let stock = document.getElementById("stock").value;
            let img = document.getElementById("img").files[0];

            let form = new FormData();
            form.append("name",name);
            form.append("price",price);
            form.append("stock",stock);
            form.append("img",img);

            fetch("insert.php",{
                method:'POST',
                body:form
            })
            .then(res=>res.text())
            .then(data=>{
                alert(data == 'done'?"insert success":"fail to insert");
                show();                 
                console.log(data);
                
            })
            .catch(error=>{
                console.log(error);
                
            })

        })


        function show(){
            let body = document.getElementById("body");
            body.innerHTML="";
            let result;
            fetch("select.php")
            .then(res=>res.json())
            .then(data=>{
                data.forEach(value=>{
                    result= `
                              <tr>
                                <td>${value.id}</td>
                                <td>${value.product_name}</td>
                                <td><img src="Images/${value.product_img}" alt=""></td>
                                <td>${value.product_price}</td>
                                <td>${value.product_stock}</td>
                                <td></td>
                                <td></td>
                            </tr>
                    `
                    body.innerHTML +=result;
                })
            })

        }
    </script>
    
</body>
</html>