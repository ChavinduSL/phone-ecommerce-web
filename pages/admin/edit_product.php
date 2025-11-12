<?php
$pageTitle = 'Edit Product';
require_once '../../includes/header.php';
require_once '../../config/db.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$conn = getDBConnection();
$message = '';
$messageType = '';
$productId = $_GET['id'] ?? 0;

// Get product data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    header('Location: manage_products.php');
    exit;
}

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
        $stmt = $conn->prepare("UPDATE products SET name = ?, brand = ?, model = ?, description = ?, price = ?, image = ?, stock = ?, rating = ? WHERE id = ?");
        $stmt->bind_param("ssssdsidi", $name, $brand, $model, $description, $price, $image, $stock, $rating, $productId);
        
        if ($stmt->execute()) {
            $message = 'Product updated successfully!';
            $messageType = 'success';
            header('refresh:2;url=manage_products.php');
        } else {
            $message = 'Error updating product!';
            $messageType = 'error';
        }
        $stmt->close();
        
        // Refresh product data
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        $message = 'Please fill in all required fields!';
        $messageType = 'error';
    }
}
?>

<section class="admin-dashboard">
    <div class="container">
        <h2 class="section-title">Edit Product</h2>
        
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
                        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Brand *</label>
                        <select name="brand" required>
                            <option value="">Select Brand</option>
                            <option value="iPhone" <?php echo $product['brand'] === 'iPhone' ? 'selected' : ''; ?>>iPhone</option>
                            <option value="Samsung" <?php echo $product['brand'] === 'Samsung' ? 'selected' : ''; ?>>Samsung</option>
                            <option value="Honor" <?php echo $product['brand'] === 'Honor' ? 'selected' : ''; ?>>Honor</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Model</label>
                        <input type="text" name="model" value="<?php echo htmlspecialchars($product['model']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Price *</label>
                        <input type="number" name="price" step="0.01" min="0" value="<?php echo $product['price']; ?>" required>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" min="0" value="<?php echo $product['stock']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Rating (0-5)</label>
                        <input type="number" name="rating" step="0.1" min="0" max="5" value="<?php echo $product['rating']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Image Filename</label>
                    <input type="text" name="image" value="<?php echo htmlspecialchars($product['image']); ?>" placeholder="e.g., iphone1.png">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Product</button>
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

