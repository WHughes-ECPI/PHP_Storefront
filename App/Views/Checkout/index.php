<h1>Checkout</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars((string)$e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (!empty($cartEmpty)): ?>
    <p>Your cart is empty. Add items before checking out.</p>
    <p><a href="index.php?route=catalog">Back to catalog</a></p>
<?php else: ?>
    <p>For this project, checkout will simply place the order and clear your cart.</p>
    <div class="checkout-summary">
        <p><strong>Items in Cart: <?= (int)($itemCount ?? 0) ?></strong></p>
        <p><strong>Subtotal: $<?= number_format((float)($subtotal ?? 0.0), 2) ?></strong></p>
        <p><strong>Tax (<?= (float)($taxRate) ?>%):</strong> $<?= number_format((float)$tax, 2) ?></p>
        <p><strong>Shipping &amp; Handling (<?= (float)($shipRate) ?>%):</strong> $<?= number_format((float)$shipping, 2) ?></p>
        <p><strong>Grand Total: $<?= number_format((float)($total ?? 0.0), 2) ?></strong></p>
        </div>
    <form method="post" action="index.php?route=checkout/submit">
        <button type="submit">Place Order</button>
    </form>

    <p><a href="index.php?route=cart">Back to cart</a></p>
<?php endif; ?>
