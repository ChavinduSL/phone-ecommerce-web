<?php
$pageTitle = 'Contact Us';
require_once '../includes/header.php';
?>

<section class="form-section">
    <div class="container">
        <div class="form-container" style="max-width: 600px;">
            <h2 class="form-title">Contact Us</h2>
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <p style="color: var(--text-secondary); margin-bottom: 1rem;">
                    Have a question? We'd love to hear from you!
                </p>
                <div style="margin-bottom: 1rem;">
                    <strong>Email:</strong> support@phonestore.com
                </div>
                <div style="margin-bottom: 1rem;">
                    <strong>Phone:</strong> +1 (555) 123-4567
                </div>
                <div>
                    <strong>Address:</strong> 123 Tech Street, Digital City, DC 12345
                </div>
            </div>
            
            <form>
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name">
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>
                
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>

