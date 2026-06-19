<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;

class PaymentController extends Controller
{
    public function sslcommerz(): void
    {
        $orderNumber = $this->input('order');
        $orderModel = new Order();
        $order = $orderModel->findByNumber($orderNumber);
        if (!$order) {
            $this->redirect('/');
            return;
        }

        $config = $this->app->config('payment.sslcommerz');
        // SSLCommerz integration - redirect to payment gateway
        $postData = [
            'store_id' => $config['store_id'],
            'store_passwd' => $config['store_password'],
            'total_amount' => $order['total'],
            'currency' => 'BDT',
            'tran_id' => $orderNumber,
            'success_url' => $this->app->config('app.url') . $config['success_url'],
            'fail_url' => $this->app->config('app.url') . $config['fail_url'],
            'cancel_url' => $this->app->config('app.url') . $config['cancel_url'],
            'cus_name' => $order['shipping_name'],
            'cus_email' => $order['guest_email'] ?? 'customer@wtstech.com.bd',
            'cus_phone' => $order['shipping_phone'],
            'cus_add1' => $order['shipping_address'],
            'cus_city' => $order['shipping_city'],
            'product_name' => 'WTS Tech Order',
            'product_category' => 'Ecommerce',
            'shipping_method' => 'Courier',
        ];

        $apiUrl = $config['sandbox']
            ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php'
            : 'https://securepay.sslcommerz.com/gwprocess/v4/api.php';

        $this->view('checkout/payment-redirect', [
            'title' => 'Payment',
            'apiUrl' => $apiUrl,
            'postData' => $postData,
        ]);
    }

    public function sslSuccess(): void
    {
        $orderNumber = $this->input('tran_id');
        $this->db->update('orders', [
            'payment_status' => 'paid',
            'payment_transaction_id' => $this->input('bank_tran_id'),
            'status' => 'confirmed',
        ], 'order_number = ?', [$orderNumber]);
        $this->redirect("/order/confirmation/{$orderNumber}");
    }

    public function sslFail(): void
    {
        $this->flash('error', 'Payment failed. Please try again.');
        $this->redirect('/checkout');
    }

    public function bkash(): void
    {
        $orderNumber = $this->input('order');
        $this->view('checkout/payment-bkash', [
            'title' => 'bKash Payment',
            'orderNumber' => $orderNumber,
        ]);
    }

    public function nagad(): void
    {
        $orderNumber = $this->input('order');
        $this->view('checkout/payment-nagad', [
            'title' => 'Nagad Payment',
            'orderNumber' => $orderNumber,
        ]);
    }
}
