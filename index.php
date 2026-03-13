<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome - Travel Agency</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container center-text">
        <h2>Travel Agency System</h2>
        <p>Please choose an option to continue:</p>
        <a href="login.php" class="btn btn-primary">Login to Account</a>
        <a href="register.php" class="btn btn-success">Create an Account</a>
    </div>
</body>
</html>


