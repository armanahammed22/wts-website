<?php

namespace App\Helpers;

class Sms
{
    public static function send(string $phone, string $message): bool
    {
        $apiKey = getenv('SMS_API_KEY');
        if (!$apiKey) {
            return false;
        }
        // Integrate with SMS gateway (e.g., BulkSMS BD)
        return true;
    }

    public static function orderNotification(string $phone, string $orderNumber): bool
    {
        return self::send($phone, "Your order #{$orderNumber} has been confirmed. Thank you for shopping at WTS Tech!");
    }
}
