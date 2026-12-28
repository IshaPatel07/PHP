<html>
<body>

<form method="post">

    Enter First Number:
    <input type="number" name="a" required>
    <br><br>

    Enter Second Number:
    <input type="number" name="b" required>
    <br><br>

    Select Operator:
    <select name="op">
        <option value="1">Addition</option>
        <option value="2">Subtraction</option>
        <option value="3">Multiplication</option>
        <option value="4">Division</option>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Calculate">

</form>

<?php

if(isset($_POST['submit']))
{
    $a = $_POST['a'];
    $b = $_POST['b'];
    $op = $_POST['op'];

    if($op == 1)
    {
        echo "Addition: " . ($a + $b);
    }
    else if($op == 2)
    {
        echo "Subtraction: " . ($a - $b);
    }
    else if($op == 3)
    {
        echo "Multiplication: " . ($a * $b);
    }
    else if($op == 4)
    {
        if($b != 0)
        {
            echo "Division: " . ($a / $b);
        }
        else
        {
            echo "Cannot divide by zero";
        }
    }
    else
    {
        echo "Invalid Operator";
    }
}

?>

</body>
</html>