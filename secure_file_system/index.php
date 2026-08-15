<?php
session_start();
include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container">

    <h1>Secure File Sharing System</h1>

    <p>
        Upload, manage, and securely share your files with other registered users.
    </p>

    <?php if (!isset($_SESSION['user_id'])) { ?>

        <div class="buttons">

            <a href="login.php" class="btn">Login</a>

            <a href="register.php" class="btn">Register</a>

        </div>

    <?php } else { ?>

        <div class="buttons">

            <a href="dashboard.php" class="btn">Go to Dashboard</a>

        </div>

    <?php } ?>

</div>

<?php
include "includes/footer.php";
?>