<?php
// Store the file path as a string in a variable.
$file = 'extras/users.txt';

if (file_exists($file)) {
    // Read the file’s contents and output them to the webpage.
    // echo readfile($file);
    // return file handle（same as id or pointer）
    $handle = fopen($file, 'r');
    // The second parameter specifies how much content to read.
    $contents = fread($handle, filesize($file));
    fclose($handle);
    echo $contents;
} else {
    // If the file referred to does not exist, PHP will automatically create a new empty file.
    $handle = fopen($file, 'w');
    // PHP_EOL Built-in newline character
    $contents = 'Brad' . PHP_EOL . 'Sara' . PHP_EOL . 'Mike';
    fwrite($handle, $contents);
    fclose($handle);
}
?>