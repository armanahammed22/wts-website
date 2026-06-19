const backendUrl = 'http://localhost:8000';

// Carousel functionality
let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-item');
const indicators = document.querySelectorAll('.indicator');

function showSlide(index) {
    if (slides.length === 0) return;
    
    // Wrap around if index is out of bounds
    currentSlide = (index + slides.length) % slides.length;
    
    // Update slides
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === currentSlide);
    });
    
    // Update indicators
    indicators.forEach((indicator, i) => {
        indicator.classList.toggle('active', i === currentSlide);
    });
}

function changeSlide(direction) {
    showSlide(currentSlide + direction);
    resetAutoRotation();
}

function goToSlide(index) {
    showSlide(index);
    resetAutoRotation();
}

let autoRotationInterval;

function startAutoRotation() {
    autoRotationInterval = setInterval(() => {
        showSlide(currentSlide + 1);
    }, 5000); // Change slide every 5 seconds
}

function resetAutoRotation() {
    clearInterval(autoRotationInterval);
    startAutoRotation();
}

function normalizeImageUrl(url) {
    if (!url) {
        return 'https://via.placeholder.com/400x280?text=Product';
    }
    if (/^https?:\/\//.test(url)) {
        return url;
    }
    return `${backendUrl.replace(/\/+$/, '')}/${url.replace(/^\/+/, '')}`;
}

function createCard(item) {
    const thumbnail = normalizeImageUrl(item.thumbnail);
    const price = Number(item.sale_price || item.price).toLocaleString();
    const originalPrice = item.sale_price ? Number(item.price).toLocaleString() : null;
    const discountBadge = item.sale_price && item.price && Number(item.price) > Number(item.sale_price)
        ? `<span class="badge bg-danger mb-2">Save ৳${Number(item.price - item.sale_price).toLocaleString()}</span>`
        : '';

    return `
        <article class="product-card shadow-sm rounded-3 overflow-hidden bg-white">
            <div class="product-img" style="background-image:url('${escapeHtml(thumbnail)}');"></div>
            <div class="p-3 d-flex flex-column h-100">
                ${discountBadge}
                <h5 class="product-title">${escapeHtml(item.name)}</h5>
                <p class="text-muted small mb-3">${escapeHtml(item.brand_name || 'Trusted tech')}</p>
                <p class="fw-semibold mb-3 price">৳ ${price}</p>
                ${originalPrice ? `<p class="text-muted small text-decoration-line-through mb-3">৳ ${originalPrice}</p>` : ''}
                <div class="mt-auto d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm quick-view-btn flex-fill" data-id="${item.id}">Quick View</button>
                    <a href="/product/${encodeURIComponent(item.slug || item.id)}" class="btn btn-primary btn-sm flex-fill text-center text-white text-decoration-none">View</a>
                </div>
            </div>
        </article>
    `;
}

function createCategoryCard(category) {
    return `
        <div class="category-card-item">
            <div class="category-card p-3 rounded-2 text-center h-100">
                <div class="category-icon mb-2"><i class="bi bi-${escapeHtml(category.icon || 'grid-1x2-fill')}"></i></div>
                <h6 class="mb-0 small">${escapeHtml(category.name)}</h6>
            </div>
        </div>
    `;
}

function escapeHtml(value) {
    return String(value || '').replace(/[&<>"']/g, function (match) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[match];
    });
}

async function fetchSearch(query) {
    if (!query || query.length < 2) {
        return { products: [], categories: [] };
    }

    const response = await fetch(`${backendUrl}/api/search?q=${encodeURIComponent(query)}`);
    if (!response.ok) {
        throw new Error('API request failed');
    }
    return response.json();
}

function renderResults(data) {
    const results = document.getElementById('productGrid');
    if (!data.products.length && !data.categories.length) {
        results.innerHTML = '<div class="empty-state">No matching products or categories found.</div>';
        return;
    }

    const items = [
        ...data.products.map(createCard),
        ...data.categories.map(createCategoryCard)
    ];
    results.innerHTML = items.join('');
    attachQuickView();
}

function showError(message) {
    const results = document.getElementById('productGrid');
    results.innerHTML = `<div class="empty-state">${escapeHtml(message)}</div>`;
}

let quickViewModalInstance;

async function openQuickView(productId) {
    try {
        const response = await fetch(`${backendUrl}/api/product/${encodeURIComponent(productId)}/quick-view`);
        if (!response.ok) {
            throw new Error('Unable to fetch product details.');
        }
        const payload = await response.json();
        const product = payload.product;
        const images = payload.images || [];
        const imageUrl = normalizeImageUrl(product.thumbnail || images[0]?.image_path);
        const price = Number(product.sale_price || product.price).toLocaleString();
        const originalPrice = product.sale_price ? Number(product.price).toLocaleString() : null;

        const body = document.getElementById('quickViewModalBody');
        body.innerHTML = `
            <div class="row gy-4">
                <div class="col-md-6">
                    <div class="quick-view-image" style="background-image:url('${escapeHtml(imageUrl)}');"></div>
                </div>
                <div class="col-md-6">
                    <h3 class="mb-3">${escapeHtml(product.name)}</h3>
                    <p class="text-muted mb-3">${escapeHtml(product.short_description || product.description || '')}</p>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="display-6 fw-bold">৳ ${price}</div>
                        ${originalPrice ? `<div class="text-muted text-decoration-line-through">৳ ${originalPrice}</div>` : ''}
                    </div>
                    <dl class="row quick-view-list mb-4">
                        <dt class="col-sm-4 text-muted">Brand</dt><dd class="col-sm-8">${escapeHtml(product.brand_name || 'N/A')}</dd>
                        <dt class="col-sm-4 text-muted">Category</dt><dd class="col-sm-8">${escapeHtml(product.category_name || 'N/A')}</dd>
                        <dt class="col-sm-4 text-muted">Stock</dt><dd class="col-sm-8">${escapeHtml(product.stock ?? 'N/A')}</dd>
                    </dl>
                    <div class="d-flex gap-2 flex-column flex-sm-row">
                        <button type="button" class="btn btn-primary btn-lg">Add to Cart</button>
                        <button type="button" class="btn btn-outline-secondary btn-lg" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        `;

        const modalEl = document.getElementById('quickViewModal');
        if (!quickViewModalInstance) {
            quickViewModalInstance = new bootstrap.Modal(modalEl);
        }
        quickViewModalInstance.show();
    } catch (error) {
        const body = document.getElementById('quickViewModalBody');
        body.innerHTML = `<div class="alert alert-danger">${escapeHtml(error.message)}</div>`;
    }
}

function attachQuickView() {
    document.querySelectorAll('.quick-view-btn').forEach(btn => {
        btn.addEventListener('click', async (event) => {
            event.preventDefault();
            openQuickView(event.currentTarget.dataset.id);
        });
    });
}

document.addEventListener('DOMContentLoaded', async () => {
    const form = document.getElementById('searchForm');
    const input = document.getElementById('searchInput');

    // Load featured products and categories on page load
    try {
        const productsResponse = await fetch(`${backendUrl}/api/products?limit=10&featured=1`);
        const categoriesResponse = await fetch(`${backendUrl}/api/categories?parent=1`);

        if (productsResponse.ok) {
            const data = await productsResponse.json();
            if (data.products && data.products.length > 0) {
                const productGrid = document.getElementById('productGrid');
                if (productGrid) {
                    productGrid.innerHTML = data.products.map(createCard).join('');
                    attachQuickView();
                }
            }
        }

        if (categoriesResponse.ok) {
            const categoryData = await categoriesResponse.json();
            if (categoryData.categories && categoryData.categories.length > 0) {
                const categoryList = document.querySelector('.category-grid');
                if (categoryList) {
                    categoryList.innerHTML = categoryData.categories.map(createCategoryCard).join('');
                }
            }
        }
    } catch (error) {
        console.log('Could not load featured products or categories:', error);
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const query = input.value.trim();
        try {
            const data = await fetchSearch(query);
            renderResults(data);
        } catch (error) {
            showError('Could not connect to the backend API. Make sure the backend is running at http://localhost:8000.');
        }
    });

    input.addEventListener('keydown', async (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            form.dispatchEvent(new Event('submit'));
        }
    });
});
