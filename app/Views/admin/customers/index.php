<?php use App\Core\View; ?>
<h2 class="mb-4">Customers</h2>
<div class="bg-white rounded p-3">
    <table class="table"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th></tr></thead>
    <tbody><?php foreach ($customers['items'] as $c): ?><tr><td><?= View::escape($c['name']) ?></td><td><?= View::escape($c['email']) ?></td><td><?= View::escape($c['phone']) ?></td><td><?= date('M d, Y', strtotime($c['created_at'])) ?></td></tr><?php endforeach; ?></tbody></table>
</div>
