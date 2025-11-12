<?php
require_once '../config/db.php';

session_start();
session_destroy();

// Clear cart
setcookie('cart', '', time() - 3600, '/');
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}

header('Location: ../index.php');
exit;
?>

