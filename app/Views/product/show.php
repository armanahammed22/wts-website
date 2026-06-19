<?php use App\Core\View; use App\Helpers\Helper; ?>

<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/category/<?= View::escape($product['category_slug']) ?>"><?= View::escape($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active"><?= View::escape($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <!-- Gallery -->
            <div class="col-lg-5">
                <div class="product-gallery">
                    <div class="main-image">
                        <img id="mainProductImage" src="<?= View::escape($product['thumbnail'] ?: '/assets/images/placeholder.svg') ?>" alt="<?= View::escape($product['name']) ?>">
                    </div>
                    <?php if (!empty($images)): ?>
                    <div class="thumb-list">
                        <div class="thumb active" onclick="changeProductImage('<?= View::escape($product['thumbnail']) ?>', this)">
                            <img src="<?= View::escape($product['thumbnail']) ?>" alt="">
                        </div>
                        <?php foreach ($images as $img): ?>
                        <div class="thumb" onclick="changeProductImage('<?= View::escape($img['image_path']) ?>', this)">
                            <img src="<?= View::escape($img['image_path']) ?>" alt="">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-7">
                <div class="product-info">
                    <h1 class="product-title"><?= View::escape($product['name']) ?></h1>
                    <div class="product-meta">
                        Brand: <a href="/search?q=<?= urlencode($product['brand_name']) ?>"><?= View::escape($product['brand_name']) ?></a>
                        | SKU: <?= View::escape($product['sku']) ?>
                        <?php if ($product['model']): ?> | Model: <?= View::escape($product['model']) ?><?php endif; ?>
                    </div>

                    <?php if ($product['rating_count'] > 0): ?>
                    <div class="mb-3">
                        <?= Helper::starRating($product['rating_avg']) ?>
                        <span class="text-muted">(<?= $product['rating_count'] ?> reviews)</span>
                    </div>
                    <?php endif; ?>

                    <div class="product-price-box">
                        <?php $salePrice = $product['sale_price']; ?>
                        <span class="price-current"><?= View::formatPrice($salePrice ?: $product['price']) ?></span>
                        <?php if ($salePrice && $salePrice < $product['price']): ?>
                            <span class="price-original"><?= View::formatPrice($product['price']) ?></span>
                            <span class="price-discount">Save <?= Helper::discountPercent($product['price'], $salePrice) ?>%</span>
                        <?php endif; ?>
                    </div>

                    <p class="stock-status <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                        <?= $product['stock'] > 0 ? "In Stock ({$product['stock']} available)" : 'Out of Stock' ?>
                    </p>

                    <?php if ($product['warranty']): ?>
                    <p><i class="bi bi-shield-check text-success"></i> Warranty: <?= View::escape($product['warranty']) ?></p>
                    <?php endif; ?>

                    <?php if ($product['short_description']): ?>
                    <p class="text-muted"><?= View::escape($product['short_description']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($variations)): ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Variation</label>
                        <select class="form-select" id="variationSelect">
                            <?php foreach ($variations as $v): ?>
                            <option value="<?= $v['id'] ?>" data-price="<?= $v['sale_price'] ?: $v['price'] ?>">
                                <?= View::escape($v['name']) ?> - <?= View::formatPrice($v['sale_price'] ?: $v['price'] ?: $product['price']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex gap-3 align-items-center mb-4">
                        <div class="input-group" style="width:140px">
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('qty').stepDown()">-</button>
                            <input type="number" class="form-control text-center" id="qty" value="1" min="1" max="<?= $product['stock'] ?>">
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('qty').stepUp()">+</button>
                        </div>
                        <form action="/cart/add" method="POST" class="flex-grow-1">
                            <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="quantity" id="cartQty" value="1">
                            <button type="submit" class="btn btn-accent w-100 add-to-cart-btn" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                        <button class="btn btn-outline-accent wishlist-btn" data-product-id="<?= $product['id'] ?>">
                            <i class="bi bi-heart"></i>
                        </button>
                        <button class="btn btn-outline-accent compare-btn" data-product-id="<?= $product['id'] ?>">
                            <i class="bi bi-arrow-left-right"></i>
                        </button>
                    </div>

                    <div class="d-flex gap-4 text-muted small">
                        <span><i class="bi bi-truck"></i> Free shipping over ৳5,000</span>
                        <span><i class="bi bi-arrow-repeat"></i> Easy returns</span>
                        <span><i class="bi bi-shield-check"></i> Genuine product</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="mt-5">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#description">Description</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#specifications">Specifications</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">Reviews (<?= count($reviews) ?>)</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#qa">Q&A</button></li>
            </ul>
            <div class="tab-content p-4 bg-white rounded-bottom border">
                <div class="tab-pane fade show active" id="description">
                    <?= nl2br(View::escape($product['description'] ?? 'No description available.')) ?>
                </div>
                <div class="tab-pane fade" id="specifications">
                    <?php if (!empty($specs)): ?>
                    <table class="spec-table">
                        <?php foreach ($specs as $key => $value): ?>
                        <tr><td><?= View::escape($key) ?></td><td><?= View::escape($value) ?></td></tr>
                        <?php endforeach; ?>
                    </table>
                    <?php else: ?>
                    <p class="text-muted">No specifications available.</p>
                    <?php endif; ?>
                </div>
                <div class="tab-pane fade" id="reviews">
                    <?php foreach ($reviews as $review): ?>
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <strong><?= View::escape($review['user_name']) ?></strong>
                            <small class="text-muted"><?= Helper::timeAgo($review['created_at']) ?></small>
                        </div>
                        <div class="text-warning"><?= Helper::starRating($review['rating']) ?></div>
                        <p><?= View::escape($review['review']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="tab-pane fade" id="qa">
                    <?php foreach ($questions as $q): ?>
                    <div class="border-bottom pb-3 mb-3">
                        <strong>Q: <?= View::escape($q['question']) ?></strong>
                        <small class="text-muted d-block">by <?= View::escape($q['user_name']) ?></small>
                        <?php if ($q['answer']): ?>
                        <p class="mt-2 mb-0"><strong>A:</strong> <?= View::escape($q['answer']) ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related)): ?>
        <div class="mt-5">
            <h3 class="section-title mb-4">Related Products</h3>
            <div class="row g-3">
                <?php foreach ($related as $product): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($frequentlyBought)): ?>
        <div class="mt-5">
            <h3 class="section-title mb-4">Frequently Bought Together</h3>
            <div class="row g-3">
                <?php foreach ($frequentlyBought as $product): ?>
                <div class="col-6 col-md-3">
                    <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
document.getElementById('qty')?.addEventListener('change', function() {
    document.getElementById('cartQty').value = this.value;
});
</script>
