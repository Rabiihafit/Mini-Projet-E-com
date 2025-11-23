<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $productId = (int)$_POST['product_id'];
        
        if ($action === 'add') {
            $quantity = (int)$_POST['quantity'];
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = $quantity;
            }
        } elseif ($action === 'update') {
            $quantity = (int)$_POST['quantity'];
            if ($quantity > 0) {
                $_SESSION['cart'][$productId] = $quantity;
            } else {
                unset($_SESSION['cart'][$productId]);
            }
        } elseif ($action === 'remove') {
            unset($_SESSION['cart'][$productId]);
        }
        
        // Redirect to avoid form resubmission
        header("Location: cart.php");
        exit;
    }
}

// Fetch Cart Items
$cartItems = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();

    foreach ($products as $product) {
        $product['quantity'] = $_SESSION['cart'][$product['id']];
        $product['subtotal'] = $product['price'] * $product['quantity'];
        $total += $product['subtotal'];
        $cartItems[] = $product;
    }
}
?>

<h1 class="mb-4">Shopping Cart</h1>

<?php if (empty($cartItems)): ?>
    <div class="alert alert-danger">Your cart is empty. <a href="index.php">Go shopping</a></div>
<?php else: ?>
    <table class="cart-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            <a href="product.php?id=<?php echo $item['id']; ?>" style="font-weight: 500;"><?php echo htmlspecialchars($item['name']); ?></a>
                        </div>
                    </td>
                    <td><?php echo formatPrice($item['price']); ?></td>
                    <td>
                        <form action="cart.php" method="POST" style="display: flex; gap: 0.5rem;">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" style="width: 60px; padding: 0.25rem; border: 1px solid var(--border-color); border-radius: 4px;">
                            <button type="submit" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">Update</button>
                        </form>
                    </td>
                    <td><?php echo formatPrice($item['subtotal']); ?></td>
                    <td>
                        <form action="cart.php" method="POST">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-outline" style="color: var(--danger-color); border-color: var(--danger-color); padding: 0.25rem 0.5rem; font-size: 0.875rem;">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cart-summary">
        <div class="summary-row total">
            <span>Total</span>
            <span><?php echo formatPrice($total); ?></span>
        </div>
        <a href="checkout.php" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 1rem;">Proceed to Checkout</a>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
