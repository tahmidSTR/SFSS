<?php
session_start();
include "config.php";

// protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {

    $file_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // get file info
    $sql = "SELECT * FROM files WHERE id='$file_id' AND user_id='$user_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $file = mysqli_fetch_assoc($result);

        // delete physical file
        if (file_exists($file['file_path'])) {
            unlink($file['file_path']);
        }

        // delete database record
        $deleteSql = "DELETE FROM files WHERE id='$file_id'";

        if (mysqli_query($conn, $deleteSql)) {
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Database delete failed";
        }

    } else {
        echo "File not found";
    }
}
?>