<?php
$pageTitle = 'About Us';
require_once '../includes/header.php';
?>

<section class="products-section">
    <div class="container">
        <h2 class="section-title">About PhoneStore</h2>
        
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <p style="font-size: 1.2rem; line-height: 1.8; color: var(--text-secondary); margin-bottom: 2rem;">
                Welcome to PhoneStore, your trusted destination for the latest smartphones and mobile devices. 
                We offer a wide selection of premium phones from top brands including iPhone, Samsung, and Honor.
            </p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 3rem;">
                <div class="stat-card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📱</div>
                    <h3>Wide Selection</h3>
                    <p style="color: var(--text-secondary);">Hundreds of phones from top brands</p>
                </div>
                <div class="stat-card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">💰</div>
                    <h3>Best Prices</h3>
                    <p style="color: var(--text-secondary);">Competitive pricing guaranteed</p>
                </div>
                <div class="stat-card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🚚</div>
                    <h3>Fast Shipping</h3>
                    <p style="color: var(--text-secondary);">Quick and reliable delivery</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

