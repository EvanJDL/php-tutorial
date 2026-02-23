<?php
// Manually throw an error, stop the current execution of the program, 
//  and pass the error to the upper-level(the layer of the program that calls it) handler.
//  throw new Exception()
// PHP arrow functions can contain only a single expression and cannot include any statements(if for example).
function inverse($x) {
    if (!$x) {
        // Exception is a class, The error object thrown when a mistake occurs contains 
        // all the important information about that error. throw is a keyword, Stop the 
        // current code execution and throw an exception object. Division by zero stoered in 
        // message of the exception object
        throw new Exception('Division by zero');
    }
    return 1 / $x;
}

try {
    echo inverse(5);
    echo inverse(0);
    // catch the error object and deal with it
} catch (Exception $e) {
    //  $e->getMessage() ，method call syntax，' ' is a blank
    echo 'Caught Exception: ', $e->getMessage(), ' ';
}finally {
    echo'first finally'
;}

// the code after can continue to run
echo 'Hello world';

?>