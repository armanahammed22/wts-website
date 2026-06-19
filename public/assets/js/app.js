document.addEventListener('DOMContentLoaded', function() {
    initTheme();
    initSearch();
    initMobileMenu();
    initCartActions();
    initFlashCountdown();
});

function initTheme() {
    const toggle = document.getElementById('themeToggle');
    const html = document.documentElement;
    const saved = localStorage.getItem('theme') || 'light';
    html.setAttribute('data-theme', saved);
    updateThemeIcon(saved);

    if (toggle) {
        toggle.addEventListener('click', () => {
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            updateThemeIcon(next);
        });
    }
}

function updateThemeIcon(theme) {
    const icon = document.querySelector('#themeToggle i');
    if (icon) {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    }
}

function initSearch() {
    const input = document.getElementById('searchInput');
    const suggestions = document.getElementById('searchSuggestions');
    if (!input || !suggestions) return;

    let debounce;
    input.addEventListener('input', function() {
        clearTimeout(debounce);
        const q = this.value.trim();
        if (q.length < 2) {
            suggestions.classList.remove('active');
            return;
        }
        debounce = setTimeout(() => {
            fetch(`/api/search?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    let html = '';
                    data.products.forEach(p => {
                        const img = p.thumbnail || '/assets/images/placeholder.svg';
                        html += `<a href="/product/${p.slug}" class="search-suggestion-item">
                            <img src="${img}" alt="">
                            <div><strong>${p.name}</strong><br><small>৳${Number(p.price).toLocaleString()}</small></div>
                        </a>`;
                    });
                    data.categories.forEach(c => {
                        html += `<a href="/category/${c.slug}" class="search-suggestion-item">
                            <i class="bi bi-folder" style="font-size:1.5rem;color:var(--accent)"></i>
                            <div><strong>${c.name}</strong><br><small>Category</small></div>
                        </a>`;
                    });
                    suggestions.innerHTML = html || '<div class="p-3 text-muted">No results found</div>';
                    suggestions.classList.add('active');
                });
        }, 300);
    });

    document.addEventListener('click', (e) => {
        if (!input.contains(e.target) && !suggestions.contains(e.target)) {
            suggestions.classList.remove('active');
        }
    });
}

function initMobileMenu() {
    const btn = document.getElementById('mobileMenuBtn');
    const nav = document.getElementById('mainNav');
    if (btn && nav) {
        btn.addEventListener('click', () => nav.classList.toggle('active'));
    }
}

function initCartActions() {
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form') || createCartForm(this.dataset);
            submitCartForm(form);
        });
    });

    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const csrf = document.getElementById('csrfToken').value;
            fetch('/wishlist/add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': csrf },
                body: `_csrf=${csrf}&product_id=${productId}&ajax=1`
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    document.getElementById('wishlistCount').textContent = data.wishlist_count;
                    showToast('Added to wishlist!');
                }
            });
        });
    });

    document.querySelectorAll('.compare-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const csrf = document.getElementById('csrfToken').value;
            fetch('/compare/add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': csrf },
                body: `_csrf=${csrf}&product_id=${productId}&ajax=1`
            }).then(r => r.json()).then(data => {
                if (data.success) showToast('Added to compare!');
            });
        });
    });
}

function createCartForm(data) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/cart/add';
    const csrf = document.getElementById('csrfToken').value;
    form.innerHTML = `<input type="hidden" name="_csrf" value="${csrf}">
        <input type="hidden" name="product_id" value="${data.productId}">
        <input type="hidden" name="quantity" value="${data.quantity || 1}">
        <input type="hidden" name="ajax" value="1">`;
    document.body.appendChild(form);
    return form;
}

function submitCartForm(form) {
    const formData = new FormData(form);
    formData.append('ajax', '1');
    fetch('/cart/add', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cartCount').textContent = data.cart_count;
                showToast('Added to cart!');
            }
        });
}

function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'position-fixed bottom-0 start-50 translate-middle-x mb-4 px-4 py-2 bg-dark text-white rounded-pill';
    toast.style.zIndex = '9999';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}

function initFlashCountdown() {
    const el = document.getElementById('flashCountdown');
    if (!el) return;
    const end = new Date(el.dataset.end || Date.now() + 86400000).getTime();

    function update() {
        const now = Date.now();
        const diff = Math.max(0, end - now);
        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        el.querySelector('.hours').textContent = String(h).padStart(2, '0');
        el.querySelector('.minutes').textContent = String(m).padStart(2, '0');
        el.querySelector('.seconds').textContent = String(s).padStart(2, '0');
    }
    update();
    setInterval(update, 1000);
}

function changeProductImage(src, thumb) {
    document.getElementById('mainProductImage').src = src;
    document.querySelectorAll('.product-gallery .thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}

function applyCoupon() {
    const code = document.getElementById('couponCode').value;
    const csrf = document.getElementById('csrfToken').value;
    fetch('/checkout/coupon', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `_csrf=${csrf}&code=${encodeURIComponent(code)}`
    }).then(r => r.json()).then(data => {
        if (data.success) {
            document.getElementById('discountAmount').textContent = '৳' + data.discount.toLocaleString();
            document.getElementById('couponApplied').value = data.code;
            showToast('Coupon applied!');
        } else {
            showToast(data.message || 'Invalid coupon');
        }
    });
}
