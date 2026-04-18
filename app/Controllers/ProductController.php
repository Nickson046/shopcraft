<?php

namespace App\Controllers;

use App\Core\Controller;

class ProductController extends Controller
{
    public function index(): void
    {
        // Hardcoded for now — Phase 3 will pull this from the database
        $products = [
            ['id' => 1, 'name' => 'Wireless Headphones', 'price' => 79.99],
            ['id' => 2, 'name' => 'Mechanical Keyboard',  'price' => 129.99],
            ['id' => 3, 'name' => 'USB-C Hub',            'price' => 49.99],
        ];

        $this->render('products/index', [
            'title'    => 'All Products',
            'products' => $products
        ]);
    }

    public function show(): void
    {
        $this->render('products/show', [
            'title' => 'Product Detail'
        ]);
    }
}