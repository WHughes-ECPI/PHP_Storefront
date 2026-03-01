<?php
declare(strict_types=1);

final class CartController extends Controller
{
    public function index(): void
    {
        $productModel = new ProductModel();
        $cartModel = new CartModel();

        $cart = $cartModel->getCart();

        //Build line items with product details for rendering
        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $productId => $quantity) {
            $product = $productModel->getById($productId);
            if (!$product) continue; //skip if product not found (shouldn't happen)

            $line = $quantity * $product['price'];
            $subtotal += $line;

            $items[] = [
                'id' => $productId,
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'line' => $line
            ];
        }

        $this->render('cart/index', [
            'cartItems' => $items,
            'subtotal' => $subtotal,
            'message' => ''
        ]);
    }

    public function update(): void
    {
        $this->requirePost();
        
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        $cartModel = new CartModel();
        $cartModel->updateQty($productId, $quantity);

        $this->redirect('cart');
    }

    public function remove(): void
    {
        $this->requirePost();

        $productId = (int)($_POST['product_id'] ?? 0);

        $cartModel = new CartModel();
        $cartModel->remove($productId);

        $this->redirect('cart');
    }

    public function clear(): void
    {
        $this->requirePost();

        $cartModel = new CartModel();
        $cartModel->clear();

        $this->redirect('cart');
    }
}