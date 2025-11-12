<?php
$pageTitle = 'Home';
// For root index.php, we need different paths
require_once 'config/db.php';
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
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <h1>📱 PhoneStore</h1>
                    </a>
                </div>
                <nav class="main-nav" id="mainNav">
                    <a href="index.php">Home</a>
                    <a href="pages/products.php">Products</a>
                    <?php if ($isLoggedIn): ?>
                        <a href="pages/cart.php">Cart <span class="cart-count" id="cartCount">0</span></a>
                        <a href="pages/orders.php">Orders</a>
                        <?php if ($isAdmin): ?>
                            <a href="pages/admin/dashboard.php">Admin</a>
                        <?php endif; ?>
                        <a href="pages/profile.php">Profile</a>
                        <a href="pages/logout.php">Logout</a>
                    <?php else: ?>
                        <a href="pages/login.php">Login</a>
                        <a href="pages/register.php">Register</a>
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

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-slider">
        <div class="hero-slide active" style="background-image: url('assets/images/hero1.png');">
            <div class="hero-content">
                <h2>Latest Smartphones</h2>
                <p>Discover the best phones at unbeatable prices</p>
                <a href="pages/products.php" class="hero-btn">Shop Now</a>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('assets/images/hero2.png');">
            <div class="hero-content">
                <h2>Premium Quality</h2>
                <p>Top brands, trusted by millions</p>
                <a href="pages/products.php" class="hero-btn">Explore Products</a>
            </div>
        </div>
    </div>
    <div class="hero-dots">
        <span class="hero-dot active"></span>
        <span class="hero-dot"></span>
    </div>
</section>

<!-- Featured Products Section -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Featured Products</h2>
        
        <?php
        require_once 'config/db.php';
        $conn = getDBConnection();
        
        $sql = "SELECT * FROM products ORDER BY rating DESC LIMIT 6";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0):
        ?>
            <div class="products-grid">
                <?php while($product = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php 
                            $imagePath = 'assets/images/' . htmlspecialchars($product['image']);
                            $imageAlt = htmlspecialchars($product['name']);
                            if (file_exists($imagePath)) {
                                echo '<img src="' . $imagePath . '" alt="' . $imageAlt . '">';
                            } else {
                                echo '<div style="font-size: 4rem;">📱</div>';
                            }
                            ?>
                        </div>
                        <div class="product-info">
                            <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                            <div class="product-rating">
                                <span class="stars"><?php echo str_repeat('⭐', floor($product['rating'])); ?></span>
                                <span>(<?php echo number_format($product['rating'], 1); ?>)</span>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo $product['image']; ?>')">
                                    Add to Cart
                                </button>
                                <button class="btn btn-secondary" onclick="openQuickView(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo addslashes($product['brand']); ?>', <?php echo $product['price']; ?>, '<?php echo $product['image']; ?>', '<?php echo addslashes($product['description']); ?>')">
                                    Quick View
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <p>No products available at the moment.</p>
            </div>
        <?php endif; ?>
        
        <div class="text-center mt-2">
            <a href="pages/products.php" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Quick View Modal -->
<div id="quickViewModal" class="modal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeQuickView()">&times;</button>
        <div id="quickViewContent"></div>
    </div>
</div>

<?php
$conn->close();
?>
    </main>
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>PhoneStore</h3>
                    <p>Your trusted destination for the latest smartphones. Quality products, competitive prices.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="pages/products.php">Products</a></li>
                        <li><a href="pages/about.php">About Us</a></li>
                        <li><a href="pages/contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: support@phonestore.com</p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook">📘</a>
                        <a href="#" aria-label="Twitter">🐦</a>
                        <a href="#" aria-label="Instagram">📷</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> PhoneStore. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="assets/js/main.js"></script>
</body>
</html>

