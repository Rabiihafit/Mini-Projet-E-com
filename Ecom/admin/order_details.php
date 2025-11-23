<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/includes/header.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit;
}

$order_id = $_GET['id'];

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    echo "<script>window.location.href = 'order_details.php?id=$order_id';</script>";
    exit;
}

// Fetch Order Details
$stmt = $pdo->prepare("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Fetch Order Items
$stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<div class="admin-header">
    <h1>Order #<?php echo $order['id']; ?></h1>
    <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem;">Order Items</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #eee; text-align: left;">
                    <th style="padding: 1rem;">Product</th>
                    <th style="padding: 1rem;">Price</th>
                    <th style="padding: 1rem;">Quantity</th>
                    <th style="padding: 1rem;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 1rem; display: flex; align-items: center; gap: 1rem;">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        <?php echo htmlspecialchars($item['name']); ?>
                    </td>
                    <td style="padding: 1rem;">$<?php echo number_format($item['price'], 2); ?></td>
                    <td style="padding: 1rem;"><?php echo $item['quantity']; ?></td>
                    <td style="padding: 1rem;">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" style="padding: 1rem; text-align: right; font-weight: 700;">Total Amount:</td>
                    <td style="padding: 1rem; font-weight: 700;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem;">Customer & Status</h2>
        
        <div style="margin-bottom: 2rem;">
            <p style="margin-bottom: 0.5rem;"><strong>Name:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
            <p style="margin-bottom: 0.5rem;"><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
            <p><strong>Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></p>
        </div>

        <form method="POST">
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Update Status</label>
                <select name="status" id="status" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Update Status</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
