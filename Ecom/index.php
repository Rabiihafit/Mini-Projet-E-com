<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// Fetch products
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error fetching products: " . $e->getMessage();
}
?>

<div class="hero">
    <h1>Welcome to TechStore</h1>
    <p>Discover the latest gadgets and electronics at unbeatable prices.</p>
    <a href="#products" class="btn btn-primary">Shop Now</a>
</div>

<h2 id="products" class="mb-4">Featured Products</h2>

<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
            <div class="product-info">
                <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline">View Details</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
