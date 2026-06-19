<?php use App\Core\View; ?>

<!-- Hero Slider -->
<section class="hero-slider">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php foreach ($sliders as $i => $slider): ?>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" <?= $i === 0 ? 'class="active"' : '' ?>></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach ($sliders as $i => $slider): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <img src="<?= View::escape($slider['image']) ?>" alt="<?= View::escape($slider['title']) ?>">
                <?php if ($slider['title']): ?>
                <div class="carousel-caption">
                    <h2><?= View::escape($slider['title']) ?></h2>
                    <?php if ($slider['subtitle']): ?><p><?= View::escape($slider['subtitle']) ?></p><?php endif; ?>
                    <?php if ($slider['link']): ?>
                    <a href="<?= View::escape($slider['link']) ?>" class="btn btn-accent mt-2">
                        <?= View::escape($slider['button_text'] ?: 'Shop Now') ?>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Featured Categories -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Categories</h2>
            <a href="/search" class="view-all">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            <?php foreach ($featuredCategories as $cat): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <a href="/category/<?= View::escape($cat['slug']) ?>" class="category-card">
                    <div class="cat-icon"><i class="bi bi-<?= View::escape($cat['icon'] ?: 'box') ?>"></i></div>
                    <div class="cat-name"><?= View::escape($cat['name']) ?></div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Flash Sale -->
<?php if (!empty($flashSale)): ?>
<section class="flash-sale-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Flash Sale</h2>
            <div class="countdown" id="flashCountdown" data-end="<?= date('Y-m-d\TH:i:s', strtotime('+1 day')) ?>">
                <div class="countdown-item"><span class="num hours">00</span><span class="label">Hours</span></div>
                <span>:</span>
                <div class="countdown-item"><span class="num minutes">00</span><span class="label">Min</span></div>
                <span>:</span>
                <div class="countdown-item"><span class="num seconds">00</span><span class="label">Sec</span></div>
            </div>
        </div>
        <div class="row g-3">
            <?php foreach ($flashSale as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Featured Products -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <a href="/search" class="view-all">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Category Product Sections -->
<?php foreach ($categoryProducts as $slug => $data): ?>
<section class="section bg-white">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?= View::escape($data['category']['name']) ?></h2>
            <a href="/category/<?= View::escape($data['category']['slug']) ?>" class="view-all">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3">
            <?php foreach ($data['products'] as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endforeach; ?>

<!-- Trending Products -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Trending Products</h2>
        </div>
        <div class="row g-3">
            <?php foreach ($trending as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Best Sellers -->
<section class="section bg-white">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Best Sellers</h2>
        </div>
        <div class="row g-3">
            <?php foreach ($bestsellers as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Top Brands -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Top Brands</h2>
        </div>
        <div class="brand-slider">
            <?php foreach ($topBrands as $brand): ?>
            <a href="/search?q=<?= urlencode($brand['name']) ?>" class="brand-item">
                <?php if ($brand['logo']): ?>
                    <img src="<?= View::escape($brand['logo']) ?>" alt="<?= View::escape($brand['name']) ?>">
                <?php else: ?>
                    <span><?= View::escape($brand['name']) ?></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Customer Reviews -->
<?php if (!empty($reviews)): ?>
<section class="section bg-white">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Customer Reviews</h2>
        </div>
        <div class="row g-3">
            <?php foreach ($reviews as $review): ?>
            <div class="col-md-4">
                <div class="review-card">
                    <div class="review-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star-fill <?= $i <= $review['rating'] ? '' : 'text-muted' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="review-text">"<?= View::escape($review['review']) ?>"</p>
                    <div class="review-author"><?= View::escape($review['user_name']) ?></div>
                    <div class="review-product">
                        <a href="/product/<?= View::escape($review['product_slug']) ?>"><?= View::escape($review['product_name']) ?></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Latest Blog Posts -->
<?php if (!empty($blogPosts)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Latest Blog Posts</h2>
            <a href="/blog" class="view-all">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            <?php foreach ($blogPosts as $post): ?>
            <div class="col-md-4">
                <div class="blog-card">
                    <div class="blog-img">
                        <img src="<?= View::escape($post['featured_image'] ?: '/assets/images/blog-placeholder.jpg') ?>" alt="">
                    </div>
                    <div class="blog-body">
                        <div class="blog-date"><?= date('M d, Y', strtotime($post['published_at'])) ?></div>
                        <h3 class="blog-title"><a href="/blog/<?= View::escape($post['slug']) ?>"><?= View::escape($post['title']) ?></a></h3>
                        <p class="text-muted small"><?= View::escape(substr($post['excerpt'] ?? '', 0, 120)) ?>...</p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
