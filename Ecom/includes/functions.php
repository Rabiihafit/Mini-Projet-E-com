<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /2eme%20BTS/Ecom/login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: /2eme%20BTS/Ecom/index.php');
        exit;
    }
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Function to get cart count
function getCartCount() {
    if (isset($_SESSION['cart'])) {
        return array_sum($_SESSION['cart']);
    }
    return 0;
}

// Function to format price
function formatPrice($price) {
    return '$' . number_format($price, 2);
}
?>
