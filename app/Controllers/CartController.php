<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class CartController extends Controller
{
    public function index(): void
    {
        $cart    = $_SESSION['cart'] ?? [];
        $product = new Product();
        $items   = [];
        $total   = 0;

        foreach ($cart as $id => $qty) {
            $p = $product->find($id);
            if ($p) {
                $p['quantity']  = $qty;
                $p['subtotal']  = $p['price'] * $qty;
                $total         += $p['subtotal'];
                $items[]        = $p;
            }
        }

        $this->render('cart/index', [
            'title' => 'Your Cart',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add(): void
    {
        $id  = (int) ($_GET['id']  ?? 0);
        $qty = (int) ($_GET['qty'] ?? 1);

        if ($id > 0) {
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
        }

        header('Content-Type: application/json');
        echo json_encode(['count' => count($_SESSION['cart'])]);
        exit;
    }

    public function remove(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        unset($_SESSION['cart'][$id]);

        header('Location: /cart');
        exit;
    }
}