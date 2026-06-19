<?php use App\Core\View; use App\Helpers\Helper; ?>
<div class="product-card">
    <?php if ($product['sale_price'] && $product['sale_price'] < $product['price']): ?>
        <span class="card-badge">-<?= Helper::discountPercent($product['price'], $product['sale_price']) ?>%</span>
    <?php endif; ?>
    <?php if ($product['is_flash_sale'] ?? false): ?>
        <span class="card-badge" style="top:36px;background:#dc3545">Flash Sale</span>
    <?php endif; ?>
    <div class="card-actions">
        <button class="card-action-btn wishlist-btn" data-product-id="<?= $product['id'] ?>" title="Wishlist">
            <i class="bi bi-heart"></i>
        </button>
        <button class="card-action-btn compare-btn" data-product-id="<?= $product['id'] ?>" title="Compare">
            <i class="bi bi-arrow-left-right"></i>
        </button>
        <a href="/product/<?= View::escape($product['slug']) ?>" class="card-action-btn" title="Quick View">
            <i class="bi bi-eye"></i>
        </a>
    </div>
    <a href="/product/<?= View::escape($product['slug']) ?>" class="card-img">
        <img src="<?= View::escape($product['thumbnail'] ?: '/assets/images/placeholder.svg') ?>" 
             alt="<?= View::escape($product['name']) ?>" loading="lazy">
    </a>
    <div class="card-body">
        <?php if (!empty($product['brand_name'])): ?>
            <div class="card-brand"><?= View::escape($product['brand_name']) ?></div>
        <?php endif; ?>
        <h3 class="card-title">
            <a href="/product/<?= View::escape($product['slug']) ?>"><?= View::escape($product['name']) ?></a>
        </h3>
        <div class="card-price">
            <?php $salePrice = $product['sale_price'] ?: null; ?>
            <span class="price-current"><?= View::formatPrice($salePrice ?: $product['price']) ?></span>
            <?php if ($salePrice && $salePrice < $product['price']): ?>
                <span class="price-original"><?= View::formatPrice($product['price']) ?></span>
            <?php endif; ?>
        </div>
        <?php if ($product['rating_count'] > 0): ?>
            <div class="card-rating">
                <?= Helper::starRating($product['rating_avg']) ?>
                <span class="text-muted">(<?= $product['rating_count'] ?>)</span>
            </div>
        <?php endif; ?>
    </div>
</div>
