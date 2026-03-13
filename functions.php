<?php
session_start();

function redirectPage($url) {
    header("Location: $url");
    exit();
}

function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        redirectPage("login.php");
    }
}

function validateNumber($num) {
    return is_numeric($num) && $num >= 0;
}

function computeTotal($price, $qty) {
    return $price * $qty;
}
?>


