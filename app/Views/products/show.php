<?php
    $icons = ['keyboard.jpg'=>'⌨️','hub.jpg'=>'🔌','headphones.jpg'=>'🎧','stand.jpg'=>'💻','speaker.jpg'=>'🔊'];
    $icon = $icons[$product['image']] ?? '📦';
?>

<div class="breadcrumb">
    <a href="/">Home</a> › <a href="/products">Products</a> › <?= htmlspecialchars($product['name']) ?>
</div>

<div class="product-detail">
    <div class="product-detail-image"><?= $icon ?></div>

    <div class="product-detail-info">
        <div class="product-detail-category"><?= htmlspecialchars($product['category_name']) ?></div>
        <h1 class="product-detail-name"><?= htmlspecialchars($product['name']) ?></h1>
        <div class="product-detail-price">$<?= number_format($product['price'], 2) ?></div>
        <p class="product-detail-desc"><?= htmlspecialchars($product['description']) ?></p>

        <div class="quantity-selector">
            <button onclick="changeQty(-1)">−</button>
            <span id="qty">1</span>
            <button onclick="changeQty(1)">+</button>
        </div>

        <button
            class="btn btn-primary"
            style="max-width:260px;"
            onclick="addToCart(<?= $product['id'] ?>, '<?= htmlspecialchars($product['name']) ?>', document.getElementById('qty').textContent)">
            Add to cart
        </button>
    </div>
</div>

<script>
function changeQty(delta) {
    const el = document.getElementById('qty');
    const current = parseInt(el.textContent);
    const next = current + delta;
    if (next >= 1) el.textContent = next;
}
</script>