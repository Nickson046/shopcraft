<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($title) ?></h1>

    <?php foreach ($products as $product): ?>
        <div>
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <p><?= htmlspecialchars($product['category_name']) ?></p>
            <p>$<?= number_format($product['price'], 2) ?></p>
            <a href="/products/show?id=<?= $product['id'] ?>">View product →</a>
        </div>
        <hr>
    <?php endforeach; ?>

    <a href="/">← Back home</a>
</body>
</html>