
<!DOCTYPE html>
<html>
<body>

<h2>Area Calculator</h2>

<form method="post">

    Select Shape:
    <select name="shape">
        <option value="1">Rectangle</option>
        <option value="2">Triangle</option>
        <option value="3">Circle</option>
    </select>

    <br><br>

    Enter Length:
    <input type="number" name="length" step="any">

    <br><br>

    Enter Width / Height:
    <input type="number" name="width" step="any">

    <br><br>

    Enter Radius:
    <input type="number" name="radius" step="any">

    <br><br>

    <input type="submit" name="submit" value="Find Area">

</form>

<?php
if(isset($_POST['submit']))
{
    $shape = $_POST['shape'];
    $l = $_POST['length'];
    $w = $_POST['width'];
    $r = $_POST['radius'];

    switch($shape)
    {
        case 1:
            $area = $l * $w;
            echo "Rectangle Area = " . $area;
            break;

        case 2:
            $area = 0.5 * $l * $w;
            echo "Triangle Area = " . $area;
            break;

        case 3:
            $area = 3.14 * $r * $r;
            echo "Circle Area = " . $area;
            break;

        default:
            echo "Invalid Shape";
    }
}
?>

</body>
</html>
