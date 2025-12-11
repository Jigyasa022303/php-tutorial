<?php
//Qn 1
echo"1.Common String Function";
echo"<br></br>";
$str = "Full Stack Development with PHP";

echo "Original String: $str <br>";

// 1. Length of string
echo "Length: " . strlen($str) . "<br>";

// 2. Word count
echo "Word Count: " . str_word_count($str) . "<br>";

// 3. Reverse string
echo "Reversed: " . strrev($str) . "<br>";

// 4. Position of 'PHP'
echo "Position of 'PHP': " . strpos($str, "PHP") . "<br>";

// 5. Replace PHP with JavaScript
echo "Replaced String: " . str_replace("PHP", "JavaScript", $str) . "<br>";
echo "<br></br>";

//Qn2

echo" 2. Explode and Implode";
echo "<br></br>";
$fruits = "apple,banana,grape,orange";

// Explode into array
$fruitArray = explode(",", $fruits);

echo "List of Fruits:<br>";
foreach ($fruitArray as $fruit) {
    echo $fruit . "<br>";
}

// Implode back into string
$joined = implode(" | ", $fruitArray);
echo "Joined Fruits: $joined";
echo "<br></br>";

//Qn 3
echo "<br></br>";
echo"String Security";
echo "<br></br>";
// User input with malicious JS
$userInput = "<script>alert('hack');</script> Welcome";

// Secure it for HTML output
$safeInput = htmlspecialchars($userInput);

echo "Original Input: $userInput <br>";
echo "Safe Output: $safeInput <br><br>";

// Using trim()
$before = "  Hello World  ";
$after = trim($before);

echo "Before Trim: '$before' <br>";
echo "After Trim: '$after'";

?>
