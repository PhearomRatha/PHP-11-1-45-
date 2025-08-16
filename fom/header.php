<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body{
        justify-content: center;
        align-items: center;
        display: flex;
        flex-direction: column;
    }
    form{
        width: 300px;
        height: 300px;
        padding: 10px;
        border-radius: 20px;
        background-color: palevioletred;

    }
    .user{
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .user input{
        width: 90%;
        height: 30px;
        border-radius: 20px;
        border: 1px solid white;

    }
 
    h1{
        text-align: center;
        
    }
    button{
        width: 100px;
        height: 30px;
        border-radius: 10px;
        background-color: white;
        color: black;
        font-weight: bold;
        margin-left: 30%;
    }
</style>
<body>
    <form action="form.php" method="post">
        <h1>Form Login</h1>
       <div class="user">
         <label for="">Name</label>
        <input type="text" name="username">
       </div><br>
       <div class="user">
         <label for="">Password</label>
        <input type="password" name="psw">
       </div><br><br>
       
        <button name="login" type="submit">Login</button>
    
    </form>


    
</body>
</html>