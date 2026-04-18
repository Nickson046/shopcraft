<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
</head>
<body>
    <a href="/products">← Back to products</a>

    <h1><?= htmlspecialchars($product['name']) ?></h1>
    <p><strong>Category:</strong> <?= htmlspecialchars($product['category_name']) ?></p>
    <p><strong>Price:</strong> $<?= number_format($product['price'], 2) ?></p>
    <p><?= htmlspecialchars($product['description']) ?></p>

    <button onclick="addToCart(<?= $product['id'] ?>)">Add to cart</button>

    <script>
        function addToCart(productId) {
            alert('Product ' + productId + ' added! (cart coming next)');
        }
    </script>
</body>
</html>