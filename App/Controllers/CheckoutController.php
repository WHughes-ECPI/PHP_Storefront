<?php
declare(strict_types=1);

final class CheckoutController extends Controller
{
    public function index(): void
    {
        $productModel = new ProductModel();
        $cartModel = new CartModel();
        $cart = $cartModel->getCart();

        $itemCount = 0;
        $subtotal = 0.0;

        foreach ($cart as $productId => $quantity) {
            $quantity = (int)$quantity;
            $itemCount += $quantity;

            $product = $productModel->getById((int)$productId);
            if (!$product) {
                continue; // Skip if product not found (should not happen)
            }

            $subtotal += (float)$product['price'] * $quantity;
        }

        $taxRate = 0.05; // Example tax rate of 8%
        $shipRate = 0.10; // Example shipping rate of 10% of subtotal

        $tax = $subtotal * $taxRate;
        $shipping = $subtotal * $shipRate;
        $total = $subtotal + $tax + $shipping;

        

        $this->render('checkout/index', [
            'cartEmpty' => empty($cart),
            'itemCount' => $itemCount,
            'subtotal' => $subtotal,
            'taxRate' => $taxRate * 100,
            'shipRate' => $shipRate * 100,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
            'errors' => [],
            'message' => '',
        ]);
    }

    public function submit(): void
    {
        $this->requirePost();

        $cartModel = new CartModel();
        $cart = $cartModel->getCart();

        if (empty($cart)) {
            $this->render('checkout/index', [
                'cartEmpty' => true,
                'errors' => ['Your cart is empty. Please add items before checking out.'],
                'message' => ''
            ]);
            return;
        }
        //Location for payment processing and order saving logic
        //For this project, it will clear the cart and show a success message

        $cartModel->clear();

        $this->render('checkout/success', [
            'message' => 'Your order has been placed successfully!',
            'errors' => []
        ]);
    }
    
}