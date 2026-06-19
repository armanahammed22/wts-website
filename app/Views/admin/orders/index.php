<?php use App\Core\View; ?>

<h2 class="mb-4">Orders</h2>
<div class="bg-white rounded p-3">
    <table class="table">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($orders['items'] as $order): ?>
            <tr>
                <td><?= View::escape($order['order_number']) ?></td>
                <td><?= View::escape($order['shipping_name']) ?></td>
                <td><?= View::formatPrice($order['total']) ?></td>
                <td><?= View::escape($order['payment_method']) ?></td>
                <td><span class="badge bg-secondary"><?= View::escape($order['status']) ?></span></td>
                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                <td><a href="/admin/orders/<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">View</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
