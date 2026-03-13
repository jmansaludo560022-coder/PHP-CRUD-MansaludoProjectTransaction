<?php
require 'database.php';
require 'functions.php';
checkAuth();

$stmt = $pdo->prepare("SELECT * FROM mainTransactions WHERE user_id = :user_id ORDER BY id DESC");
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$last_login = isset($_COOKIE['last_login']) ? $_COOKIE['last_login'] : "First time logging in!";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Travel Agency</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-large">
        <div class="header-flex">
            <h2>Welcome, <?= htmlspecialchars($_SESSION['first_name']) ?>!</h2>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
        <p>Last Login: <?= htmlspecialchars($last_login) ?></p>
        <hr>
        
        <h3>Your Travel Bookings</h3>
        <a href="create.php" class="btn btn-success" style="width: auto;">+ Book New Package</a>
        
        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Destination Package</th>
                    <th>Price/Pax</th>
                    <th>Pax</th>
                    <th>Total Cost</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rows) > 0): ?>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['package_name']) ?></td>
                        <td>$<?= number_format($row['price'], 2) ?></td>
                        <td><?= $row['pax'] ?></td>
                        <td><strong>$<?= number_format($row['total'], 2) ?></strong></td>
                        <td>
                            <a href="update.php?id=<?= $row['id'] ?>" class="link-edit">Edit</a> | 
                            <a href="delete.php?id=<?= $row['id'] ?>" class="link-delete" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="center-text">You haven't booked any packages yet. Add one now!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>


