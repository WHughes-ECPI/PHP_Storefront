<?php
$currentRoute = $_GET['route'] ?? 'Catalog/index';
$baseRoute = explode('/', $currentRoute)[0]; // handles "catalog" OR "catalog/index"
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars('Will Hughes - StoreFront') ?></title>
    <link rel="stylesheet" href="/PHP_Store_Project/Assets/styles.css?v=1">
</head>
<body>
<header class="site-header">
    <div class="container">
        <div class="brand">
            <div class="brand-title"><h2><?= htmlspecialchars('Will Hughes - StoreFront') ?></h2></div>
        </div>
        <nav class="nav">
            <?php if ($baseRoute !== 'catalog'): ?>
                <a href="index.php?route=catalog">Catalog</a>
            <?php else: ?>
                <strong>Catalog</strong>
            <?php endif; ?>

            <?php if ($baseRoute !== 'cart'): ?>
                <a href="index.php?route=cart">
                    Cart (<?= $cartCount ?>)
                </a>
            <?php else: ?>
                <strong>Cart</strong>
            <?php endif; ?>

            <?php if ($baseRoute !== 'checkout'): ?>
                <a href="index.php?route=checkout">Checkout</a>
            <?php else: ?>
                <strong>Checkout</strong>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">