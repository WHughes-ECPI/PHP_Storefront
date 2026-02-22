<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/cart.php';

cartInit();

$current = basename($_SERVER['PHP_SELF']);

function navLink(string $file, string $label, string $current): string
{
    $active = ($file === $current) ? 'active' : '';
    return "<a class=\"nav-link $active\" href=\"$file\">" . htmlspecialchars($label) . "</a>";
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/styles.css">   
</head>
<body>
<header class="site-header">
    <div class="container">
        <div class="brand">
            <div class="brand-title"><?= htmlspecialchars(APP_NAME) ?></div>
            
        </div>
        <nav class="nav">
            <?= navLink('catalog.php', 'Catalog', $current) ?>
            <?= navLink('cart.php', 'Cart', $current) ?>
            <?= navLink('checkout.php', 'Checkout', $current) ?>
        </nav>
    </div>
</header>
<main class="container">