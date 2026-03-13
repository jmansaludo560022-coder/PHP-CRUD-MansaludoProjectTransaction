<?php
require 'database.php';
require 'functions.php';
checkAuth();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $package_name = trim($_POST['package_name']);
    $price = $_POST['price'];
    $pax = $_POST['pax'];

    if (empty($package_name) || !validateNumber($price) || !validateNumber($pax)) {
        $error = "Invalid input. Please ensure numbers are positive and fields are not empty.";
    } else {
        $total = computeTotal($price, $pax);
        $user_id = $_SESSION['user_id'];
     
        $sql = "INSERT INTO mainTransactions (user_id, package_name, price, pax, total) 
                VALUES (:user_id, :package_name, :price, :pax, :total)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id, ':package_name' => $package_name, 
            ':price' => $price, ':pax' => $pax, ':total' => $total
        ]);
        
        redirectPage("dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Package - Travel Agency</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Book a Travel Package</h2>
        <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>Destination Package Name:</label><input type="text" name="package_name" required></div>
            <div class="form-group"><label>Price per Person ($):</label><input type="number" name="price" step="0.01" min="0" required></div>
            <div class="form-group"><label>Number of People (Pax):</label><input type="number" name="pax" min="1" required></div>
            <button type="submit" class="btn btn-success">Confirm Booking</button>
        </form>
        <p class="center-text"><a href="dashboard.php">Cancel and go back</a></p>
    </div>
</body>
</html>


