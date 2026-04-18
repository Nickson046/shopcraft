<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($title) ?></h1>
    <ul>
        <?php foreach ($products as $product): ?>
            <li>
                <strong><?= htmlspecialchars($product['name']) ?></strong>
                — $<?= number_format($product['price'], 2) ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <a href="/">← Back home</a>
</body>
</html>