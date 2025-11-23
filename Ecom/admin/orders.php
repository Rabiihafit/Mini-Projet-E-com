<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/includes/header.php';

requireAdmin();

// Fetch all orders
$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>

<div class="admin-header">
    <h1>Order Management</h1>
</div>

<div class="card">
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
            <?php foreach ($orders as $order): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 1rem;">#<?php echo $order['id']; ?></td>
                <td style="padding: 1rem;"><?php echo htmlspecialchars($order['username']); ?></td>
                <td style="padding: 1rem;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                <td style="padding: 1rem;">
                    <span style="padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.875rem; 
                        <?php 
                        if ($order['status'] == 'completed') echo 'background: #def7ec; color: #03543f;';
                        elseif ($order['status'] == 'pending') echo 'background: #ebf8ff; color: #2b6cb0;';
                        else echo 'background: #fde8e8; color: #9b1c1c;';
                        ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </td>
                <td style="padding: 1rem;"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                <td style="padding: 1rem;">
                    <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-small">View Details</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
