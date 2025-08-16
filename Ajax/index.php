<!-- index.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form>
        <input type="number" id="id" disabled>
        <input type="text" id="name" placeholder="name">
        <input type="number" id="price" placeholder="price">
        <input type="number" id="stock" placeholder="stock">
        <button type="button" id="add">add</button>
        <button type="button" id="update" style="display: none;">Edit</button>
        <button type="reset">cancel</button>
    </form>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Prduct price</th>
            <th>product stock</th>
            <th>Action</th>

        </tr>
        <tbody id="bo">


        </tbody>

    </table>




    <script>
        show();


        document.getElementById("add").addEventListener("click", function() {
            let pro_name = document.getElementById("name").value;
            let pro_price = document.getElementById("price").value;
            let pro_stcok = document.getElementById("stock").value;

            if (pro_name == "" || pro_price == "" || pro_stcok == "") {
                alert("product name,price,and stock null");

            }


            let from = new FormData();
            from.append("name", pro_name);
            from.append("price", pro_price);
            from.append("stock", pro_stcok);

            fetch("insert.php", {
                    method: 'POST',
                    body: from
                }).then(res => res.text())
                .then(data => {
                    alert(data == "added" ? "add successfully" : "add fail");
                    show();
                })
                .catch(error => {
                    console.log("error", error);
                })

        })

        // select

        function show() {
            let body = document.getElementById("bo");
            let result;
            body.innerHTML = "";
            fetch('select.php')
                .then(res => res.json())
                .then(data => {
                    data.forEach(pro => {
                        result = `
                         <tr>
                            <td>${pro.id}</td>
                            <td>${pro.product_name}</td>
                            <td>${pro.product_price}</td>
                            <td>${pro.product_stock}</td>
                            <td><button type="button" onclick="remove('${pro.id}')">Remove</button></td>
                            <td><button type="button" onclick="update('${pro.id}')">update</button></td>
                        </tr>
                `;
                        body.innerHTML += result;

                    })

                })
        }

        //remove 
        function remove(i) {
            if (confirm("do u really want to remove this?")) {
                fetch(`remove.php?id=${i}`)
                    .then(res => res.text())
                    .then(data => {
                        alert(data == ("លុបរួចហើយមេ") ? "លុបរួចហើយមេ" : "remove fail");
                        show();
                    })
                    
            } else {
                alert("ok not remove");
            }
        }

        //check id 
        function update(i){
            console.log(i);
            fetch(`update.php?Id=${i}`)
            .then(res=>res.json())
            .then(data=>{
                document.getElementById("id").value=data.id;
                console.log(data.id);
                document.getElementById("name").value=data.product_name;
                document.getElementById("price").value=data.product_price;
                document.getElementById("stock").value= data.product_stock;
                document.getElementById("add").style.display="none";
                document.getElementById("update").style.display="block";

            })
            .catch(error=>{
                console.log(error);
                
            })

        }
        document.getElementById("update").addEventListener("click",function(){
            let i = document.getElementById("id").value;
            let n = document.getElementById("name").value;
            let pri = document.getElementById("price").value;
            let st = document.getElementById("stock").value;

            let form = new FormData();
            form.append("id",i);
            form.append("name",n);
            form.append("price",pri);
            form.append("stock",st);
            fetch('update.php',{
                method:'POST',
                body:form
            })
            .then(res => res.text())
            .then(data=>{
                alert(data == 'done'?"update sucess":"update not sucess");
                show();
            })
            .catch(error=>{
                console.log(error);
                
            })


        })

    //  document.getElementById("img").addEventListener("change",function(){
    //     let file = event.target.files[0];
    //     if(file){
    //         let img = document.getElementById("pre");
    //         pre.style.display="block";
    //         pre.src=URL.createObjectURL(file);
    //     }
    // })



    </script>

</body>

</html>