<?php

namespace App\Helpers;

class Helper
{
    public static function slug(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        return strtolower($text) ?: 'n-a';
    }

    public static function generateSku(string $prefix = 'WTS'): string
    {
        return $prefix . '-' . strtoupper(substr(uniqid(), -8));
    }

    public static function generateOrderNumber(): string
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    public static function discountPercent(float $price, float $salePrice): int
    {
        if ($price <= 0 || $salePrice >= $price) {
            return 0;
        }
        return (int) round((($price - $salePrice) / $price) * 100);
    }

    public static function truncate(string $text, int $length = 100): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length) . '...';
    }

    public static function timeAgo(string $datetime): string
    {
        $time = strtotime($datetime);
        $diff = time() - $time;
        if ($diff < 60) return 'just now';
        if ($diff < 3600) return floor($diff / 60) . ' min ago';
        if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
        if ($diff < 604800) return floor($diff / 86400) . ' days ago';
        return date('M d, Y', $time);
    }

    public static function uploadImage(array $file, string $directory = 'products'): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowed)) {
            return null;
        }
        $filename = uniqid() . '.' . $ext;
        $path = BASE_PATH . "/public/uploads/{$directory}/{$filename}";
        if (move_uploaded_file($file['tmp_name'], $path)) {
            return "/uploads/{$directory}/{$filename}";
        }
        return null;
    }

    public static function sanitize(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map([self::class, 'sanitize'], $value);
        }
        return htmlspecialchars(strip_tags(trim($value ?? '')), ENT_QUOTES, 'UTF-8');
    }

    public static function calculateShipping(float $subtotal, string $district = 'Dhaka'): float
    {
        if ($subtotal >= 5000) {
            return 0;
        }
        return in_array(strtolower($district), ['dhaka', 'gazipur', 'narayanganj']) ? 60 : 120;
    }

    public static function starRating(float $rating): string
    {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            $class = $i <= round($rating) ? 'filled' : '';
            $html .= "<i class=\"bi bi-star-fill {$class}\"></i>";
        }
        return $html;
    }
}
