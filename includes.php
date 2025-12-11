<?php
// Trying to require a missing file
if (!file_exists("config.php")) {
    die("Required file not found. Contact admin.");
}

require "config.php";  // This will not execute

try {
    $num = 10;
    $div = 0;

    if ($div == 0) {
        throw new Exception("Error: Division by zero is not allowed.");
    }

    $result = $num / $div;
    echo "Result: $result";

} catch (Exception $e) {
    echo "Custom Error Message: " . $e->getMessage();
}
?>
