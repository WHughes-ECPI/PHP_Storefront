<h1>Catalog</h1>

<?php if (empty($products)): ?>
    <p>No products available.</p>
<?php else: ?>

<table class="product-table">
    <thead>
        <tr>
            <th style="text-align:left;">Product</th>
            <th style="text-align:left;">Description</th>
            <th class="right">Price</th>
            <th style="text-align:center;">In Cart</th>
            <th style="text-align:center;">Quantity</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($products as $product):
            $pid = $product['id'] ?? 0;
            $inCart = $cart[$pid] ?? 0; 
            ?>
            <tr>
                <td><?= htmlspecialchars($product['name']) ?></td>
                <td><?= htmlspecialchars($product['description'] ?? '') ?></td>
                <td style="text-align:right;">$<?= number_format($product['price'], 2) ?></td>
                <td style="text-align:center;"><?= $inCart > 0 ? $inCart : '' ?></td>

                <td style="text-align:center;">
                    <form method="post" action="index.php?route=catalog/add" class="inline-form">
                        <input type="hidden" name="product_id" value="<?= $pid ?>">
                        <input type="number" name="quantity" value="1" min="1" class="qty-input">
                        <button type="submit">Add to Cart</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>           
    </tbody>
</table>

<?php endif; ?>

