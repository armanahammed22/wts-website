<?php

namespace App\Helpers;

class Invoice
{
    public static function generate(array $order, array $items): string
    {
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <style>body{font-family:Arial,sans-serif;margin:40px}
        table{width:100%;border-collapse:collapse;margin:20px 0}
        th,td{border:1px solid #ddd;padding:8px;text-align:left}
        th{background:#f5f5f5}.header{text-align:center;margin-bottom:30px}
        .total{text-align:right;font-size:18px;font-weight:bold}</style></head><body>';
        $html .= '<div class="header"><h1>WTS Tech</h1><h2>Invoice</h2>';
        $html .= '<p>Order: ' . htmlspecialchars($order['order_number']) . '</p>';
        $html .= '<p>Date: ' . date('M d, Y', strtotime($order['created_at'])) . '</p></div>';
        $html .= '<p><strong>Bill To:</strong><br>' . htmlspecialchars($order['shipping_name']) . '<br>';
        $html .= htmlspecialchars($order['shipping_address']) . '<br>';
        $html .= htmlspecialchars($order['shipping_phone']) . '</p>';
        $html .= '<table><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr>';
        foreach ($items as $item) {
            $html .= '<tr><td>' . htmlspecialchars($item['product_name']) . '</td>';
            $html .= '<td>' . $item['quantity'] . '</td>';
            $html .= '<td>৳' . number_format($item['price']) . '</td>';
            $html .= '<td>৳' . number_format($item['total']) . '</td></tr>';
        }
        $html .= '</table>';
        $html .= '<div class="total"><p>Subtotal: ৳' . number_format($order['subtotal']) . '</p>';
        $html .= '<p>Shipping: ৳' . number_format($order['shipping_cost']) . '</p>';
        if ($order['discount_amount'] > 0) {
            $html .= '<p>Discount: -৳' . number_format($order['discount_amount']) . '</p>';
        }
        $html .= '<p>Total: ৳' . number_format($order['total']) . '</p></div>';
        $html .= '</body></html>';
        return $html;
    }

    public static function download(array $order, array $items): void
    {
        $html = self::generate($order, $items);
        header('Content-Type: text/html');
        header('Content-Disposition: attachment; filename="invoice-' . $order['order_number'] . '.html"');
        echo $html;
        exit;
    }
}
