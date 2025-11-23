<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Premium Electronics</title>
    <link rel="stylesheet" href="/2eme%20BTS/Ecom/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="/2eme%20BTS/Ecom/index.php" class="logo">TechStore</a>
            <div class="nav-links">
                <a href="/2eme%20BTS/Ecom/index.php">Home</a>
                <?php if (isLoggedIn()): ?>
                    <a href="/2eme%20BTS/Ecom/logout.php">Logout</a>
                <?php else: ?>
                    <a href="/2eme%20BTS/Ecom/login.php">Login</a>
                    <a href="/2eme%20BTS/Ecom/register.php">Register</a>
                <?php endif; ?>
                <a href="/2eme%20BTS/Ecom/cart.php" class="cart-icon">
                    Cart
                    <?php 
                    $count = getCartCount();
                    if ($count > 0): 
                    ?>
                        <span class="cart-badge"><?php echo $count; ?></span>
                    <?php endif; ?>
                </a>
                <?php if (isAdmin()): ?>
                    <a href="/2eme%20BTS/Ecom/admin/index.php" class="btn btn-small" style="margin-left: 1rem;">Admin</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    <main>
