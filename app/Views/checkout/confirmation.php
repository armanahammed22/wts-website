<?php use App\Core\View; ?>

<section class="section">
    <div class="container text-center py-5">
        <div class="mb-4"><i class="bi bi-check-circle-fill text-success" style="font-size:4rem"></i></div>
        <h1 class="mb-3">Order Confirmed!</h1>
        <p class="lead">Thank you for your order. Your order number is:</p>
        <h2 class="text-accent mb-4" style="color:var(--accent)"><?= View::escape($order['order_number']) ?></h2>
        <p>Total: <strong><?= View::formatPrice($order['total']) ?></strong></p>
        <p class="text-muted">Payment Method: <?= View::escape(ucfirst($order['payment_method'])) ?></p>
        <div class="mt-4">
            <a href="/order/track?order_number=<?= View::escape($order['order_number']) ?>" class="btn btn-accent me-2">Track Order</a>
            <a href="/" class="btn btn-outline-accent">Continue Shopping</a>
        </div>
    </div>
</section>
