<?php
declare(strict_types=1);

final class CartModel
{
    public function __construct()
    {
        if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = []; //[productId => quantity]
        }
    }

    public function getCart(): array
    {
        // Ensure cart is initialized even if the constructor wasn't called (defensive).
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    public function getTotalItems(): int
    {
        $total = 0;
        foreach ($this->getCart() as $quantity) {
            $total += $quantity;
        }
        return $total;
    }

    public function add(int $productId, int $quantity = 1): void
    {
       if ($quantity < 1) $quantity = 1;

       $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;
    }

    public function remove(int $productId): void
    {
        unset($_SESSION['cart'][$productId]);
    }

    public function updateQty(int $productId, int $quantity): void
    {
        if ($quantity < 1) {
            $this->remove($productId);
            return;
        }
        $_SESSION['cart'][$productId] = $quantity;
        
    }

    public function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    public function countItems(): int
    {
        return array_sum($_SESSION['cart']);
    }
}