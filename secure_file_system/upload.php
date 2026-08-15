<?php
session_start();
include "config.php";

// protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['upload'])) {

    $user_id = $_SESSION['user_id'];

    $fileName = $_FILES['myfile']['name'];
    $tmpName = $_FILES['myfile']['tmp_name'];
    $fileSize = $_FILES['myfile']['size'];

    // allowed file types
    $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'txt', 'docx', 'heif', 'heic'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $tmpName);
    finfo_close($finfo);

    $allowedMime = [
        'image/jpeg',
        'image/png',
        'image/heif',
        'image/heic',
        'application/pdf',
        'text/plain',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    if (!in_array($mime, $allowedMime)) {
        die("Invalid file type");
    }

    // check file size (5MB limit)
    if ($fileSize > 15 * 1024 * 1024) {
        die("File too large (max 15MB)");
    }

    // make unique file name
    $newFileName = time() . "_" . $fileName;

    $uploadPath = "uploads/" . $newFileName;
 
    // move file into uploads folder
    if (move_uploaded_file($tmpName, $uploadPath)) {

        $sql = "INSERT INTO files (user_id, file_name, file_path)
                VALUES ('$user_id', '$newFileName', '$uploadPath')";

        mysqli_query($conn, $sql);

        echo "File uploaded successfully";
    }
    else {
        echo "File upload failed";
    }
}
?>

<h2>Upload File</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="file" name="myfile" required><br><br>

    <button type="submit" name="upload">Upload</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>