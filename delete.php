<?php
require 'database.php';
require 'functions.php';
checkAuth();

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];
 
$stmt = $pdo->prepare("DELETE FROM mainTransactions WHERE id = :id AND user_id = :user_id");
$stmt->execute([':id' => $id, ':user_id' => $user_id]);
 
redirectPage("dashboard.php");
?>

