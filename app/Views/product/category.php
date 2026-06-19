<?php use App\Core\View; ?>

<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active"><?= View::escape($category['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <h1 class="section-title mb-4"><?= View::escape($category['name']) ?></h1>
        <div class="row g-4">
            <!-- Filters -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <form method="GET" action="/category/<?= View::escape($category['slug']) ?>">
                        <div class="filter-group">
                            <h6>Brand</h6>
                            <?php foreach ($brands as $brand): ?>
                            <label><input type="radio" name="brand" value="<?= $brand['id'] ?>" <?= ($filters['brand'] ?? '') == $brand['id'] ? 'checked' : '' ?>> <?= View::escape($brand['name']) ?></label>
                            <?php endforeach; ?>
                        </div>
                        <div class="filter-group">
                            <h6>Price Range</h6>
                            <div class="d-flex gap-2">
                                <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="<?= View::escape($filters['min_price'] ?? '') ?>">
                                <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="<?= View::escape($filters['max_price'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="filter-group">
                            <label><input type="checkbox" name="in_stock" value="1" <?= !empty($filters['in_stock']) ? 'checked' : '' ?>> In Stock Only</label>
                        </div>
                        <div class="filter-group">
                            <h6>Sort By</h6>
                            <select name="sort" class="form-select form-select-sm">
                                <option value="">Newest</option>
                                <option value="price_asc" <?= ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                                <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                                <option value="rating" <?= ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>Top Rated</option>
                                <option value="popular" <?= ($filters['sort'] ?? '') === 'popular' ? 'selected' : '' ?>>Best Selling</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-accent w-100">Apply Filters</button>
                    </form>
                </div>
            </div>

            <!-- Products -->
            <div class="col-lg-9">
                <p class="text-muted mb-3"><?= $pagination['total'] ?> products found</p>
                <?php if (empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-search display-1 text-muted"></i>
                        <p class="mt-3">No products found in this category.</p>
                    </div>
                <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($products as $product): ?>
                    <div class="col-6 col-md-4">
                        <?php include BASE_PATH . '/app/Views/partials/product-card.php'; ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($pagination['total_pages'] > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&<?= http_build_query(array_filter($filters)) ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
