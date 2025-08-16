<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="text" name="name" value="<?= $row['username'] ?>">
        <input type="text" name="email" value="<?= $row['email'] ?>">
        <input type="text" name="phone" value="<?= $row['phone'] ?>">
        <button type="submit" name="submit">update</button>
    </form>
    
</body>
</html>