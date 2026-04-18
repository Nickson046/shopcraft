<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'ShopCraft') ?> — ShopCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<header>
    <div class="header-inner">
        <a href="/" class="logo">ShopCraft</a>
        <nav>
            <a href="/" <?= ($_SERVER['REQUEST_URI'] === '/' ? 'class="active"' : '') ?>>Home</a>
            <a href="/products" <?= (str_starts_with($_SERVER['REQUEST_URI'], '/products') ? 'class="active"' : '') ?>>Products</a>
            <a href="/cart" class="cart-icon">
                🛒 <span class="cart-count" id="cart-count">
                    <?= count($_SESSION['cart'] ?? []) ?>
                </span>
            </a>
        </nav>
    </div>
</header>

<main>
    <?= $content ?>
</main>

<div class="toast" id="toast"></div>

<script src="/js/cart.js"></script>
</body>
</html>