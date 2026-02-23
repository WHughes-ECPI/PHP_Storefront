<?php
declare(strict_types=1);

final class CatalogController extends Controller
{
    public function index(): void
    {
        $productModel = new ProductModel();
        $cartModel = new CartModel();

        $products = $productModel->getAll();
        $cart = $cartModel->getCart();

        $this->render('catalog/index', [
            'products' => $products,
            'cart' => $cart,
            'errors' => [],
            'message' => ''
            ]);
    }

    public function add(): void
    {
        $this->requirePost();

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        if ($quantity < 1) {
            $quantity = 1;
        }
        
        $productModel = new ProductModel();
        $cartModel = new CartModel();

        $product = $productModel->getById($productId);
        if (!$product) {
            //simple redirect 
            $this->redirect('catalog');
        }

        $cartModel->add($productId, $quantity);
        $this->redirect('catalog');
    }
}