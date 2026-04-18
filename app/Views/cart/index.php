<h1 class="page-title">Your Cart</h1>

<div class="cart-container">
    <?php if (empty($items)): ?>
        <div class="empty-state">
            <div class="icon">🛒</div>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added anything yet.</p>
            <br>
            <a href="/products" class="btn btn-primary" style="max-width:200px;">Start shopping</a>
        </div>
    <?php else: ?>
        <?php foreach ($items as $item):
            $icons = ['keyboard.jpg'=>'⌨️','hub.jpg'=>'🔌','headphones.jpg'=>'🎧','stand.jpg'=>'💻','speaker.jpg'=>'🔊'];
            $icon  = $icons[$item['image']] ?? '📦';
        ?>
            <div class="cart-item">
                <div class="cart-item-icon"><?= $icon ?></div>
                <div class="cart-item-details">
                    <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                    <div class="cart-item-price">$<?= number_format($item['price'], 2) ?> × <?= $item['quantity'] ?></div>
                </div>
                <div class="cart-item-total">$<?= number_format($item['subtotal'], 2) ?></div>
                <a href="/cart/remove?id=<?= $item['id'] ?>" class="btn btn-danger" style="padding:8px 14px;">✕</a>
            </div>
        <?php endforeach; ?>

        <div class="cart-summary">
            <div class="cart-summary-row">
                <span>Subtotal</span>
                <span>$<?= number_format($total, 2) ?></span>
            </div>
            <div class="cart-summary-row">
                <span>Shipping</span>
                <span>Free</span>
            </div>
            <div class="cart-summary-row total">
                <span>Total</span>
                <span>$<?= number_format($total, 2) ?></span>
            </div>
            <br>
            <button class="btn btn-primary" onclick="showToast('Order placed! (demo)')">
                Checkout →
            </button>
        </div>
    <?php endif; ?>
</div>