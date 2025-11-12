<?php
$pageTitle = 'Order Details';
require_once '../includes/header.php';
require_once '../config/db.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$orderId = $_GET['id'] ?? 0;
$conn = getDBConnection();
$userId = getCurrentUserId();

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $orderId, $userId);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Get order items
$stmt = $conn->prepare("SELECT oi.*, p.name, p.brand, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$items = $stmt->get_result();
$stmt->close();
?>

<section class="order-details-section">
    <div class="container">
        <h2 class="section-title">Order Details</h2>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <div>
                <div class="cart-item" style="margin-bottom: 1.5rem;">
                    <div style="flex: 1;">
                        <h3>Order #<?php echo htmlspecialchars($order['order_number']); ?></h3>
                        <p style="color: var(--text-secondary); margin-top: 0.5rem;">
                            Placed on: <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?>
                        </p>
                        <p style="margin-top: 0.5rem;">
                            Status: <span style="padding: 0.25rem 0.75rem; background: var(--primary-color); color: white; border-radius: 20px;">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </p>
                    </div>
                </div>
                
                <h3 style="margin-bottom: 1rem;">Order Items</h3>
                <?php while($item = $items->fetch_assoc()): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <?php 
                            $imagePath = '../assets/images/' . htmlspecialchars($item['image']);
                            $imageAlt = htmlspecialchars($item['name']);
                            if (file_exists($imagePath)) {
                                echo '<img src="' . $imagePath . '" alt="' . $imageAlt . '" style="width: 100%; height: 100%; object-fit: contain;">';
                            } else {
                                echo '<div style="font-size: 3rem; display: flex; align-items: center; justify-content: center; height: 100%;">📱</div>';
                            }
                            ?>
                        </div>
                        <div class="cart-item-details">
                            <h3 class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p style="color: var(--text-secondary);">Brand: <?php echo htmlspecialchars($item['brand']); ?></p>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 1.3rem; font-weight: 700; color: var(--primary-color);">
                                $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div class="cart-summary">
                <h3 style="margin-bottom: 1.5rem;">Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($order['total_amount'] - 10 - ($order['total_amount'] * 0.1), 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>$10.00</span>
                </div>
                <div class="summary-row">
                    <span>Tax:</span>
                    <span>$<?php echo number_format($order['total_amount'] * 0.1, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                    <p style="margin-bottom: 0.5rem;"><strong>Payment Method:</strong></p>
                    <p style="color: var(--text-secondary);"><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
                    <p style="margin-top: 1rem; margin-bottom: 0.5rem;"><strong>Shipping Address:</strong></p>
                    <p style="color: var(--text-secondary);"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                </div>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
        </div>
    </div>
</section>

<?php
$conn->close();
require_once '../includes/footer.php';
?>

