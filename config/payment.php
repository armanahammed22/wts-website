<?php

return [
    'sslcommerz' => [
        'enabled' => true,
        'store_id' => getenv('SSL_STORE_ID') ?: '',
        'store_password' => getenv('SSL_STORE_PASSWORD') ?: '',
        'sandbox' => getenv('SSL_SANDBOX') === 'true',
        'success_url' => '/payment/sslcommerz/success',
        'fail_url' => '/payment/sslcommerz/fail',
        'cancel_url' => '/payment/sslcommerz/cancel',
    ],
    'bkash' => [
        'enabled' => true,
        'username' => getenv('BKASH_USERNAME') ?: '',
        'password' => getenv('BKASH_PASSWORD') ?: '',
        'app_key' => getenv('BKASH_APP_KEY') ?: '',
        'app_secret' => getenv('BKASH_APP_SECRET') ?: '',
        'sandbox' => getenv('BKASH_SANDBOX') === 'true',
    ],
    'nagad' => [
        'enabled' => true,
        'merchant_id' => getenv('NAGAD_MERCHANT_ID') ?: '',
        'merchant_number' => getenv('NAGAD_MERCHANT_NUMBER') ?: '',
        'public_key' => getenv('NAGAD_PUBLIC_KEY') ?: '',
        'private_key' => getenv('NAGAD_PRIVATE_KEY') ?: '',
        'sandbox' => getenv('NAGAD_SANDBOX') === 'true',
    ],
    'rocket' => [
        'enabled' => true,
        'merchant_number' => getenv('ROCKET_MERCHANT_NUMBER') ?: '',
    ],
    'bank' => [
        'enabled' => true,
        'bank_name' => 'Dutch-Bangla Bank',
        'account_name' => 'WTS Tech Ltd',
        'account_number' => '1234567890',
        'branch' => 'Gulshan Branch',
        'routing_number' => '090260328',
    ],
    'cod' => [
        'enabled' => true,
        'fee' => 0,
    ],
];
