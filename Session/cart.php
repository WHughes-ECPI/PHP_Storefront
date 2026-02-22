<?php
//Session based cart helper functions.

function cartInit(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = []; // product_id => qty
    }
}

function cartGet(): array
{
    cartInit();
    return $_SESSION['cart'];
}

function cartGetQty(int $productId): int
{
    $cart = cartGet();
    return isset($cart[$productId]) ? (int)$cart[$productId] : 0;
}

function cartSetQty(int $productId, int $qty): void
{
    cartInit();
    if ($qty <= 0) {
        unset($_SESSION['cart'][$productId]);
    } else {
        $_SESSION['cart'][$productId] = $qty;
    }
}

function cartAdd(int $productId, int $qtyToAdd): void
{
    $current = cartGetQty($productId);
    $newQty = $current + $qtyToAdd;
    cartSetQty($productId, $newQty);
}

function cartRemove(int $productId): void
{
    cartSetQty($productId, 0);
}

function cartTotals(array $productsById): array
{
    // $productsById: product_id => productRow (with cost)
    $cart = cartGet();

    $subtotal = 0.0;
    foreach ($cart as $pid => $qty) {
        if (!isset($productsById[$pid])) {
            continue;
        }
        $subtotal += (float)$productsById[$pid]['cost'] * (int)$qty;
    }

    return [
        'subtotal' => $subtotal,
        'tax' => $subtotal * 0.07, // Example tax rate of 7%
        'total' => $subtotal * 1.07, // Total including tax
    ];
}

function isPositiveInt($value): bool
{
    return is_numeric($value) && (int)$value > 0 && (int)$value == $value;
}

?>