<html>
<body>

<form method="post">


    Enter First value:
    <input type="number" name="a" required>
    <br><br>
    Enter Second value:
    <input type="number" name="b" required>
    <br><br>
    <input type="radio" name="operation" value="add" required> Addition (+)
    <input type="radio" name="operation" value="subtract" required> Subtract (-)
    <input type="radio" name="operation" value="multiply" required>Multiplication (*)
    <input type="radio" name="operation" value="division" required> Division (/)

    <input type="submit" name="submit" value="Calculate">

    
</form>

<?php
if(isset($_POST['submit']))
{
    $a = $_POST['a'];
    $b = $_POST['b'];
    $choice = $_POST['operation'];

    switch($choice)
    {
        case 'add':
            echo "Add= " . ($a + $b);
            break;

        case 'subtract':
            echo "Subtraction = " . ($a - $b);
            break;

        case 'multiply':
            echo "Multiplication = " . ($a * $b);
            break;

        case 'division':
            if($b != 0)
            {
                echo "Division = " . ($a / $b);
            }
            else
            {
                echo "Cannot divide by zero";
            }
            break;

        default:
            echo "Invalid Choice";
    }
}
?>

        </body>

</html>