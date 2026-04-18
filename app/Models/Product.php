<?php

namespace App\Models;

use App\Core\Model;

class Product extends Model
{
    protected string $table = 'products';

    // Get all products with their category name joined in
    public function allWithCategory(): array
    {
        $stmt = $this->db->query("
            SELECT products.*, categories.name AS category_name
            FROM products
            JOIN categories ON products.category_id = categories.id
            ORDER BY products.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    // Get one product with its category
    public function findWithCategory(int $id): array|false
    {
        $stmt = $this->db->prepare("
            SELECT products.*, categories.name AS category_name
            FROM products
            JOIN categories ON products.category_id = categories.id
            WHERE products.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}