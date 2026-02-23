<h1>Cart</h1>

<?php if (empty($cartItems)): ?>
    <p>Your cart is empty.</p>
    <p><a href="index.php?route=catalog">Continue shopping</a></p>
<?php else: ?>

    <table class="cart-table">
        <thead>
            <tr>
                <th style="text-align:left;">Product</th>
                <th style="text-align:right;">Price</th>
                <th style="text-align:center;">Quantity</th>
                <th style="text-align:right;">Price</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cartItems as $item):
                $quantity = (int)($item['quantity'] ?? 0);
                $line = (float)($item['line'] ?? 0.0);
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['name'] ?? '') ?></td>
                    <td style="text-align:right;">$<?= number_format((float)($item['price'] ?? 0.0), 2) ?></td>

                    <td style="text-align:center;">
                        <form method="post" action="index.php?route=cart/update" class="inline-form">
                            <input type="hidden" name="product_id" value="<?= (int)($item['id'] ?? 0) ?>">
                            <input type="number" name="quantity" value="<?= $quantity ?>" min="1" class="qty-input">
                            <button type="submit">Update</button>
                        </form>
                    </td>

                    <td style="text-align:right;">$<?= number_format($line, 2) ?></td>

                    <td style="text-align:center;">
                        <form method="post" action="index.php?route=cart/remove" class="inline-form" onsubmit="return confirm('Remove this item from the cart?');">
                            <input type="hidden" name="product_id" value="<?= (int)($item['id'] ?? 0) ?>">
                            <button type="submit">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cart-summary">
        <p><strong>Total: $<?= number_format((float)($total ?? 0.0), 2) ?></strong></p>

        <div class="cart-actions">
            <a class="btn" href="index.php?route=checkout">Proceed to Checkout</a>

            <form method="post" action="index.php?route=cart/clear" class="inline-form" onsubmit="return confirm('Clear entire cart?');">
                <button type="submit">Clear Cart</button>
            </form>

            <a class="btn" href="index.php?route=catalog">Continue Shopping</a>
        </div>
    </div>

<?php endif; ?>
