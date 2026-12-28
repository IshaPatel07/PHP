<html>
<body>

<form method="post">
    Enter First Number:
    <input type="number" name="a" required><br><br>

    Enter Second Number:
    <input type="number" name="b" required><br><br>

    Enter Third Number:
    <input type="number" name="c" required><br><br>

    <input type="submit" name="submit" value="Check">
</form>

<?php

if(isset($_POST['submit']))
{
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];

    if($a > $b && $a > $c)
    {
        echo "Maximum Number is: $a<br>";
    }
    else if($b > $a && $b > $c)
    {
        echo "Maximum Number is: $b<br>";
    }
    else
    {
        echo "Maximum Number is: $c<br>";
    }

    echo "<br>";

    if($a < $b && $a < $c)
    {
        echo "Minimum Number is: $a<br>";
    }
    else if($b < $a && $b < $c)
    {
        echo "Minimum Number is: $b<br>";
    }
    else
    {
        echo "Minimum Number is: $c<br>";
    }
}

?>

</body>
</html>