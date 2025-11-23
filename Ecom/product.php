<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// Get product ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product details
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if (!$product) {
        echo "<div class='alert alert-danger'>Product not found.</div>";
        require_once 'includes/footer.php';
        exit;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<div class="product-details" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-top: 2rem;">
    <div class="product-image-large">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; border-radius: var(--radius);">
    </div>
    <div class="product-info-large">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($product['name']); ?></h1>
        <p style="font-size: 2rem; color: var(--primary-color); font-weight: 700; margin-bottom: 2rem;"><?php echo formatPrice($product['price']); ?></p>
        <p style="font-size: 1.125rem; color: var(--text-light); margin-bottom: 2rem; line-height: 1.8;"><?php echo htmlspecialchars($product['description']); ?></p>
        
        <form action="cart.php" method="POST">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 2rem;">
                <label for="quantity" style="font-weight: 600;">Quantity:</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" style="width: 80px; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: var(--radius);">
            </div>
            <button type="submit" class="btn btn-primary" style="font-size: 1.125rem; padding: 1rem 2rem;">Add to Cart</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
