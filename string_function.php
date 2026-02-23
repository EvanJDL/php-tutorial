<?php
$string = 'Hello World';

// Get the length of a string
echo strlen($string);

// Find the position of the first occurrence of a substring in a string
echo strpos($string, 'o');

// Find the position of the last occurrence of a substring in a string
echo strrpos($string, 'o');

// Reverse a string
echo strrev($string);

// Convert all characters to lowercase
echo strtolower($string);

// Convert all characters to uppercase
echo strtoupper($string);

// Uppercase the first character of each word
echo ucwords($string);

// String replace
echo str_replace('World', 'Everyone', $string);

// Return portion of a string specified by the offset and length
echo substr($string, 0, 5);
echo substr($string, 5);

// Starts with
if (str_starts_with($string, 'Hello')) {
    echo 'YES';
}

// Ends with
if (str_ends_with($string, 'ld')) {
    echo 'YES';
}
// This string contains a script tag (typically used to demonstrate XSS)
$string2 = '<script>alert(1)</script>';

// Convert special HTML characters so the script is shown as text instead of executed
echo htmlspecialchars($string2);



// Format a string using %s placeholders and insert the given values
printf('%s likes to %s', 'Brad', 'code');

// Format the result of (1+1) as a floating-point number using %f
printf('1+1=%f', 1+1);

?>