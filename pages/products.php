<?php
$pageTitle = 'Products';
require_once '../includes/header.php';
require_once '../config/db.php';

$conn = getDBConnection();
$brandFilter = isset($_GET['brand']) ? $_GET['brand'] : 'all';
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = "";

if ($brandFilter !== 'all') {
    $sql .= " AND brand = ?";
    $params[] = $brandFilter;
    $types .= "s";
}

if (!empty($searchTerm)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $searchParam = "%$searchTerm%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "ss";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<section class="products-section">
    <div class="container">
        <h2 class="section-title">All Products</h2>
        
        <!-- Search and Filter Section -->
        <div class="search-filter-section">
            <form method="GET" action="" class="filter-group">
                <div class="search-box">
                    <input type="text" id="searchInput" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                </div>
                <select name="brand" id="brandFilter" class="filter-select">
                    <option value="all" <?php echo $brandFilter === 'all' ? 'selected' : ''; ?>>All Brands</option>
                    <option value="iPhone" <?php echo $brandFilter === 'iPhone' ? 'selected' : ''; ?>>iPhone</option>
                    <option value="Samsung" <?php echo $brandFilter === 'Samsung' ? 'selected' : ''; ?>>Samsung</option>
                    <option value="Honor" <?php echo $brandFilter === 'Honor' ? 'selected' : ''; ?>>Honor</option>
                </select>
                <select id="priceFilter" class="filter-select">
                    <option value="all">All Prices</option>
                    <option value="low">Under $500</option>
                    <option value="medium">$500 - $800</option>
                    <option value="high">Above $800</option>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>
        
        <!-- Products Grid -->
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="products-grid">
                <?php while($product = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php 
                            $imagePath = '../assets/images/' . htmlspecialchars($product['image']);
                            $imageAlt = htmlspecialchars($product['name']);
                            if (file_exists($imagePath)) {
                                echo '<img src="' . $imagePath . '" alt="' . $imageAlt . '">';
                            } else {
                                echo '<div style="font-size: 4rem;">📱</div>';
                            }
                            ?>
                        </div>
                        <div class="product-info">
                            <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                            <div class="product-rating">
                                <span class="stars"><?php echo str_repeat('⭐', floor($product['rating'])); ?></span>
                                <span>(<?php echo number_format($product['rating'], 1); ?>)</span>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo $product['image']; ?>')">
                                    Add to Cart
                                </button>
                                <button class="btn btn-secondary" onclick="openQuickView(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo addslashes($product['brand']); ?>', <?php echo $product['price']; ?>, '<?php echo $product['image']; ?>', '<?php echo addslashes($product['description']); ?>')">
                                    Quick View
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">🔍</div>
                <p>No products found matching your criteria.</p>
                <a href="products.php" class="btn btn-primary mt-2">View All Products</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Quick View Modal -->
<div id="quickViewModal" class="modal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeQuickView()">&times;</button>
        <div id="quickViewContent"></div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
require_once '../includes/footer.php';
?>

