<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$product = null;
$is_editing = false;

if (isset($_GET['id'])) {
    $is_editing = true;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();
    
    if (!$product) {
        header('Location: products.php');
        exit;
    }
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<?php requireAdmin(); ?>

<div class="admin-header">
    <h1><?php echo $is_editing ? 'Edit Product' : 'Add New Product'; ?></h1>
    <a href="products.php" class="btn btn-secondary">Back to List</a>
</div>

<div class="card" style="padding: 2rem; max-width: 800px; margin: 0 auto;">
        <form action="product_actions.php" method="POST">
            <?php if ($is_editing): ?>
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="action" value="update">
            <?php else: ?>
                <input type="hidden" name="action" value="create">
            <?php endif; ?>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Product Name</label>
                <input type="text" id="name" name="name" value="<?php echo $is_editing ? htmlspecialchars($product['name']) : ''; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="description" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Description</label>
                <textarea id="description" name="description" rows="5" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;"><?php echo $is_editing ? htmlspecialchars($product['description']) : ''; ?></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="price" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Price ($)</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $is_editing ? $product['price'] : ''; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label for="image" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Image URL</label>
                <input type="url" id="image" name="image" value="<?php echo $is_editing ? htmlspecialchars($product['image']) : ''; ?>" placeholder="https://example.com/image.jpg" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" style="width: 100%;"><?php echo $is_editing ? 'Update Product' : 'Create Product'; ?></button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
