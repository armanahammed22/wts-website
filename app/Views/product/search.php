<?php use App\Core\View; ?>

<section class="section">
    <div class="container">
        <h1 class="section-title mb-4">Search Results for "<?= View::escape($query) ?>"</h1>
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <p>No products found matching your search.</p>
            </div>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($products as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
