<?php
    date_default_timezone_set("America/Vancouver");
    echo "Hello,!!!";

    //  Preformatted,This code prints an array and uses the <pre> tag to make the output easier to read.
    echo "<pre>";
    print_r([1,2,3]);
    echo "</pre>";
    // Output detailed information about a variable
    var_dump(5);

    echo "<br>";

    // Print a variable in a format that PHP can reuse.
    $a = [1, 2, 3];
    var_export($a);

/*<!-- short echo tag in html HTML is static, but with PHP you can make it dynamic. -->
 <!-- <?= ... ?> -->*/




//  All variable names must begin with a $ sign， variables use camelCase. 
$name = 'Brad';
echo $name;

$hasKids = true;
$age = 40;
$cashOnHand = 20.75;
echo "<br>";
echo "<br>";
echo "{$name} is {$age} years old";
echo "<br>";
echo "<br>";
echo $name . ' is ' . $age . ' years old';

echo "<br>";
echo "<br>";

// It will not perform Unicode calculations here.
$x = '4' + '4';
echo $x;

// Constants use all-uppercase with underscores 

// Single quotes don’t parse variables, don’t support escape sequences, 
// and are faster, so they’re suitable for plain text. Double quotes parse variables, 
// support escape sequences, and are slightly slower, so they’re used 
// when you need variables inside the text.


echo "<br>";
// Defining a constant means creating a value that will not change.
// The first parameter specifies the name of the constant, and the second parameter assigns its value.
define('Host','localhost');
echo Host;

// old way
$number = array(1,2,3,4);
// “the method that is commonly used nowadays
$fruit = ['apple','orange','pear'];
print_r($fruit);
echo "<br>";
echo "<br>";
echo $fruit[0];


echo "<br>";
echo "<br>";
// associative array 
$person = [
    'name' => 'Tom',
    'age' =>20,
    'sex' => "male"
];
echo $person['age'];

echo "<br>";
echo "<br>";
$peopleMul = [
    ['first_name' => 'Brad',
    'last_name'  => 'Traversy',
    'email'      => 'brad@gmail.com'],
        ['first_name' => 'John',
    'last_name'  => 'Doe',
    'email'      => 'john@gmail.com'],
    [
    'first_name' => 'Jane',
    'last_name'  => 'Doe',
    'email'      => 'jane@gmail.com']
];
echo $peopleMul[1]['last_name'];

echo "<br>";
echo "<br>";
// convert a PHP array into a JSON string
echo "<pre>";
var_dump(json_encode($peopleMul, JSON_PRETTY_PRINT));
echo "</pre>";

echo "<br>";
echo "<br>";
// Calling the current date: F represents the full English month name, 
// and j represents the day of the month as a number without a leading zero.H represents hours

$t = date("H");
// This value is stored as a string, but when it's compared using $t < 12, PHP automatically converts $t to an integer for the comparison.
if ($t < 12) {
    echo 'Good Morning';
}elseif($t < 17){
    echo 'Good Afternoon';
} 
else {
    echo 'Good Evening';
}
echo "<br>";
echo "<br>";
echo date("Y-m-d H:i:s");

echo "<br>";
echo "<br>";
// ternary operator
$posts = ['First Post'];
// condition ? value returned when the condition is true : value returned when the condition is false，we can use null when results 
// doesn't expect
echo !empty($posts) ? $posts[0] : 'No Posts';
echo "<br>";
echo "<br>";
// null coalescing operator， ?? means that if the value on the left does not exist or is null, the value on the right will be used as the default.
echo $value = $posts[1] ?? null;

echo "<br>";
echo "<br>";
$favcolor = "red";
switch ($favcolor) {
    case 'red':
        echo 'Your favorite color is red';
        break;

    case 'blue':
        echo 'Your favorite color is blue';
        break;

    case 'green':
        echo 'Your favorite color is green';
        break;

    default:
        echo 'Your favorite color is not red, green or blue';
}
echo "<br>";
echo "<br>";
for ($x = 0; $x <= 10; $x++) {
    echo "number is {$x}<br>";
}


// variable lifecycle  In PHP, none of the loops — for, while, do…while, foreach — nor if or switch statements create their own scope.
echo "<br>";
echo "<br>";
while ($x <= 15) {
    echo "Number {$x} <br>";
    $x++;
}

echo "<br>";
echo "<br>";
$x = 1;
do {
    echo "Number {$x} <br>";
    $x++;
} while ($x <= 6);


echo "<br>";
echo "<br>";
$posts = ["First Post", "Second Post", "Third Post"];
// iterate over an array
for ($x = 0; $x <= count($posts); $x++) {
    echo "$posts[$x] <br>";
}

echo "<br>";
echo "<br>";
// This is the standard usage of the foreach loop.
foreach ($posts as $post) {
    echo "{$post}<br>";
}

// key-value syntax
// foreach ($posts as $index => $post) {
//     echo "$index : $post <br>";
// }

// has variable scope
$y = 6;
function registerUser($parameterA) {
    // If you want to use a variable defined outside the function, need to use global，including variable defined in loop.
    global $y;
    echo " User registered{$y}<br>{$parameterA}";
}
echo "<br>";
echo "<br>";
registerUser($x);


echo "<br>";
echo "<br>";
// function add($a, $b) {
//     return $a + $b;
// }

// $add = function($a, $b) {
//     return $a + $b;
// };

// arrow function
$add = fn($a,$b) => $a + $b;

echo $add(3, 5);



?>