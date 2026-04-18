<h1 class="page-title">All Products</h1>
<p class="page-subtitle"><?= count($products) ?> items available</p>

<input
    type="text"
    id="search"
    class="search-bar"
    placeholder="Search products..."
    onkeyup="filterProducts()"
>

<div class="product-grid" id="product-grid">
    <?php foreach ($products as $product): ?>
        <?php
            $icons = ['keyboard.jpg'=>'⌨️','hub.jpg'=>'🔌','headphones.jpg'=>'🎧','stand.jpg'=>'💻','speaker.jpg'=>'🔊'];
            $icon = $icons[$product['image']] ?? '📦';
        ?>
        <div class="product-card" data-name="<?= htmlspecialchars(strtolower($product['name'])) ?>">
            <div class="product-card-image"><?= $icon ?></div>
            <div class="product-card-body">
                <div class="product-category"><?= htmlspecialchars($product['category_name']) ?></div>
                <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
                <a href="/products/show?id=<?= $product['id'] ?>" class="btn btn-outline" style="display:block;text-align:center;margin-bottom:8px;">
                    View details
                </a>
                <button
                    class="btn btn-primary"
                    onclick="addToCart(<?= $product['id'] ?>, '<?= htmlspecialchars($product['name']) ?>')">
                    Add to cart
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
function filterProducts() {
    const query = document.getElementById('search').value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        const name = card.dataset.name;
        card.style.display = name.includes(query) ? 'block' : 'none';
    });
}
</script>