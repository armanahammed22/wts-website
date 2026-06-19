<?php

namespace App\Helpers;

class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        $from = getenv('MAIL_FROM') ?: 'support@wtstech.com.bd';
        $headers = "From: WTS Tech <{$from}>\r\n";
        $headers .= "Reply-To: {$from}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        return mail($to, $subject, $body, $headers);
    }

    public static function orderConfirmation(array $order, array $items): bool
    {
        $body = "<h2>Order Confirmation - {$order['order_number']}</h2>";
        $body .= "<p>Thank you for your order!</p>";
        $body .= "<table border='1' cellpadding='8'><tr><th>Product</th><th>Qty</th><th>Price</th></tr>";
        foreach ($items as $item) {
            $body .= "<tr><td>{$item['product_name']}</td><td>{$item['quantity']}</td><td>৳{$item['total']}</td></tr>";
        }
        $body .= "</table><p><strong>Total: ৳{$order['total']}</strong></p>";
        return self::send($order['email'], "Order #{$order['order_number']} Confirmed", $body);
    }
}
