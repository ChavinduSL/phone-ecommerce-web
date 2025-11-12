<?php
$pageTitle = 'Checkout';
require_once '../includes/header.php';
require_once '../config/db.php';

if (!isLoggedIn()) {
    header('Location: login.php?redirect=checkout');
    exit;
}

$conn = getDBConnection();
$userId = getCurrentUserId();

// Get user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentMethod = $_POST['payment_method'] ?? '';
    $shippingAddress = $_POST['shipping_address'] ?? '';
    
    // Get cart from POST data (sent via JavaScript from localStorage)
    $cartData = $_POST['cart_data'] ?? '';
    $cart = json_decode($cartData, true) ?: [];
    
    if (!empty($cart) && !empty($shippingAddress) && !empty($paymentMethod)) {
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }
        $totalAmount += 10.00 + ($totalAmount * 0.1); // shipping + tax
        
        $orderNumber = 'ORD' . time() . rand(1000, 9999);
        
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_number, total_amount, payment_method, shipping_address, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("issss", $userId, $orderNumber, $totalAmount, $paymentMethod, $shippingAddress);
        $stmt->execute();
        $orderId = $conn->insert_id;
        $stmt->close();
        
        // Create order items
        foreach ($cart as $item) {
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $productId = $item['id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            $stmt->bind_param("iiid", $orderId, $productId, $quantity, $price);
            $stmt->execute();
            $stmt->close();
        }
        
        header('Location: order_success.php?order=' . $orderNumber);
        exit;
    } else {
        $error = 'Please fill in all fields and ensure your cart is not empty!';
    }
}
?>

<section class="checkout-section">
    <div class="container">
        <h2 class="section-title">Checkout</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <div class="form-container" style="max-width: 100%;">
                <form method="POST" id="checkoutForm" onsubmit="return submitCheckout(event)">
                    <h3 class="form-title">Shipping Information</h3>
                    
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Shipping Address</label>
                        <textarea name="shipping_address" rows="4" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <h3 class="form-title" style="margin-top: 2rem;">Payment Method</h3>
                    
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="cash_on_delivery" checked required>
                            Cash on Delivery
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="card_payment" required>
                            Card Payment (Simulated)
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Place Order</button>
                        <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
                    </div>
                </form>
            </div>
            
            <div class="cart-summary">
                <h3 style="margin-bottom: 1.5rem;">Order Summary</h3>
                <div id="checkoutSummary">
                    <!-- Will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadCheckoutSummary();
});

function loadCheckoutSummary() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const summaryDiv = document.getElementById('checkoutSummary');
    
    if (cart.length === 0) {
        summaryDiv.innerHTML = '<p>Your cart is empty.</p>';
        return;
    }
    
    let subtotal = 0;
    let html = '';
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        html += `
            <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
                <div style="display: flex; justify-content: space-between;">
                    <span>${item.name} x${item.quantity}</span>
                    <span>$${(itemTotal).toFixed(2)}</span>
                </div>
            </div>
        `;
    });
    
    const shipping = 10.00;
    const tax = subtotal * 0.1;
    const total = subtotal + shipping + tax;
    
    html += `
        <div class="summary-row">
            <span>Subtotal:</span>
            <span>$${subtotal.toFixed(2)}</span>
        </div>
        <div class="summary-row">
            <span>Shipping:</span>
            <span>$${shipping.toFixed(2)}</span>
        </div>
        <div class="summary-row">
            <span>Tax:</span>
            <span>$${tax.toFixed(2)}</span>
        </div>
        <div class="summary-row total">
            <span>Total:</span>
            <span>$${total.toFixed(2)}</span>
        </div>
    `;
    
    summaryDiv.innerHTML = html;
}

function submitCheckout(event) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if (cart.length === 0) {
        alert('Your cart is empty!');
        event.preventDefault();
        return false;
    }
    
    // Add cart data to form as hidden input
    const cartInput = document.createElement('input');
    cartInput.type = 'hidden';
    cartInput.name = 'cart_data';
    cartInput.value = JSON.stringify(cart);
    event.target.appendChild(cartInput);
    
    return true;
}
</script>

<?php
$conn->close();
require_once '../includes/footer.php';
?>

