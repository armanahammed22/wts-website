<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Helpers\Helper;
use App\Helpers\Mailer;
use App\Helpers\Sms;

class CheckoutController extends Controller
{
    public function index(): void
    {
        $items = Cart::items();
        if (empty($items)) {
            $this->redirect('/cart');
            return;
        }

        $addresses = [];
        if (Auth::check()) {
            $userModel = new \App\Models\User();
            $addresses = $userModel->getAddresses(Auth::id());
        }

        $this->view('checkout/index', [
            'title' => 'Checkout',
            'items' => $items,
            'subtotal' => Cart::subtotal(),
            'user' => Auth::user(),
            'addresses' => $addresses,
            'paymentMethods' => $this->app->config('payment'),
        ]);
    }

    public function process(): void
    {
        $this->requireCsrf();
        $items = Cart::items();
        if (empty($items)) {
            $this->redirect('/cart');
            return;
        }

        $subtotal = Cart::subtotal();
        $district = $this->input('shipping_district', 'Dhaka');
        $shipping = Helper::calculateShipping($subtotal, $district);
        $discount = 0;

        $couponCode = $this->input('coupon_code');
        if ($couponCode) {
            $couponModel = new Coupon();
            $coupon = $couponModel->validate($couponCode, $subtotal);
            if ($coupon) {
                $discount = $coupon['calculated_discount'];
            }
        }

        $total = Cart::total($shipping, $discount);
        $orderNumber = Helper::generateOrderNumber();
        $paymentMethod = $this->input('payment_method', 'cod');

        $orderData = [
            'order_number' => $orderNumber,
            'user_id' => Auth::id(),
            'guest_email' => Auth::check() ? null : $this->input('email'),
            'guest_name' => Auth::check() ? null : $this->input('name'),
            'guest_phone' => Auth::check() ? null : $this->input('phone'),
            'status' => 'pending',
            'payment_status' => in_array($paymentMethod, ['cod', 'bank']) ? 'pending' : 'pending',
            'payment_method' => $paymentMethod,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'discount_amount' => $discount,
            'total' => $total,
            'coupon_code' => $couponCode,
            'shipping_name' => $this->input('shipping_name'),
            'shipping_phone' => $this->input('shipping_phone'),
            'shipping_address' => $this->input('shipping_address'),
            'shipping_city' => $this->input('shipping_city'),
            'shipping_district' => $district,
            'shipping_postal_code' => $this->input('shipping_postal_code'),
            'notes' => $this->input('notes'),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->beginTransaction();
        try {
            $orderId = $this->db->insert('orders', $orderData);

            foreach ($items as $item) {
                $this->db->insert('order_items', [
                    'order_id' => $orderId,
                    'product_id' => $item['product']['id'],
                    'variation_id' => $item['variation']['id'] ?? null,
                    'product_name' => $item['product']['name'],
                    'product_sku' => $item['product']['sku'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['subtotal'],
                ]);
                $this->db->query(
                    'UPDATE products SET stock = stock - ?, sold_count = sold_count + ? WHERE id = ?',
                    [$item['quantity'], $item['quantity'], $item['product']['id']]
                );
            }

            if ($couponCode && $discount > 0) {
                $this->db->query('UPDATE coupons SET used_count = used_count + 1 WHERE code = ?', [strtoupper($couponCode)]);
            }

            $this->db->commit();
            Cart::clear();

            $email = Auth::check() ? Auth::user()['email'] : $this->input('email');
            $phone = $this->input('shipping_phone');
            Mailer::orderConfirmation(array_merge($orderData, ['email' => $email]), $items);
            Sms::orderNotification($phone, $orderNumber);

            if (in_array($paymentMethod, ['sslcommerz', 'bkash', 'nagad', 'rocket'])) {
                $this->redirect("/payment/{$paymentMethod}?order={$orderNumber}");
                return;
            }

            $this->redirect("/order/confirmation/{$orderNumber}");
        } catch (\Exception $e) {
            $this->db->rollBack();
            $this->flash('error', 'Order failed. Please try again.');
            $this->redirect('/checkout');
        }
    }

    public function confirmation(string $orderNumber): void
    {
        $orderModel = new Order();
        $order = $orderModel->findByNumber($orderNumber);
        if (!$order) {
            http_response_code(404);
            $this->view('errors/404', [], 'main');
            return;
        }

        $this->view('checkout/confirmation', [
            'title' => 'Order Confirmed',
            'order' => $order,
            'items' => $orderModel->getItems($order['id']),
        ]);
    }

    public function track(): void
    {
        $orderNumber = $this->input('order_number');
        $order = null;
        if ($orderNumber) {
            $orderModel = new Order();
            $order = $orderModel->findByNumber($orderNumber);
        }

        $this->view('checkout/track', [
            'title' => 'Track Order',
            'order' => $order,
            'orderNumber' => $orderNumber,
        ]);
    }

    public function applyCoupon(): void
    {
        $code = $this->input('code');
        $couponModel = new Coupon();
        $coupon = $couponModel->validate($code, Cart::subtotal());

        if ($coupon) {
            $this->json(['success' => true, 'discount' => $coupon['calculated_discount'], 'code' => $coupon['code']]);
        } else {
            $this->json(['success' => false, 'message' => 'Invalid or expired coupon.'], 400);
        }
    }
}
