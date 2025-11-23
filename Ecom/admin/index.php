<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/includes/header.php';

requireAdmin();

// Get Stats
$stats = [
    'products' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'orders' => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'revenue' => $pdo->query("SELECT SUM(total_amount) FROM orders")->fetchColumn() ?: 0
];

// Get Recent Orders
$recent_orders = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
?>

<div class="admin-header">
    <h1>Dashboard</h1>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="stat-card">
        <h3 style="color: #718096; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Total Revenue</h3>
        <p style="font-size: 1.5rem; font-weight: 700; color: #2d3748;">$<?php echo number_format($stats['revenue'], 2); ?></p>
    </div>
    <div class="stat-card">
        <h3 style="color: #718096; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Total Orders</h3>
        <p style="font-size: 1.5rem; font-weight: 700; color: #2d3748;"><?php echo $stats['orders']; ?></p>
    </div>
    <div class="stat-card">
        <h3 style="color: #718096; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Total Products</h3>
        <p style="font-size: 1.5rem; font-weight: 700; color: #2d3748;"><?php echo $stats['products']; ?></p>
    </div>
</div>

<div class="card">
    <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem;">Recent Orders</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid #eee; text-align: left;">
                <th style="padding: 1rem;">Order ID</th>
                <th style="padding: 1rem;">Customer</th>
                <th style="padding: 1rem;">Amount</th>
                <th style="padding: 1rem;">Status</th>
                <th style="padding: 1rem;">Date</th>
                <th style="padding: 1rem;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent_orders as $order): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 1rem;">#<?php echo $order['id']; ?></td>
                <td style="padding: 1rem;"><?php echo htmlspecialchars($order['username']); ?></td>
                <td style="padding: 1rem;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                <td style="padding: 1rem;">
                    <span style="padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.875rem; background: #ebf8ff; color: #2b6cb0;">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </td>
                <td style="padding: 1rem;"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                <td style="padding: 1rem;">
                    <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-small">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($recent_orders)): ?>
                <tr><td colspan="6" style="padding: 1rem; text-align: center;">No orders found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
