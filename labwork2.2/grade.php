<html>
<body>

<form method="post">

    Enter Your Marks:
    <input type="number" name="marks" min="0" max="100" required>

    <input type="submit" name="submit" value="Check Grade">

</form>

<?php

if(isset($_POST['submit']))
{
    $marks = $_POST['marks'];

    if($marks >= 90)
    {
        echo "Your Grade is A+";
    }
    else if($marks >= 80)
    {
        echo "Your Grade is A";
    }
    else if($marks >= 70)
    {
        echo "Your Grade is B";
    }
    else if($marks >= 60)
    {
        echo "Your Grade is C";
    }
    else if($marks >= 35)
    {
        echo "Your Grade is D";
    }
    else
    {
        echo "You are Fail";
    }
}

?>

</body>
</html>