<?php 
//1.Create a User-Defined Function
function greetUser($name){
    return "Hello,$name! Welcome to PHP.";
}
    //call the function
echo greetUser("Jigyasa Shrestha")."<br></br>";

//2. Function with Multiple Arguments
function calculateArea($length, $width) {
    return $length * $width;
}

// Call the function
$area = calculateArea(5, 10);
echo "The area is: " . $area;


//3.Variable Scope
echo"<br></br>";
$globalVar = "I am global";

function testScopeCorrect() {
    global $globalVar;  
    echo $globalVar;
}

testScopeCorrect(); 

?>

