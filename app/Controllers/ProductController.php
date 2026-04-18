<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    private Product $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    public function index(): void
    {
        $products = $this->product->allWithCategory();

        $this->render('products/index', [
            'title'    => 'All Products',
            'products' => $products,
        ]);
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->product->findWithCategory($id);

        if (!$product) {
            http_response_code(404);
            echo "<h1>Product not found</h1>";
            return;
        }

        $this->render('products/show', [
            'title'   => $product['name'],
            'product' => $product,
        ]);
    }
}