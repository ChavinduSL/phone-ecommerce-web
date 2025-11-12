<?php
require_once '../config/db.php';
$isLoggedIn = isLoggedIn();
$isAdmin = isAdmin();
$currentUserId = getCurrentUserId();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Phone Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="../index.php">
                        <h1>📱 PhoneStore</h1>
                    </a>
                </div>
                <nav class="main-nav" id="mainNav">
                    <a href="../index.php">Home</a>
                    <a href="../pages/products.php">Products</a>
                    <?php if ($isLoggedIn): ?>
                        <a href="../pages/cart.php">Cart <span class="cart-count" id="cartCount">0</span></a>
                        <a href="../pages/orders.php">Orders</a>
                        <?php if ($isAdmin): ?>
                            <a href="../pages/admin/dashboard.php">Admin</a>
                        <?php endif; ?>
                        <a href="../pages/profile.php">Profile</a>
                        <a href="../pages/logout.php">Logout</a>
                    <?php else: ?>
                        <a href="../pages/login.php">Login</a>
                        <a href="../pages/register.php">Register</a>
                    <?php endif; ?>
                </nav>
                <div class="header-actions">
                    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                        <span class="theme-icon">🌙</span>
                    </button>
                    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </header>
    <main class="main-content">

