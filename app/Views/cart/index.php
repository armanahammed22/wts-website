<?php use App\Core\View; ?>

<section class="section">
    <div class="container">
        <h1 class="section-title mb-4">Shopping Cart</h1>
        <?php if (empty($items)): ?>
            <div class="text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <p class="mt-3">Your cart is empty.</p>
                <a href="/" class="btn btn-accent">Continue Shopping</a>
            </div>
        <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="table-responsive bg-white rounded p-3">
                    <table class="table cart-table align-middle">
                        <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= View::escape($item['product']['thumbnail'] ?: '/assets/images/placeholder.svg') ?>" alt="">
                                        <div>
                                            <a href="/product/<?= View::escape($item['product']['slug']) ?>"><?= View::escape($item['product']['name']) ?></a>
                                            <?php if ($item['variation']): ?>
                                                <small class="d-block text-muted"><?= View::escape($item['variation']['name']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?= View::formatPrice($item['price']) ?></td>
                                <td>
                                    <form action="/cart/update" method="POST" class="d-flex">
                                        <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                                        <input type="hidden" name="key" value="<?= View::escape($item['key']) ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="form-control form-control-sm" style="width:70px" onchange="this.form.submit()">
                                    </form>
                                </td>
                                <td><?= View::formatPrice($item['subtotal']) ?></td>
                                <td>
                                    <form action="/cart/remove" method="POST">
                                        <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                                        <input type="hidden" name="key" value="<?= View::escape($item['key']) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h5 class="mb-3">Order Summary</h5>
                    <div class="summary-row"><span>Subtotal</span><span><?= View::formatPrice($subtotal) ?></span></div>
                    <div class="summary-row"><span>Shipping</span><span>Calculated at checkout</span></div>
                    <div class="summary-row total"><span>Total</span><span><?= View::formatPrice($subtotal) ?></span></div>
                    <a href="/checkout" class="btn btn-accent w-100 mt-3">Proceed to Checkout</a>
                    <a href="/" class="btn btn-outline-accent w-100 mt-2">Continue Shopping</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
