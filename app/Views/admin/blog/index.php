<?php use App\Core\View; ?>
<h2 class="mb-4">Blog Posts</h2>
<div class="bg-white rounded p-3">
    <table class="table"><thead><tr><th>Title</th><th>Status</th><th>Published</th><th>Views</th></tr></thead>
    <tbody><?php foreach ($posts as $post): ?><tr><td><?= View::escape($post['title']) ?></td><td><?= $post['status'] ?></td><td><?= $post['published_at'] ? date('M d, Y', strtotime($post['published_at'])) : '-' ?></td><td><?= $post['view_count'] ?></td></tr><?php endforeach; ?></tbody></table>
</div>
