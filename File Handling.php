<?php
//Qn1
echo "<br></br>";
echo"<Strong>Create and Write to a File:</Strong>";
echo "<br></br>";
// Create and write to a file
$myFile = fopen("note.txt", "w");

// Writing text to the file
fwrite($myFile, "This is the first line.\n");
fwrite($myFile, "This is the second line.\n");
// Closing the file
fclose($myFile);
echo "File created and written successfully.<br><br>";

//qn 2
// Open file in read mode
$myFile = fopen("note.txt", "r");

// Read full content
$size = filesize("note.txt");
$content = fread($myFile, $size);

echo "<strong>Full File Content:</strong><br>";
echo nl2br($content); // To preserve line breaks

// Close file
fclose($myFile);
echo "<br><br>";

//Qn 3
// Open file again
$myFile = fopen("note.txt", "r");

echo "<strong>Reading Line by Line:</strong><br>";

while (!feof($myFile)) {
    echo fgets($myFile) . "<br>";
}

// Close file
fclose($myFile);
echo "<br></br>";

//Qn 4
// Open file in append mode
$myFile = fopen("note.txt", "a");

// Append text
fwrite($myFile, "Appended via PHP tutorial.\n");

// Close append mode
fclose($myFile);

// Reopen to display updated content
$myFile = fopen("note.txt", "r");

echo "<strong>Updated File Content:</strong><br>";
while (!feof($myFile)) {
    echo fgets($myFile) . "<br>";
}

fclose($myFile);



?>
