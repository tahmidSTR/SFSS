<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/*
========================
MY FILES (OWNED BY USER)
========================
*/
$myFilesSql = "SELECT * FROM files WHERE user_id='$user_id' ORDER BY uploaded_at DESC";
$myFilesResult = mysqli_query($conn, $myFilesSql);

/*
========================
SHARED FILES (FROM OTHERS)
========================
*/
$sharedSql = "
SELECT files.* 
FROM files
JOIN file_shares ON files.id = file_shares.file_id
WHERE file_shares.shared_with='$user_id'
ORDER BY files.uploaded_at DESC
";

$sharedResult = mysqli_query($conn, $sharedSql);
?>

<h2>Dashboard</h2>

<p>Welcome, <?php echo $_SESSION['username']; ?> 👋</p>

<hr>

<div class="menu">

    <a href="dashboard.php">Home</a>

    <a href="upload.php">Upload File</a>

    <a href="logout.php">Logout</a>

</div>

<hr>

<hr>

<!-- ================= MY FILES ================= -->
<h3>📁 My Files</h3>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>File Name</th>
    <th>Uploaded At</th>
    <th>Download</th>
    <th>Delete</th>
    <th>Share</th>
</tr>

<?php while($row = mysqli_fetch_assoc($myFilesResult)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['file_name']; ?></td>
    <td><?php echo $row['uploaded_at']; ?></td>

    <td>
        <a href="<?php echo $row['file_path']; ?>" download>Download</a>
    </td>

    <td>
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>

    <td>
        <a href="share.php?file_id=<?php echo $row['id']; ?>">Share</a>
    </td>
</tr>

<?php } ?>

</table>

<hr>

<!-- ================= SHARED FILES ================= -->
<h3>📤 Shared With Me</h3>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>File Name</th>
    <th>Uploaded At</th>
    <th>Download</th>
</tr>

<?php while($row = mysqli_fetch_assoc($sharedResult)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['file_name']; ?></td>
    <td><?php echo $row['uploaded_at']; ?></td>

    <td>
        <a href="<?php echo $row['file_path']; ?>" download>Download</a>
    </td>
</tr>

<?php } ?>

</table>

<br>
<a href="logout.php">Logout</a>