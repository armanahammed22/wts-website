<?php use App\Core\View; ?>

<h2 class="mb-4">Dashboard</h2>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $stats['total_orders'] ?></div><div class="stat-label">Total Orders</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $stats['today_orders'] ?></div><div class="stat-label">Today's Orders</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= View::formatPrice($stats['total_revenue']) ?></div><div class="stat-label">Total Revenue</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $stats['total_products'] ?></div><div class="stat-label">Products</div></div></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value"><?= $stats['total_customers'] ?></div><div class="stat-label">Customers</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-danger"><?= $stats['pending_orders'] ?></div><div class="stat-label">Pending Orders</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-warning"><?= $stats['low_stock'] ?></div><div class="stat-label">Low Stock Items</div></div></div>
</div>

<h5 class="mb-3">Recent Orders</h5>
<div class="bg-white rounded p-3">
    <table class="table table-sm">
        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
            <?php foreach ($recentOrders as $order): ?>
            <tr>
                <td><a href="/admin/orders/<?= $order['id'] ?>"><?= View::escape($order['order_number']) ?></a></td>
                <td><?= View::escape($order['shipping_name']) ?></td>
                <td><?= View::formatPrice($order['total']) ?></td>
                <td><span class="badge bg-secondary"><?= View::escape($order['status']) ?></span></td>
                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
