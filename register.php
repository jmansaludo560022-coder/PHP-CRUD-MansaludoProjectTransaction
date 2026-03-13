<?php
require 'database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = ""; $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $birthdate = $_POST['birthdate'];
    $contact_number = trim($_POST['contact_number']);
    $address = trim($_POST['address']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($first_name) || empty($last_name) || empty($birthdate) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (first_name, last_name, birthdate, contact_number, address, email, password) 
                VALUES (:first_name, :last_name, :birthdate, :contact_number, :address, :email, :password)";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([
                ':first_name' => $first_name, ':last_name' => $last_name, ':birthdate' => $birthdate,
                ':contact_number' => $contact_number, ':address' => $address, ':email' => $email, ':password' => $hashed_password
            ]);
            $success = "Registration successful! You can now log in.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "This email is already registered. Please login.";
            } else {
                $error = "Registration failed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Travel Agency</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Create an Account</h2>
        <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>First Name:</label><input type="text" name="first_name" required></div>
            <div class="form-group"><label>Last Name:</label><input type="text" name="last_name" required></div>
            <div class="form-group"><label>Birthdate:</label><input type="date" name="birthdate" required></div>
            <div class="form-group"><label>Contact Number:</label><input type="text" name="contact_number" required></div>
            <div class="form-group"><label>Address:</label><textarea name="address" rows="3" required></textarea></div>
            <div class="form-group"><label>Email:</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Password:</label><input type="password" name="password" required></div>
            <button type="submit" class="btn btn-success">Register</button>
        </form>
        <p class="center-text"><a href="login.php">Already have an account? Login here.</a></p>
    </div>
</body>
</html>

