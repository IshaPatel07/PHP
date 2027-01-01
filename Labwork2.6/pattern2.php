 <?php 
//function myFunction($n) {
//if ($n == 0) { // Base condition
//return;
//}
//myFunction($n - 1); // Recursive call
//}
//myFunction(3);

// recursion is a programing technique where a function call it self to solve a problem.
// a function call it self again and again untile process become true that call recursion.

// ricursion has two important part 
// 1. base condition 2.recursive call 

// base condition is that condition that stop function calling it self 
// recursive call is that condition where function call it self.



// function myfunction($n){
//     if($n==0){ 
//         return;   // base condition
//     }
//     myFunction($n-1); recursive call 
// }

// myfunction(5);

function mynumber($num){
    if ($num < 1){
        return;  //base condition
    }
    echo $num."<br>"; 
    mynumber($num - 1); // recursive call
}
mynumber(10);

?> 