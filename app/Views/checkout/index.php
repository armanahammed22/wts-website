<?php use App\Core\View; ?>

<section class="section">
    <div class="container">
        <h1 class="section-title mb-4">Checkout</h1>
        <form action="/checkout" method="POST">
            <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
            <input type="hidden" name="coupon_code" id="couponApplied" value="">
            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Shipping Info -->
                    <div class="bg-white rounded p-4 mb-4">
                        <h5 class="mb-3">Shipping Information</h5>
                        <?php if (!$user): ?>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Full Name" required></div>
                            <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                            <div class="col-md-6"><input type="tel" name="phone" class="form-control" placeholder="Phone" required></div>
                        </div>
                        <?php endif; ?>
                        <div class="row g-3">
                            <div class="col-md-6"><input type="text" name="shipping_name" class="form-control" placeholder="Recipient Name" value="<?= View::escape($user['name'] ?? '') ?>" required></div>
                            <div class="col-md-6"><input type="tel" name="shipping_phone" class="form-control" placeholder="Phone" value="<?= View::escape($user['phone'] ?? '') ?>" required></div>
                            <div class="col-12"><textarea name="shipping_address" class="form-control" placeholder="Full Address" rows="2" required></textarea></div>
                            <div class="col-md-4"><input type="text" name="shipping_city" class="form-control" placeholder="City" required></div>
                            <div class="col-md-4">
                                <select name="shipping_district" class="form-select" required>
                                    <option value="">Select District</option>
                                    <?php foreach (['Dhaka','Chattogram','Khulna','Rajshahi','Sylhet','Barishal','Rangpur','Mymensingh','Gazipur','Narayanganj'] as $d): ?>
                                    <option value="<?= $d ?>"><?= $d ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4"><input type="text" name="shipping_postal_code" class="form-control" placeholder="Postal Code"></div>
                            <div class="col-12"><textarea name="notes" class="form-control" placeholder="Order Notes (optional)" rows="2"></textarea></div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded p-4">
                        <h5 class="mb-3">Payment Method</h5>
                        <div class="row g-2">
                            <?php if ($paymentMethods['cod']['enabled']): ?>
                            <div class="col-md-6">
                                <label class="d-flex align-items-center gap-2 p-3 border rounded cursor-pointer">
                                    <input type="radio" name="payment_method" value="cod" checked> Cash on Delivery
                                </label>
                            </div>
                            <?php endif; ?>
                            <?php if ($paymentMethods['sslcommerz']['enabled']): ?>
                            <div class="col-md-6">
                                <label class="d-flex align-items-center gap-2 p-3 border rounded">
                                    <input type="radio" name="payment_method" value="sslcommerz"> Card / Mobile Banking (SSLCommerz)
                                </label>
                            </div>
                            <?php endif; ?>
                            <?php if ($paymentMethods['bkash']['enabled']): ?>
                            <div class="col-md-6">
                                <label class="d-flex align-items-center gap-2 p-3 border rounded">
                                    <input type="radio" name="payment_method" value="bkash"> bKash
                                </label>
                            </div>
                            <?php endif; ?>
                            <?php if ($paymentMethods['nagad']['enabled']): ?>
                            <div class="col-md-6">
                                <label class="d-flex align-items-center gap-2 p-3 border rounded">
                                    <input type="radio" name="payment_method" value="nagad"> Nagad
                                </label>
                            </div>
                            <?php endif; ?>
                            <?php if ($paymentMethods['bank']['enabled']): ?>
                            <div class="col-md-6">
                                <label class="d-flex align-items-center gap-2 p-3 border rounded">
                                    <input type="radio" name="payment_method" value="bank"> Bank Transfer
                                </label>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="checkout-summary">
                        <h5 class="mb-3">Order Summary</h5>
                        <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span><?= View::escape($item['product']['name']) ?> x<?= $item['quantity'] ?></span>
                            <span><?= View::formatPrice($item['subtotal']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="summary-row"><span>Subtotal</span><span><?= View::formatPrice($subtotal) ?></span></div>
                        <div class="summary-row"><span>Discount</span><span id="discountAmount">৳0</span></div>
                        <div class="summary-row"><span>Shipping</span><span>৳60 - ৳120</span></div>
                        <div class="summary-row total"><span>Total</span><span><?= View::formatPrice($subtotal) ?></span></div>

                        <div class="input-group mt-3">
                            <input type="text" id="couponCode" class="form-control" placeholder="Coupon code">
                            <button type="button" class="btn btn-outline-accent" onclick="applyCoupon()">Apply</button>
                        </div>

                        <button type="submit" class="btn btn-accent w-100 mt-3">Place Order</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
