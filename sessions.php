<?php
// session_start() loads the current user's session data every time needed,
// and session_destroy() only needs to be called once to destroy the entire session.
session_start();
if(isset($_POST['submit'])) {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];

    if($username == 'john' && $password == 'password') {
        // the session array that stores user information on the server side
        $_SESSION['username'] = $username;
        // PHP redirect command
        header('Location: extras/dashboard.php');
    } else {
        echo 'Incorrect Login';
    }
}
?>



<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
    <div>
        <label for="username">Username: </label>
        <input type="text" name="username">
    </div>
    <div>
        <label for="password">Password: </label>
        <input type="password" name="password">
    </div>
    <input type="submit" value="Submit" name="submit">
</form>
