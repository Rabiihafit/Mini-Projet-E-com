<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

$success = '';
$error = '';

// Calculate Total
$total = 0;
$ids = implode(',', array_keys($_SESSION['cart']));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll();

foreach ($products as $product) {
    $quantity = $_SESSION['cart'][$product['id']];
    $total += $product['price'] * $quantity;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'completed')");
        $stmt->execute([$_SESSION['user_id'], $total]);
        $orderId = $pdo->lastInsertId();

        // Create Order Items
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($products as $product) {
            $quantity = $_SESSION['cart'][$product['id']];
            $stmt->execute([$orderId, $product['id'], $quantity, $product['price']]);
        }

        $pdo->commit();
        
        // Clear Cart
        unset($_SESSION['cart']);
        $success = "Order placed successfully! Order ID: #" . $orderId;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Error processing order: " . $e->getMessage();
    }
}
?>

<div class="form-container" style="max-width: 600px;">
    <h2 class="text-center mb-4">Checkout</h2>

    <?php if ($success): ?>
        <div class="alert alert-success text-center">
            <?php echo $success; ?>
            <p class="mt-4"><a href="index.php" class="btn btn-primary">Continue Shopping</a></p>
        </div>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="mb-4">
            <h3>Order Summary</h3>
            <table class="cart-table" style="margin-top: 1rem;">
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['name']); ?> x <?php echo $_SESSION['cart'][$product['id']]; ?></td>
                        <td style="text-align: right;"><?php echo formatPrice($product['price'] * $_SESSION['cart'][$product['id']]); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="font-weight: bold; border-top: 2px solid var(--border-color);">
                    <td>Total</td>
                    <td style="text-align: right;"><?php echo formatPrice($total); ?></td>
                </tr>
            </table>
        </div>

        <form action="checkout.php" method="POST">
            <h3 class="mb-4">Shipping Information</h3>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" class="form-control" required>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Payment Details (Simulated)</label>
                <input type="text" class="form-control" placeholder="Card Number" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.125rem; padding: 1rem;">Place Order</button>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
