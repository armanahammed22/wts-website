<?php

return [
    'name' => 'WTS Tech',
    'tagline' => 'Leading Computer, Laptop & Gadget Shop in Bangladesh',
    'url' => getenv('APP_URL') ?: 'http://localhost',
    'timezone' => 'Asia/Dhaka',
    'currency' => 'BDT',
    'currency_symbol' => '৳',
    'locale' => 'en',
    'debug' => getenv('APP_DEBUG') === 'true',
    'version' => '1.0.0',
    'items_per_page' => 24,
    'cache_enabled' => true,
    'cache_ttl' => 3600,
    'session_lifetime' => 7200,
    'upload_max_size' => 5242880,
    'allowed_image_types' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
    'whatsapp' => '+8801700000000',
    'messenger' => 'https://m.me/wtstech',
    'support_email' => 'support@wtstech.com.bd',
    'phone' => '09678-300400',
    'address' => 'Dhaka, Bangladesh',
];
