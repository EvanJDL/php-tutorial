<?php

$fruits = ['apple', 'banana', 'orange'];

echo count($fruits);

echo "<br>";
echo "<br>";

// Check whether an element exists in the array
echo var_dump(in_array('apple', $fruits));


echo "<br>";
echo "<br>";
// add new element
$fruits[] ='grape';
print_r($fruits);

array_push($fruits, 'berry','watermelon','orange');
array_unshift($fruits,'mango');

// remove from array
array_pop($fruits);
array_shift($fruits);
unset($fruits[2]);

// split into 2 chunks
$chunked_array = array_chunk($fruits,2);
echo "<br>";
echo "<br>";

echo "<pre>";
print_r($chunked_array);
echo "</pre>";

echo "<br>";
echo "<br>";
$arr1 = [1, 2, 3];
$arr2 = [4, 5, 6];

$arr3 = array_merge($arr1, $arr2);
// same as the last code
$arr4 = [...$arr1, ...$arr2];
echo "<pre>";
print_r($arr4);
echo "</pre>";

$a = ['green', 'red', 'yellow'];
$b = ['avacado', 'apple', 'banana'];

//  Use elements of $a as keys and elements of $b as values
$c = array_combine($a, $b);
echo "<pre>";
print_r($c);
echo "</pre>";
// extracts all the keys from the array $c and stores them in a new array.
$keys = array_keys($c);

echo "<pre>";
print_r($keys);
echo "</pre>";
// swaps the keys and values of the array $c.
$flipped = array_flip($c);
echo "<pre>";
print_r($flipped);
echo "</pre>";
// generates an array containing all numbers from 1 to 20.
$numbers = range(1, 20);
echo "<pre>";
print_r($numbers);
echo "</pre>";

// Do the same operation to every element in the array and return a new array
$newNumbers = array_map(function($number) {
    return "Number {$number}";
}, $numbers);

// $newNumbers = array_map(fn($number) => "Number {$number}", $numbers);

echo "<pre>";
print_r($newNumbers);
echo "</pre>";
// first argument is the array to filter, the second argument is the condition
$lessThan10 = array_filter($numbers, fn($number)=>$number<=10);
echo "<pre>";
print_r($lessThan10);
echo "</pre>";

// reduce to a single value
$sum = array_reduce(
    // the array need to be handled
    $numbers,
    fn($carry, $number) =>
        // $carry: the accumulated value so far
        // $number: the current element from the array
        $carry + $number
);
echo "<pre>";
var_dump($sum);
echo "</pre>";
?>
