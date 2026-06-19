<?php use App\Core\View; ?>
<h2 class="mb-4">Brands</h2>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white rounded p-4">
            <form action="/admin/brands" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Brand Name" required></div>
                <div class="mb-2"><input type="file" name="logo" class="form-control" accept="image/*"></div>
                <label class="d-block mb-2"><input type="checkbox" name="is_featured" value="1"> Featured</label>
                <button type="submit" class="btn btn-accent w-100">Add Brand</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="bg-white rounded p-3">
            <table class="table"><thead><tr><th>Logo</th><th>Name</th><th>Slug</th></tr></thead>
            <tbody><?php foreach ($brands as $brand): ?><tr><td><?php if ($brand['logo']): ?><img src="<?= View::escape($brand['logo']) ?>" width="40"><?php endif; ?></td><td><?= View::escape($brand['name']) ?></td><td><?= View::escape($brand['slug']) ?></td></tr><?php endforeach; ?></tbody></table>
        </div>
    </div>
</div>
