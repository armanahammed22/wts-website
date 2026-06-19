<?php

use App\Core\App;

$router = App::getInstance()->router();

// Homepage
$router->get('/', ['HomeController', 'index']);

// Products
$router->get('/product/{slug}', ['ProductController', 'show']);
$router->get('/category/{slug}', ['ProductController', 'category']);
$router->get('/search', ['ProductController', 'search']);
$router->get('/compare', ['ProductController', 'compare']);

// Cart & Wishlist
$router->get('/cart', ['CartController', 'index']);
$router->post('/cart/add', ['CartController', 'add']);
$router->post('/cart/update', ['CartController', 'update']);
$router->post('/cart/remove', ['CartController', 'remove']);
$router->post('/wishlist/add', ['CartController', 'wishlistAdd']);
$router->post('/wishlist/remove', ['CartController', 'wishlistRemove']);
$router->post('/compare/add', ['CartController', 'compareAdd']);

// Checkout (guest checkout supported)
$router->get('/checkout', ['CheckoutController', 'index']);
$router->post('/checkout', ['CheckoutController', 'process']);
$router->get('/order/confirmation/{orderNumber}', ['CheckoutController', 'confirmation']);
$router->get('/order/track', ['CheckoutController', 'track']);
$router->post('/checkout/coupon', ['CheckoutController', 'applyCoupon']);

// Guest checkout allowed - remove auth middleware from checkout GET, allow guest on POST
// Override: checkout index without auth for guest
// Note: We'll handle guest checkout in the controller

// Auth
$router->get('/login', ['AuthController', 'loginForm'], ['GuestMiddleware']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/register', ['AuthController', 'registerForm'], ['GuestMiddleware']);
$router->post('/register', ['AuthController', 'register']);
$router->get('/verify-email/{token}', ['AuthController', 'verifyEmail']);
$router->get('/forgot-password', ['AuthController', 'forgotForm'], ['GuestMiddleware']);
$router->post('/forgot-password', ['AuthController', 'forgot']);
$router->get('/reset-password/{token}', ['AuthController', 'resetForm']);
$router->post('/reset-password', ['AuthController', 'reset']);
$router->get('/logout', ['AuthController', 'logout']);

// Account
$router->get('/account/dashboard', ['AccountController', 'dashboard'], ['AuthMiddleware']);
$router->get('/account/orders', ['AccountController', 'orders'], ['AuthMiddleware']);
$router->get('/account/orders/{orderNumber}', ['AccountController', 'orderDetail'], ['AuthMiddleware']);
$router->get('/account/wishlist', ['AccountController', 'wishlist'], ['AuthMiddleware']);
$router->get('/account/addresses', ['AccountController', 'addresses'], ['AuthMiddleware']);
$router->post('/account/addresses', ['AccountController', 'saveAddress'], ['AuthMiddleware']);
$router->get('/account/profile', ['AccountController', 'profile'], ['AuthMiddleware']);
$router->post('/account/profile', ['AccountController', 'updateProfile'], ['AuthMiddleware']);
$router->get('/account/tickets', ['AccountController', 'tickets'], ['AuthMiddleware']);
$router->post('/account/tickets', ['AccountController', 'createTicket'], ['AuthMiddleware']);

// Blog
$router->get('/blog', ['BlogController', 'index']);
$router->get('/blog/{slug}', ['BlogController', 'show']);

// PC Builder
$router->get('/pc-builder', ['PcBuilderController', 'index']);
$router->post('/pc-builder/save', ['PcBuilderController', 'save']);

// Payment
$router->get('/payment/sslcommerz', ['PaymentController', 'sslcommerz']);
$router->post('/payment/sslcommerz/success', ['PaymentController', 'sslSuccess']);
$router->get('/payment/sslcommerz/fail', ['PaymentController', 'sslFail']);
$router->get('/payment/bkash', ['PaymentController', 'bkash']);
$router->get('/payment/nagad', ['PaymentController', 'nagad']);

// Pages
$router->post('/newsletter/subscribe', ['PageController', 'newsletter']);
$router->get('/sitemap.xml', ['PageController', 'sitemap']);
