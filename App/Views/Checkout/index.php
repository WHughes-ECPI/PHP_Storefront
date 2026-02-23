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

    <form method="post" action="index.php?route=checkout/submit">
        <button type="submit">Place Order</button>
    </form>

    <p><a href="index.php?route=cart">Back to cart</a></p>
<?php endif; ?>
