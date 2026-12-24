<?php

    if(isset($_GET['getmark'])){
        $eng =(int) $_GET['eng'];
         $guj =(int) $_GET['guj'];
          $math =(int) $_GET['math'];
        $sum = $eng + $guj + $math;
        echo"total is 300 and your mark is : $sum<br>";
        $percentage = ($sum / 300) * 100;
        $percentage = round($percentage, 2);
        echo "Your percentage is : $percentage";
    }

?>


<!DOCTYPE html>
<head>
    <title>student</title>
</head>
<body>
    <form method="get">

    Enter English marks :&nbsp;<input  type="text" name="eng"><br>
    Enter gujrati marks : &nbsp; <input  type="text" name="guj"><br>
    Enter math marks : &nbsp;  &nbsp; &nbsp;<input  type="text" name="math"><br>

    <input type="submit" name="getmark" value="get marks">


</form>
    
</body>
</html>