<?php
$pageTitle = 'Shopping Cart';
require_once '../includes/header.php';
require_once '../config/db.php';

$conn = getDBConnection();
$cart = json_decode($_COOKIE['cart'] ?? '[]', true) ?: json_decode($_SESSION['cart'] ?? '[]', true) ?: [];

// Get cart from localStorage via JavaScript and sync with server if logged in
?>

<section class="cart-section">
    <div class="container">
        <h2 class="section-title">Shopping Cart</h2>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <div id="cartItems">
                <!-- Cart items will be loaded here via JavaScript -->
            </div>
            
            <div class="cart-summary">
                <h3 style="margin-bottom: 1.5rem;">Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>$10.00</span>
                </div>
                <div class="summary-row">
                    <span>Tax:</span>
                    <span id="tax">$0.00</span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span id="total">$0.00</span>
                </div>
                <a href="checkout.php" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; text-align: center; display: block;">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
});

function loadCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartItemsDiv = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        cartItemsDiv.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">🛒</div>
                <p>Your cart is empty.</p>
                <a href="../pages/products.php" class="btn btn-primary mt-2">Start Shopping</a>
            </div>
        `;
        updateSummary(0);
        return;
    }
    
    let html = '';
    let subtotal = 0;
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        const imagePath = item.image ? `../assets/images/${item.image}` : '';
        const imageHtml = imagePath ? `<img src="${imagePath}" alt="${item.name}" style="width: 100%; height: 100%; object-fit: contain;">` : '<div style="font-size: 4rem; display: flex; align-items: center; justify-content: center; height: 100%;">📱</div>';
        
        html += `
            <div class="cart-item">
                <div class="cart-item-image">
                    ${imageHtml}
                </div>
                <div class="cart-item-details">
                    <h3 class="cart-item-name">${item.name}</h3>
                    <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="updateCartQuantity(${item.id}, ${item.quantity - 1})">-</button>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" onchange="updateCartQuantity(${item.id}, this.value)">
                        <button class="quantity-btn" onclick="updateCartQuantity(${item.id}, ${item.quantity + 1})">+</button>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 1.3rem; font-weight: 700; margin-bottom: 1rem; color: var(--primary-color);">
                        $${itemTotal.toFixed(2)}
                    </div>
                    <button class="btn btn-danger" onclick="removeFromCart(${item.id})">Remove</button>
                </div>
            </div>
        `;
    });
    
    cartItemsDiv.innerHTML = html;
    updateSummary(subtotal);
}

function updateSummary(subtotal) {
    const shipping = 10.00;
    const tax = subtotal * 0.1; // 10% tax
    const total = subtotal + shipping + tax;
    
    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = '$' + tax.toFixed(2);
    document.getElementById('total').textContent = '$' + total.toFixed(2);
    
    // Store total in sessionStorage for checkout
    sessionStorage.setItem('cartTotal', total.toFixed(2));
}
</script>

<?php
$conn->close();
require_once '../includes/footer.php';
?>

