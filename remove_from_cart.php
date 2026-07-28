<?php
require_once __DIR__ . '/includes/functions.php';

$productId = $_GET['id'] ?? '';
if (isset($_SESSION['cart'][$productId])) {
    unset($_SESSION['cart'][$productId]);
}

header('Location: cart.php');
exit;
