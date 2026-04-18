<h1 class="page-title">All Products</h1>
<p class="page-subtitle"><?= count($products) ?> items available</p>

<input
    type="text"
    id="search"
    class="search-bar"
    placeholder="Search products..."
    onkeyup="filterProducts()"
>

<?php
$categories = array_unique(array_column($products, 'category_name'));
?>

<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:24px;">
    <button class="btn btn-outline" onclick="filterByCategory('')">All</button>
    <?php foreach ($categories as $cat): ?>
        <button class="btn btn-outline" onclick="filterByCategory('<?= htmlspecialchars($cat) ?>')">
            <?= htmlspecialchars($cat) ?>
        </button>
    <?php endforeach; ?>
</div>

<div class="product-grid" id="product-grid">
    <?php foreach ($products as $product): ?>
        <?php
            $icons = ['keyboard.jpg'=>'⌨️','hub.jpg'=>'🔌','headphones.jpg'=>'🎧','stand.jpg'=>'💻','speaker.jpg'=>'🔊'];
            $icon = $icons[$product['image']] ?? '📦';
        ?>
        <div class="product-card" data-name="<?= htmlspecialchars(strtolower($product['name'])) ?>"data-category="<?= htmlspecialchars(strtolower($product['category_name'])) ?>">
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

function filterByCategory(category) {
    document.querySelectorAll('.product-card').forEach(card => {
        const name = card.dataset.name;
        if (!category) {
            card.style.display = 'block';
            return;
        }
        const cardCategory = card.dataset.category;
        card.style.display = (cardCategory === category.toLowerCase()) ? 'block' : 'none';
    });
}
</script>