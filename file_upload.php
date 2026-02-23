<?php
if (isset($_POST['submit'])) {
    // Allowed file types
    $allowed_ext = array('png', 'jpg', 'jpeg', 'gif');
    // $_FILES is a superglobal array automatically created by PHP after a form is submitted via POST with file upload enabled.
    if (!empty($_FILES['upload']['name'])) {
        $file_name = $_FILES['upload']['name'];
        $file_size = $_FILES['upload']['size'];
        $file_tmp  = $_FILES['upload']['tmp_name'];
        // store the string
        $target_dir = "uploads/{$file_name}";

        // Get file extension
        // Split a string into an array using a specified delimiter
        $file_ext = explode('.', $file_name);
        // Return the last element of the array.
        $file_ext = strtolower(end($file_ext));
        // Check whether the file is valid.
    //    Check whether the file extension is in the list of allowed extensions.
        if (in_array($file_ext, $allowed_ext)) {
            // in case upload a big document
            if ($file_size <= 1000000) {
            // Move the uploaded temporary file to your specified target directory.
            move_uploaded_file($file_tmp, $target_dir);
            $message = '<p style="color: green;">File uploaded</p>';
            } else {
                $message = '<p style="color: red;">File is too large</p>';
            }
        } else {
            $message = '<p style="color: red;">Invalid file type</p>';
        }
    } else {
        $message = '<p style="color: red;">Please choose a file</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
</head>
<body>
    <!-- ?? in PHP is the Null Coalescing Operator. If the value on the left exists, it is used; 
    if the value on the left is null or not defined, the value on the right is used. -->
    <?php echo $message ?? null; ?>
    <!-- multipart/form-data = The special form encoding type used specifically for uploading files. -->
    <form action = "<?php echo $_SERVER['PHP_SELF'];?>" method="POST" enctype="multipart/form-data">
    Select image to upload:
    <label style="cursor:pointer; padding:5px; border:1px solid #ccc;">
        Upload File
    <input type="file" name="upload" style="display:none;">
</label>

    <input type="submit" value = "Submit" name="submit">
</form>
</body>
</html>