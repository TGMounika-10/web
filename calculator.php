
<!DOCTYPE html>
<html>
<head>
    <title>PHP Calculator</title>
</head>
<body>

<h2>Simple Calculator</h2>

<form method="post">

    Enter N1:
    <input type="number" name="n1" step="any" required>
    <br><br>

    Enter N2:
    <input type="number" name="n2" step="any" required>
    <br><br>

    Operation:
    <select name="operation">
        <option value="add">Addition (+)</option>
        <option value="sub">Subtraction (-)</option>
        <option value="mul">Multiplication (*)</option>
        <option value="div">Division (/)</option>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Calculate">

</form>

<?php

if(isset($_POST['submit']))
{
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $op = $_POST['operation'];

    switch($op)
    {
        case "add":
            $result = $n1 + $n2;
            break;

        case "sub":
            $result = $n1 - $n2;
            break;

        case "mul":
            $result = $n1 * $n2;
            break;

        case "div":
            if($n2 == 0)
            {
                echo "Cannot divide by zero";
                exit;
            }
            $result = $n1 / $n2;
            break;
    }

    echo "<h3>Result: $result</h3>";
}

?>

</body>
</html>
