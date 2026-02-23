<!-- predefined superglobal array in PHP -->

<?php

// 1. Data sent through URL query parameters (?name=Evan)
var_dump($_GET);

// 2. Data sent through POST form submissions
var_dump($_POST);

// 3. Server and request information (IP, path, host, etc.)
var_dump($_SERVER);

// 4. Cookies sent by the user's browser
var_dump($_COOKIE);

// 5. Session data stored on the server (login status, etc.)
var_dump($_SESSION);

// 6. Information about uploaded files (name, size, temp path)
var_dump($_FILES);

// 7. Environment variables (system or server configuration)
var_dump($_ENV);

// 8. Combined data from GET + POST + COOKIE (not recommended to rely on)
var_dump($_REQUEST);

// 9. All global variables available in the script
var_dump($GLOBALS);

?>

