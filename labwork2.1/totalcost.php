<html>
<body>

<form method="post">

    Enter Cost Price:
    <input type="number" name="cp">
    <br><br>

    Enter Selling Price:
    <input type="number" name="sp">
    <br><br>

    <input type="submit" name="submit" value="Calculate">

</form>

<?php

if(isset($_POST['submit']))
{
    $cp = $_POST['cp'];
    $sp = $_POST['sp'];

    if($sp > $cp)
    {
        $profit = $sp - $cp;
        echo "You have Profit: " . $profit;
    }
    else if($cp > $sp)
    {
        $loss = $cp - $sp;
        echo "You have Loss: " . $loss;
    }
    else
    {
        echo "No Profit No Loss";
    }
}

?>

</body>
</html>