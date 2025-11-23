<?php require_once __DIR__ . '/../../includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TechStore</title>
    <link rel="stylesheet" href="/2eme%20BTS/Ecom/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f4f6f8;
        }
        .admin-sidebar {
            width: 250px;
            background-color: #1a1f36;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 1.5rem;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }
        .admin-sidebar .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            margin-bottom: 3rem;
        }
        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .admin-nav a {
            color: #a0aec0;
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            transition: all 0.2s;
            font-weight: 500;
        }
        .admin-nav a:hover, .admin-nav a.active {
            background-color: #2d3748;
            color: white;
        }
        .admin-main {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <aside class="admin-sidebar">
        <a href="/2eme%20BTS/Ecom/admin/index.php" class="logo">TechStore Admin</a>
        <nav class="admin-nav">
            <a href="/2eme%20BTS/Ecom/admin/index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Dashboard</a>
            <a href="/2eme%20BTS/Ecom/admin/products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">Products</a>
            <a href="/2eme%20BTS/Ecom/admin/orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">Orders</a>
            <a href="/2eme%20BTS/Ecom/index.php" style="margin-top: auto;">View Site</a>
            <a href="/2eme%20BTS/Ecom/logout.php">Logout</a>
        </nav>
    </aside>
    <main class="admin-main">
