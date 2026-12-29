<html>
<body>

<form method="post">

    Select Shape:
    <select name="shape">
        <option value="circle">Circle</option>
        <option value="rectangle">Rectangle</option>
        <option value="triangle">Triangle</option>
    </select>

    <br><br>

    Enter height/Radius:

    <input type="number" name="dimension1" required>
    <input type="number" name="dimension2" required>

    <br><br>

    <input type="submit" name="submit" value="Calculate Area">
`
</form>

<?php

if(isset($_POST['submit']))
{
    $shape = $_POST['shape'];
    $dimension1 = $_POST['dimension1'];
    $dimension2 = $_POST['dimension2'];

    if($shape == "circle")
    {
        $area = 3.14 * $dimension1 * $dimension1;
        echo "Area of Circle: " . $area;
    }
    else if($shape == "rectangle")
    {
        $area = $dimension1 * $dimension2;
        echo "Area of Rectangle: " . $area;
    }
    else if($shape == "triangle")
    {
        $area = 0.5 * $dimension1 * $dimension2;
        echo "Area of Triangle: " . $area;
    }
}

?>

</body>
</html>