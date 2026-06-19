<?php use App\Core\View; ?>

<h2 class="mb-4"><?= $product ? 'Edit' : 'Add' ?> Product</h2>
<div class="bg-white rounded p-4">
    <form action="<?= $product ? "/admin/products/{$product['id']}" : '/admin/products' ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Product Name</label><input type="text" name="name" class="form-control" value="<?= View::escape($product['name'] ?? '') ?>" required></div>
            <div class="col-md-4"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control" value="<?= View::escape($product['sku'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= View::escape($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Brand</label>
                <select name="brand_id" class="form-select">
                    <option value="">Select Brand</option>
                    <?php foreach ($brands as $brand): ?>
                    <option value="<?= $brand['id'] ?>" <?= ($product['brand_id'] ?? '') == $brand['id'] ? 'selected' : '' ?>><?= View::escape($brand['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Model</label><input type="text" name="model" class="form-control" value="<?= View::escape($product['model'] ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Price (৳)</label><input type="number" name="price" class="form-control" value="<?= $product['price'] ?? '' ?>" required></div>
            <div class="col-md-3"><label class="form-label">Sale Price</label><input type="number" name="sale_price" class="form-control" value="<?= $product['sale_price'] ?? '' ?>"></div>
            <div class="col-md-3"><label class="form-label">Stock</label><input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?? 0 ?>"></div>
            <div class="col-md-3"><label class="form-label">Warranty</label><input type="text" name="warranty" class="form-control" value="<?= View::escape($product['warranty'] ?? '') ?>"></div>
            <div class="col-12"><label class="form-label">Short Description</label><textarea name="short_description" class="form-control" rows="2"><?= View::escape($product['short_description'] ?? '') ?></textarea></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="5"><?= View::escape($product['description'] ?? '') ?></textarea></div>
            <div class="col-md-4"><label class="form-label">Thumbnail</label><input type="file" name="thumbnail" class="form-control" accept="image/*"></div>
            <div class="col-md-8 d-flex align-items-end gap-3">
                <label><input type="checkbox" name="is_featured" value="1" <?= !empty($product['is_featured']) ? 'checked' : '' ?>> Featured</label>
                <label><input type="checkbox" name="is_trending" value="1" <?= !empty($product['is_trending']) ? 'checked' : '' ?>> Trending</label>
                <label><input type="checkbox" name="status" value="1" <?= ($product['status'] ?? 1) ? 'checked' : '' ?>> Active</label>
            </div>
            <div class="col-12"><button type="submit" class="btn btn-accent"><?= $product ? 'Update' : 'Create' ?> Product</button></div>
        </div>
    </form>
</div>
