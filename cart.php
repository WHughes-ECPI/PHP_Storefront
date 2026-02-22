<?php
// cart.php - Shopping cart page
require_once __DIR__ . '/Session/db.php';
require_once __DIR__ . '/Session/cart.php';

// Initialize the cart session if not already done
cartInit();

// Handle form submissions for updating cart, removing items, or clearing the cart
$errors = [];
$message = '';

// Check if the form was submitted
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'clear') {
        // Clear the entire cart
        $_SESSION['cart'] = [];
        $message = 'Cart cleared.';
    } else {
        // Handle update or remove actions for specific products
        $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

        if ($productId <= 0) {
            $errors[] = 'Invalid product.';
        } else {
            if ($action === 'update') {
                $qty = $_POST['qty'] ?? 0;
                if (!is_numeric($qty) || (int)$qty < 0) {
                    $errors[] = 'Quantity must be 0 or a positive whole number.';
                } else {
                    cartSetQty($productId, (int)$qty);
                    $message = 'Cart updated.';
                }
            } elseif ($action === 'remove') {
                cartRemove($productId);
                $message = 'Removed from cart.';
            } else {
                $errors[] = 'Unknown action.';
            }
        }
    }
}

// Fetch all products to display in the cart
$products = getAllProducts();
$productsById = [];
foreach ($products as $p) {
    $productsById[(int)$p['product_id']] = $p;
}

// Get the current cart contents
$cart = cartGet();

// Include the header template
require_once __DIR__ . '/Session/header.php';
?>

<h1>Shopping Cart</h1>

<?php if ($message): ?>
    <div class="notice success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>


<?php
// Display any errors that occurred during form processing 
if ($errors): 
?>
    <div class="notice error">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Display the cart items -->
<?php if (empty($cart)): ?>
    <p>Your cart is empty.</p> 
    <a href="catalog.php">Back to catalog</a>
<?php else: ?>

    <div class="card">
        <table>
            <!-- Table Header -->
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="right">Price</th>
                    <th class="right">Quantity</th>
                    <th class="right">Total</th>
                    <th class="right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $productId => $qty): 
                    $product = $productsById[$productId] ?? null;
                    if (!$product) continue; // Skip if product not found (shouldn't happen)
                ?>
                    <tr>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td class="right">$<?= number_format($product['cost'], 2) ?></td>
                        <td class="right"><?= (int)$qty ?></td>
                        <td class="right">$<?= number_format($product['cost'] * $qty, 2) ?></td>
                        <td class="right actions">
                            <!-- Form to update quantity -->
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?= (int)$productId ?>">
                                <input type="number" name="qty" value="<?= (int)$qty ?>" min="0">
                                <button type="submit">Update</button>
                            </form>

                            <!-- Form to remove item -->
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?= (int)$productId ?>">
                                <button type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Form to clear the entire cart -->
        <form method="post">
            <input type="hidden" name="action" value="clear">
            <button type="submit">Clear Cart</button>
        </form>

        <!-- Link to continue shopping -->
        <a href="catalog.php">Continue Shopping</a>
    </div>

    <?php
    // Calculate and display cart totals
    $totals = cartTotals($productsById);
    ?>
    <div class="cart-summary">
        <p><span>Subtotal  </span><span>$<?= number_format($totals['subtotal'], 2) ?></span></p>
        <p><span>Tax (<?= (int)(TAX_RATE*100) ?>%)  </span><span>$<?= number_format($totals['tax'], 2) ?></span></p>
        <p><span>Grand Total  </span><span>$<?= number_format($totals['total'], 2) ?></span></p>

        <div class="cart-actions">
            <a href="checkout.php" class="button">Proceed to Checkout</a>
            <form method="post" onsubmit="return confirm('Clear the entire cart?');" style="display:inline-block;">
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="danger">Clear Cart</button>   
            </form>
        </div>
    </div>
<?php endif; ?>
<?php
// Include the footer template
require_once __DIR__ . '/Session/footer.php'; 
?>