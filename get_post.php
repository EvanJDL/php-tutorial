<!-- Creates a link that reloads the current PHP file using its own path -->
 <!-- GET parameter in the ?key=value format. -->
<a href="<?php echo $_SERVER['PHP_SELF']; ?>?click=1&name=Brad&age=10">Click</a>
<?php
if (isset($_GET['submit']) || isset($_GET['click'])) {
    echo $_GET['name'];
    echo $_GET['age'];
}
?>

<!-- action After the form is submitted, it specifies who will process the data. -->
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method='get'>
    <div>
        <!-- label is the descriptive text placed before an input field -->
         <!-- for tells the label which input field it corresponds to with id -->
        <label for="name">Name: </label>
        <input type="text" name="name">
    </div>
    <div>
        <label for="age">Age: </label>
        <input type="text" name="age">
    </div>
    <input type="submit" value="Submit" name="submit">
</form>


<?php
    echo '<br>';
    echo '<br>';
    if (isset($_POST['submit'])) {
    echo $_POST['name'];
    echo $_POST['age'];
}
?>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method='post'>
    <div>
        <label for="name">Name: </label>
        <input type="text" name="name">
    </div>
    <div>
        <label for="age">Age: </label>
        <input type="text" name="age">
    </div>
    <input type="submit" value="Submit" name="submit">
</form>