<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<!-- HTML Form -->
<form method="post">
    <label>First Number</label><br>
    <input type="text" name="num1" required><br><br>

    <label>Ending Number</label><br>
    <input type="text" name="num2" required><br><br>

    <!-- Operator Buttons -->
    <input type="submit" name="operator" value="+">
    <input type="submit" name="operator" value="-">
    <input type="submit" name="operator" value="*">
    <input type="submit" name="operator" value="/">
    <input type="submit" name="operator" value="%"><br><br>

    <!-- Show Result -->
    <label>Your Result:</label><br>
    <input type="text" value="<?php echo $result; ?>" readonly>
</form>
</body>
</html>
<?php
$result = "";


 $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operator = $_POST['operator'];

    if (is_numeric($num1) && is_numeric($num2)) {
        switch ($operator) {
            case "+":
                $result = $num1 + $num2;
                break;
            case "-":
                $result = $num1 - $num2;
                break;
            case "*":
                $result = $num1 * $num2;
                break;
            case "/":
                $result = ($num2 != 0) ? $num1 / $num2 : "Cannot divide by zero";
                break;
            case "%":
                $result = ($num2 != 0) ? $num1 % $num2 : "Cannot divide by zero";
                break;
            default:
                $result = "Invalid Operator";
        }
    } else {
        $result = "Please enter valid numbers.";
    }

?>
