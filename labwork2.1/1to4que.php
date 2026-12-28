<?php

$a = 10;
$b = 20;

if ($a>$b)
    {
    echo "<h2>maximum value is $a <br></h2>";
} 
else {
    echo "<h2>maximum value is $b <br></h2>";
}

echo"<h1>2. negative and positive numbers <br></h1>";

$n = 6;
if ($n>0)
{
    echo "<h2>$n is a positive number <br></h2>";
}
else{
    echo "<h2>$n is a negative number <br></h2>";
}

echo"<h1>3. even and odd numbers <br></h1>";

$p = 7;
if ($p%2==0)
{
    echo "<h2>$p is an even number <br></h2>";
}
else{
    echo "<h2>$p is an odd number <br></h2>";
}

echo"<h1>4. aligible for voting or not <br></h1>";

$r = 20;
if ($r>=18)
{
    echo "<h2>$r is aligible for voting <br></h2>";
}
else{
    echo "<h2>$r is not aligible for voting <br></h2>";
}
?>