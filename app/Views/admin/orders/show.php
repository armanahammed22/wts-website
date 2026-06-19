<?php use App\Core\View; ?>

<h2 class="mb-4">Order #<?= View::escape($order['order_number']) ?></h2>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="bg-white rounded p-4 mb-4">
            <h5>Order Items</h5>
            <table class="table">
                <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= View::escape($item['product_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= View::formatPrice($item['price']) ?></td>
                        <td><?= View::formatPrice($item['total']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="bg-white rounded p-4 mb-4">
            <h5>Customer Info</h5>
            <p><strong><?= View::escape($order['shipping_name']) ?></strong></p>
            <p><?= View::escape($order['shipping_phone']) ?></p>
            <p><?= View::escape($order['shipping_address']) ?></p>
            <p><?= View::escape($order['shipping_city']) ?>, <?= View::escape($order['shipping_district']) ?></p>
        </div>
        <div class="bg-white rounded p-4">
            <h5>Update Status</h5>
            <form action="/admin/orders/status" method="POST">
                <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <select name="status" class="form-select mb-2">
                    <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled'] as $s): ?>
                    <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="tracking_number" class="form-control mb-2" placeholder="Tracking Number" value="<?= View::escape($order['tracking_number'] ?? '') ?>">
                <button type="submit" class="btn btn-accent w-100">Update</button>
            </form>
        </div>
    </div>
</div>
