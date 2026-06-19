<?php use App\Core\View; ?>
<h2 class="mb-4">Categories</h2>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white rounded p-4">
            <h5>Add Category</h5>
            <form action="/admin/categories" method="POST">
                <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Category Name" required></div>
                <div class="mb-2"><select name="parent_id" class="form-select"><option value="">No Parent</option><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= View::escape($c['name']) ?></option><?php endforeach; ?></select></div>
                <div class="mb-2"><input type="number" name="sort_order" class="form-control" placeholder="Sort Order" value="0"></div>
                <label class="d-block mb-2"><input type="checkbox" name="is_featured" value="1"> Featured</label>
                <button type="submit" class="btn btn-accent w-100">Add Category</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="bg-white rounded p-3">
            <table class="table"><thead><tr><th>Name</th><th>Parent</th><th>Slug</th><th>Status</th></tr></thead>
            <tbody><?php foreach ($categories as $cat): ?><tr><td><?= View::escape($cat['name']) ?></td><td><?= View::escape($cat['parent_name'] ?? '-') ?></td><td><?= View::escape($cat['slug']) ?></td><td><?= $cat['status'] ? 'Active' : 'Inactive' ?></td></tr><?php endforeach; ?></tbody></table>
        </div>
    </div>
</div>
