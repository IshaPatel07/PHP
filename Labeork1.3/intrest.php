<!DOCTYPE html>
<html>

<head>
    <title></title>
</head>

<body>
    <form method="get">
        Enter Princyple of Amount : <input type="number" name="p"><br>
        Enter number of year : &nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;<input type="number" name="n"><br>
        Enter rate of intrest :&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp;<input type="number" name="r"><br>

        <input type="submit" name="intrestofall" value="calculate">
    </form>

    <?php

    if (isset($_GET['intrestofall'])) {
        $p = (float) $_GET['p'];
        $n = (float) $_GET['n'];
        $r = (float) $_GET['r'];

        $i = ($p * $n * $r) / 100;

        echo "your princyple amount is :  $p <br>";
        echo "your number of year is : $n <br>";
        echo "your your rate of intrest is : $r <br>";

        echo "intrest amount is :" . round($i, 2);


    }

    ?>

</body>

</html>