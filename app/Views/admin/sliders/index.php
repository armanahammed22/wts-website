<?php use App\Core\View; ?>
<h2 class="mb-4">Sliders</h2>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white rounded p-4">
            <form action="/admin/sliders" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                <div class="mb-2"><input type="text" name="title" class="form-control" placeholder="Title"></div>
                <div class="mb-2"><input type="text" name="subtitle" class="form-control" placeholder="Subtitle"></div>
                <div class="mb-2"><input type="file" name="image" class="form-control" accept="image/*" required></div>
                <div class="mb-2"><input type="text" name="link" class="form-control" placeholder="Link URL"></div>
                <div class="mb-2"><input type="text" name="button_text" class="form-control" placeholder="Button Text"></div>
                <button type="submit" class="btn btn-accent w-100">Add Slider</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="bg-white rounded p-3">
            <table class="table"><thead><tr><th>Image</th><th>Title</th><th>Link</th><th>Status</th></tr></thead>
            <tbody><?php foreach ($sliders as $s): ?><tr><td><img src="<?= View::escape($s['image']) ?>" width="80" height="40" style="object-fit:cover"></td><td><?= View::escape($s['title']) ?></td><td><?= View::escape($s['link']) ?></td><td><?= $s['status'] ? 'Active' : 'Inactive' ?></td></tr><?php endforeach; ?></tbody></table>
        </div>
    </div>
</div>
