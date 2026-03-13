<?php
require 'database.php';
require 'functions.php';
checkAuth();
 
$id = $_GET['id'];
$user_id = $_SESSION['user_id'];
 
$stmt = $pdo->prepare("SELECT * FROM mainTransactions WHERE id = :id AND user_id = :user_id");
$stmt->execute([':id' => $id, ':user_id' => $user_id]);
$data = $stmt->fetch();

if (!$data) {
    die("Booking not found or you do not have permission to edit it.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $package_name = trim($_POST['package_name']);
    $price = $_POST['price'];
    $pax = $_POST['pax'];

    if (empty($package_name) || !validateNumber($price) || !validateNumber($pax)) {
        $error = "Invalid input detected.";
    } else {
        $total = computeTotal($price, $pax);
        $sql = "UPDATE mainTransactions 
                SET package_name=:package_name, price=:price, pax=:pax, total=:total 
                WHERE id=:id AND user_id=:user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':package_name' => $package_name, ':price' => $price, ':pax' => $pax, 
            ':total' => $total, ':id' => $id, ':user_id' => $user_id
        ]);
        
        redirectPage("dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Booking - Travel Agency</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Update Travel Booking</h2>
        <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>Destination Package Name:</label><input type="text" name="package_name" value="<?= htmlspecialchars($data['package_name']) ?>" required></div>
            <div class="form-group"><label>Price per Person ($):</label><input type="number" name="price" value="<?= $data['price'] ?>" step="0.01" min="0" required></div>
            <div class="form-group"><label>Number of People (Pax):</label><input type="number" name="pax" value="<?= $data['pax'] ?>" min="1" required></div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
        <p class="center-text"><a href="dashboard.php">Cancel and go back</a></p>
    </div>
</body>
</html>


