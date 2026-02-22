<?php
session_start();
require_once __DIR__ . '/Session/db.php';
require_once __DIR__ . '/Session/cart.php';

cartInit();

// Initialize variables for error messages and success messages
$errors = [];
$message = '';

// Handle cart actions based on form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            if ($action === 'add') {
            $qty = $_POST['qty'] ?? 1;
            if (!is_numeric($qty) || (int)$qty < 1) {
                $errors[] = 'Quantity must be 1 or more.';
            } else {
                cartAdd($productId, (int)$qty);
                $message = 'Added to cart.';
            }
        } elseif ($action === 'update') {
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

require_once __DIR__ . '/Session/header.php';
?>

<h1>Catalog</h1>
<p class="muted">Text-only catalog (no images required). Use the controls to add items to your cart.</p>

<?php if ($message): ?>
    <div class="notice success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if ($errors): ?>
    <div class="notice error">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
                
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Description</th>
            <th class="right">Price</th>
            <th class="right">In Cart</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
    <?php
        // Adjust these keys if your DB columns are named differently
        $pid = (int)$p['product_id'];          // or $p['id']
        $name = $p['name'] ?? '';
        $desc = $p['description'] ?? '';
        $cost = (float)($p['cost'] ?? 0);

        // If your cart stores qty by product id:
        $inCart = $_SESSION['cart'][$pid] ?? 0;

        // Default qty shown in the box:
        $displayQty = ($inCart > 0) ? $inCart : 1;
    ?>
    <tr>
        <td><?= $pid ?></td>
        <td><?= htmlspecialchars($name) ?></td>
        <td><?= htmlspecialchars($desc) ?></td>
        <td class="right">$<?= number_format($cost, 2) ?></td>
        <td class="right"><?= (int)$inCart ?></td>
        <td class="right">
            <form method="post" class="inline-form">
                <input type="hidden" name="product_id" value="<?= $pid ?>">
                <input type="number" name="qty" value="<?= (int)$displayQty ?>" min="0" class="qty-input">

                <button type="submit" name="action" value="add">Add</button>
                <button type="submit" name="action" value="update">Update</button>
                <button type="submit" name="action" value="remove">Remove</button>
            </form>
        </td>
    </tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>

<p><a href="cart.php">View Cart →</a></p>

<?php
require_once __DIR__ . '/Session/footer.php';
?>