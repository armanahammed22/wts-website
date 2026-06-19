<?php use App\Core\View; ?>

<section class="section">
    <div class="container">
        <h1 class="section-title mb-4">My Account</h1>
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <a href="/account/dashboard" class="d-block py-2 fw-bold">Dashboard</a>
                    <a href="/account/orders" class="d-block py-2">Orders</a>
                    <a href="/account/wishlist" class="d-block py-2">Wishlist</a>
                    <a href="/account/addresses" class="d-block py-2">Addresses</a>
                    <a href="/account/tickets" class="d-block py-2">Support</a>
                    <a href="/account/profile" class="d-block py-2">Profile</a>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><div class="stat-card"><div class="stat-value"><?= $orderCount ?></div><div class="stat-label">Total Orders</div></div></div>
                </div>
                <h5>Recent Orders</h5>
                <?php if (empty($recentOrders)): ?>
                    <p class="text-muted">No orders yet.</p>
                <?php else: ?>
                <div class="table-responsive bg-white rounded">
                    <table class="table">
                        <thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><a href="/account/orders/<?= View::escape($order['order_number']) ?>"><?= View::escape($order['order_number']) ?></a></td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                <td><?= View::formatPrice($order['total']) ?></td>
                                <td><span class="badge bg-secondary"><?= View::escape($order['status']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
