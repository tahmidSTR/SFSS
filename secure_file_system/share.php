<?php
session_start();
include "config.php";

// protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$file_id = $_GET['file_id'];
$owner_id = $_SESSION['user_id'];

// get all users except current user
$sql = "SELECT * FROM users WHERE id != '$owner_id'";
$result = mysqli_query($conn, $sql);
?>

<h2>Share File</h2>

<form method="POST">

    <input type="hidden" name="file_id" value="<?php echo $file_id; ?>">

    <label>Select User:</label>
    <select name="shared_with" required>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['username']; ?> (<?php echo $row['email']; ?>)
            </option>
        <?php } ?>

    </select>

    <button type="submit" name="share">Share</button>

</form>

<?php
if (isset($_POST['share'])) {

    $file_id = $_POST['file_id'];
    $shared_with = $_POST['shared_with'];

    $sql = "INSERT INTO file_shares (file_id, shared_with)
            VALUES ('$file_id', '$shared_with')";

    if (mysqli_query($conn, $sql)) {
        echo "File shared successfully";
    } else {
        echo "Error sharing file";
    }
}
?>

<br>
<a href="dashboard.php">Back</a>