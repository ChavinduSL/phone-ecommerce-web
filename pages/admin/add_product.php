<?php
$pageTitle = 'Add Product';
require_once '../../includes/header.php';
require_once '../../config/db.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$conn = getDBConnection();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $image = $_POST['image'] ?? 'phone.png';
    $stock = $_POST['stock'] ?? 0;
    $rating = $_POST['rating'] ?? 0;
    
    if (!empty($name) && !empty($brand) && !empty($price)) {
        $stmt = $conn->prepare("INSERT INTO products (name, brand, model, description, price, image, stock, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdsid", $name, $brand, $model, $description, $price, $image, $stock, $rating);
        
        if ($stmt->execute()) {
            $message = 'Product added successfully!';
            $messageType = 'success';
            header('refresh:2;url=manage_products.php');
        } else {
            $message = 'Error adding product!';
            $messageType = 'error';
        }
        $stmt->close();
    } else {
        $message = 'Please fill in all required fields!';
        $messageType = 'error';
    }
}
?>

<section class="admin-dashboard">
    <div class="container">
        <h2 class="section-title">Add New Product</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container" style="max-width: 800px;">
            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Brand *</label>
                        <select name="brand" required>
                            <option value="">Select Brand</option>
                            <option value="iPhone">iPhone</option>
                            <option value="Samsung">Samsung</option>
                            <option value="Honor">Honor</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Model</label>
                        <input type="text" name="model">
                    </div>
                    
                    <div class="form-group">
                        <label>Price *</label>
                        <input type="number" name="price" step="0.01" min="0" required>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" min="0" value="0">
                    </div>
                    
                    <div class="form-group">
                        <label>Rating (0-5)</label>
                        <input type="number" name="rating" step="0.1" min="0" max="5" value="0">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Image Filename</label>
                    <input type="text" name="image" value="phone.png" placeholder="e.g., iphone1.png">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Product</button>
                    <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php
$conn->close();
require_once '../../includes/footer.php';
?>

