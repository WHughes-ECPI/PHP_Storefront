<?php
require_once __DIR__ . '/Session/db.php';
require_once __DIR__ . '/Session/cart.php';

cartInit();

// Get products and index by ID for easy lookup
$products = getAllProducts();
$productsById = [];
foreach ($products as $p) {
    $productsById[(int)$p['product_id']] = $p;
}

// Get cart contents and calculate totals
$cart = cartGet();
$totals = cartTotals($productsById);

require_once __DIR__ . '/Session/header.php';
?>

<h1>Checkout</h1>

<?php if (!$cart): ?>
    <div class="card">
        <p>Your cart is empty. <a href="catalog.php">Back to catalog</a></p>
    </div>
<?php else: ?>

    <div class="card">
        <h2>Order Summary</h2>
        <table class="table">
            <thead>
            <tr>
                <th>Product</th>
                <th class="right">Unit Cost</th>
                <th class="right">Qty</th>
                <th class="right">Line Total</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cart as $pid => $qty):
                $pid = (int)$pid;
                $qty = (int)$qty;
                if (!isset($productsById[$pid])) { continue; }
                $p = $productsById[$pid];
                $line = (float)$p['cost'] * $qty;
            ?>

                <tr>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td class="right">$<?= number_format((float)$p['cost'], 2) ?></td>
                    <td class="right"><?= $qty ?></td>
                    <td class="right">$<?= number_format($line, 2) ?></td> 
                </tr>
            <?php endforeach; ?>
            </tbody>
                
        </table>
    </div>

    <div class="cart-summary">
        <p><span>Subtotal  </span><span>$<?= number_format($totals['subtotal'], 2) ?></span></p>
        <p><span>Tax (<?= (int)(TAX_RATE*100) ?>%)  </span><span>$<?= number_format($totals['tax'], 2) ?></span></p>
        <p><span>Grand Total  </span><span>$<?= number_format($totals['total'], 2) ?></span></p>
    </div>
    
    <div class="card">
        <p><em>Note: This is a demo checkout page. No actual payment processing is implemented.</em></p>
        <p><a href="catalog.php">Continue Shopping →</a></p>
    </div>

<?php endif; ?>

<?php require_once __DIR__ . '/Session/footer.php'; ?>