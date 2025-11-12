<?php
$pageTitle = 'My Orders';
require_once '../includes/header.php';
require_once '../config/db.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$userId = getCurrentUserId();

$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
?>

<section class="orders-section">
    <div class="container">
        <h2 class="section-title">My Orders</h2>
        
        <?php if ($orders->num_rows > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <?php while($order = $orders->fetch_assoc()): ?>
                    <div class="cart-item">
                        <div style="flex: 1;">
                            <h3 style="margin-bottom: 0.5rem;">Order #<?php echo htmlspecialchars($order['order_number']); ?></h3>
                            <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                                Date: <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?>
                            </p>
                            <p style="margin-bottom: 0.5rem;">
                                Status: <span style="padding: 0.25rem 0.75rem; background: var(--primary-color); color: white; border-radius: 20px; font-size: 0.9rem;">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </p>
                            <p style="margin-bottom: 0.5rem;">
                                Payment: <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?>
                            </p>
                            <p style="color: var(--text-secondary);">
                                Address: <?php echo htmlspecialchars($order['shipping_address']); ?>
                            </p>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color); margin-bottom: 1rem;">
                                $<?php echo number_format($order['total_amount'], 2); ?>
                            </div>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-secondary">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <p>You haven't placed any orders yet.</p>
                <a href="../pages/products.php" class="btn btn-primary mt-2">Start Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
$conn->close();
require_once '../includes/footer.php';
?>

