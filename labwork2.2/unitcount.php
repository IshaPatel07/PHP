<html>
<body>

<form method="post">

    Enter Electricity Units:
    <input type="number" name="unit" min="0" required>

    <input type="submit" name="submit" value="Calculate Bill">

</form>

<?php

if(isset($_POST['submit']))
{
    $unit = $_POST['unit'];

    if($unit > 0)
    {
        $price = 5;

        $total_amount = $unit * $price;

        if($total_amount > 0)
        {
            $interest = ($total_amount * 20) / 100;

            $final_amount = $total_amount + $interest;

            echo "Total Units: " . $unit . "<br>";
            echo "Unit Price: " . $price . "<br>";
            echo "Total Amount: " . $total_amount . "<br>";
            echo "Government Interest (20%): " . $interest . "<br>";
            echo "Final Electricity Bill: " . $final_amount;
        }
        else
        {
            echo "Invalid Amount";
        }
    }
    else
    {
        echo "Please Enter Valid Units";
    }
}

?>

</body>
</html>