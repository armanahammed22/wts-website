<?php use App\Core\View; ?>
<h2 class="mb-4">Coupons</h2>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="bg-white rounded p-4">
            <form action="/admin/coupons" method="POST">
                <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                <div class="mb-2"><input type="text" name="code" class="form-control" placeholder="Coupon Code" required></div>
                <div class="mb-2"><select name="type" class="form-select"><option value="fixed">Fixed Amount</option><option value="percentage">Percentage</option></select></div>
                <div class="mb-2"><input type="number" name="value" class="form-control" placeholder="Value" required></div>
                <div class="mb-2"><input type="number" name="min_order_amount" class="form-control" placeholder="Min Order Amount"></div>
                <div class="mb-2"><input type="datetime-local" name="expires_at" class="form-control"></div>
                <button type="submit" class="btn btn-accent w-100">Create Coupon</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="bg-white rounded p-3">
            <table class="table"><thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Used</th><th>Expires</th></tr></thead>
            <tbody><?php foreach ($coupons as $c): ?><tr><td><strong><?= View::escape($c['code']) ?></strong></td><td><?= $c['type'] ?></td><td><?= $c['type'] === 'percentage' ? $c['value'].'%' : View::formatPrice($c['value']) ?></td><td><?= $c['used_count'] ?>/<?= $c['usage_limit'] ?? '∞' ?></td><td><?= $c['expires_at'] ? date('M d, Y', strtotime($c['expires_at'])) : 'Never' ?></td></tr><?php endforeach; ?></tbody></table>
        </div>
    </div>
</div>
