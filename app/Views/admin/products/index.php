<?php use App\Core\View; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Products</h2>
    <a href="/admin/products/create" class="btn btn-accent">Add Product</a>
</div>
<div class="bg-white rounded p-3">
    <table class="table">
        <thead><tr><th>Image</th><th>Name</th><th>SKU</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($products['items'] as $product): ?>
            <tr>
                <td><img src="<?= View::escape($product['thumbnail'] ?: '/assets/images/placeholder.svg') ?>" width="40" height="40" style="object-fit:contain"></td>
                <td><?= View::escape($product['name']) ?></td>
                <td><?= View::escape($product['sku']) ?></td>
                <td><?= View::formatPrice($product['sale_price'] ?: $product['price']) ?></td>
                <td><?= $product['stock'] ?></td>
                <td><span class="badge bg-<?= $product['status'] ? 'success' : 'secondary' ?>"><?= $product['status'] ? 'Active' : 'Inactive' ?></span></td>
                <td>
                    <a href="/admin/products/<?= $product['id'] ?>/edit" class="btn btn-sm btn-outline-primary">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
