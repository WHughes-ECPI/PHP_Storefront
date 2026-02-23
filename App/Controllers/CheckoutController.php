<?php
declare(strict_types=1);

final class CheckoutController extends Controller
{
    public function index(): void
    {
        $cartModel = new CartModel();
        $cart = $cartModel->getCart();

        $this->render('checkout/index', [
            'cartEmpty' => empty($cart),
            'errors' => [],
            'message' => ''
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