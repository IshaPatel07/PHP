<?php

echo "1. WAP to to print 1 to 10 <br>";
        echo "<br>";    


    for($i=1; $i<=10; $i++)
    {
        echo $i . "<br>";
    }
        echo "<br><br>";    
echo "2. WAP to to print 10 to 1 <br>";
        echo "<br>";    


    for($a=10; $a>=1; $a--){
        echo $a . "<br>";
    }
        echo "<br><br>";    


    echo "3. WAP to to print 1 to 20 only even number <br>";
        echo "<br>";    


      for($b=1; $b<=20; $b++)
    {
        if($b % 2 == 0){
            echo $b . "<br>";
        }
    }
        echo "<br><br>";
        
        echo "4. WAP to to print 1 to 20 only odd number <br>";
        echo "<br>";

        for($s=1; $s<=20; $s++){
            if($s % 2 == 1){
                echo $s . "<br>";
            }
        }

        echo "<br><br>";
        
        echo "4. WAP to to print multiplication table of 5 <br>";
        echo "<br>";

        for($d=0; $d<=50; $d=$d+5){
                echo $d . "<br>";
            
        }


?>