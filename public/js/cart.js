function addToCart(productId, productName, qty = 1) {
    fetch(`/cart/add?id=${productId}&qty=${qty}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('cart-count').textContent = data.count;
            showToast(`"${productName}" added to cart!`);
        });
}

function showToast(message) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}