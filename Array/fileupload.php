<?php

include 'connection.php';
if(isset($_POST['upload'])){

$filename = $_FILES['file']['name'];
$filetype = $_FILES['file']['type'];
$tempname = $_FILES['file']['tmp_name'];

$filedata = addslashes(file_get_contents ($tempname));
$sql = "INSERT INTO uploads (filename, filetype, filedata) VALUES ('$filename', '$filetype', '$filedata')";

mysqli_query($conn, $sql);

echo "File uploaded successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update PDF or Image</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Upload PDF or Image</h2>
        <?php if(isset($_POST['upload'])){ echo '<p class="msg">File uploaded successfully.</p>'; } ?>
        <form method="POST" enctype="multipart/form-data">
            <input class="file-input" type="file" name="file" required>
            <button type="submit" name="upload" class="btn-upload">Upload</button>
        </form>
    </div>
</body>
</html>
