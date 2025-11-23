<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<?php requireAdmin(); ?>

<div class="admin-header">
    <h1>Product Management</h1>
    <a href="product_form.php" class="btn btn-primary">Add New Product</a>
</div>

<div class="card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #eee; text-align: left;">
                    <th style="padding: 1rem;">ID</th>
                    <th style="padding: 1rem;">Image</th>
                    <th style="padding: 1rem;">Name</th>
                    <th style="padding: 1rem;">Price</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 1rem;">#<?php echo $product['id']; ?></td>
                    <td style="padding: 1rem;">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                    </td>
                    <td style="padding: 1rem; font-weight: 500;"><?php echo htmlspecialchars($product['name']); ?></td>
                    <td style="padding: 1rem;">$<?php echo number_format($product['price'], 2); ?></td>
                    <td style="padding: 1rem;">
                        <a href="product_form.php?id=<?php echo $product['id']; ?>" class="btn btn-small" style="margin-right: 0.5rem;">Edit</a>
                        <a href="product_actions.php?action=delete&id=<?php echo $product['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
