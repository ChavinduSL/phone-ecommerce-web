<?php
$pageTitle = 'Manage Products';
require_once '../../includes/header.php';
require_once '../../config/db.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle product deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $productId = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    if ($stmt->execute()) {
        $message = 'Product deleted successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error deleting product!';
        $messageType = 'error';
    }
    $stmt->close();
}

// Get all products
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<section class="admin-dashboard">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 class="section-title" style="margin: 0;">Manage Products</h2>
            <a href="add_product.php" class="btn btn-primary">Add New Product</a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($products->num_rows > 0): ?>
                        <?php while($product = $products->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <?php 
                                    $imagePath = '../../assets/images/' . htmlspecialchars($product['image']);
                                    $imageAlt = htmlspecialchars($product['name']);
                                    if (file_exists($imagePath)) {
                                        echo '<img src="' . $imagePath . '" alt="' . $imageAlt . '" style="width: 50px; height: 50px; object-fit: contain; border-radius: 5px;">';
                                    } else {
                                        echo '<div style="width: 50px; height: 50px; background: var(--bg-secondary); border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">📱</div>';
                                    }
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['brand']); ?></td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td><?php echo number_format($product['rating'], 1); ?> ⭐</td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem; margin-right: 0.5rem;">Edit</a>
                                    <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.9rem;" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 2rem;">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 2rem;">
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</section>

<?php
$conn->close();
require_once '../../includes/footer.php';
?>

