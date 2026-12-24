<!DOCTYPE html>

<head>
    <title>student</title>
</head>

<body>
    <form method="get">

        Enter Unit :&nbsp;<input type="text" name="unit"><br>
        <input type="submit" name="TotalAmount" value=" Total Amount">


    </form>

    <?php

    if (isset($_GET['TotalAmount'])) {
        $unit = (int) $_GET['unit'];
        $amount = $unit * 5;
        echo "<br>";
        $FacilityAmount = ($amount * 20) / 100;
        $Totalamount = $amount + $FacilityAmount;
        echo " you enter = $unit Units<br>";
        echo "Your Total amount is : $Totalamount";
    }

    ?>

</body>

</html>