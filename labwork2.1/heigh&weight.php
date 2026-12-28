<html>
<body>

<form method="post" stryle="text-align:center ">
    Enter Your Weight:
    <input type="number" name="weight">
    Enter Your Height:
    <input type="number" name="height">
    <input type="submit" name="submit" value="Check">
</form>

<?php

if(isset($_POST['submit']))
{
    $weight = $_POST['weight'];
    $height = $_POST['height'];

    if($weight >= 50)
    {
        echo "<h2> Your weight is " . $weight . " kg you are healthy</h2><br>";
    }
    else
    {
        echo "<h2> Your weight is " . $weight . " kg you are not healthy</h2><br>";
    }

    if($height >= 160)
    {
        echo "<h2> Your height is " . $height . " cm you are tall</h2><br>";
    }
    else
    {
        echo "<h2> Your height is " . $height . " cm you are short</h2><br>";
    }

}
    
?>

</body>
</html>