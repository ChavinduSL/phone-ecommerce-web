<?php
$pageTitle = 'Order Success';
require_once '../includes/header.php';
require_once '../config/db.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$orderNumber = $_GET['order'] ?? '';

// Clear localStorage cart
echo '<script>localStorage.removeItem("cart"); updateCartCount();</script>';
?>

<section class="order-success-section">
    <div class="container">
        <div class="form-container" style="text-align: center;">
            <div style="font-size: 5rem; margin-bottom: 1rem;">✅</div>
            <h2 class="form-title">Order Placed Successfully!</h2>
            
            <?php if ($orderNumber): ?>
                <p style="font-size: 1.2rem; margin-bottom: 2rem; color: var(--text-secondary);">
                    Your order number is: <strong style="color: var(--primary-color);"><?php echo htmlspecialchars($orderNumber); ?></strong>
                </p>
            <?php endif; ?>
            
            <p style="margin-bottom: 2rem; color: var(--text-secondary);">
                Thank you for your purchase! You will receive a confirmation email shortly.
            </p>
            
            <div class="form-actions" style="justify-content: center;">
                <a href="orders.php" class="btn btn-primary">View Orders</a>
                <a href="../index.php" class="btn btn-secondary">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

