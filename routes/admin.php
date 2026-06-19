<?php

use App\Core\App;

$router = App::getInstance()->router();
$admin = ['AdminMiddleware'];

$router->get('/admin', ['Admin\DashboardController', 'index'], $admin);
$router->get('/admin/dashboard', ['Admin\DashboardController', 'index'], $admin);

// Products
$router->get('/admin/products', ['Admin\ProductAdminController', 'index'], $admin);
$router->get('/admin/products/create', ['Admin\ProductAdminController', 'create'], $admin);
$router->post('/admin/products', ['Admin\ProductAdminController', 'store'], $admin);
$router->get('/admin/products/{id}/edit', ['Admin\ProductAdminController', 'edit'], $admin);
$router->post('/admin/products/{id}', ['Admin\ProductAdminController', 'update'], $admin);
$router->post('/admin/products/{id}/delete', ['Admin\ProductAdminController', 'delete'], $admin);

// Orders
$router->get('/admin/orders', ['Admin\OrderAdminController', 'index'], $admin);
$router->get('/admin/orders/{id}', ['Admin\OrderAdminController', 'show'], $admin);
$router->post('/admin/orders/status', ['Admin\OrderAdminController', 'updateStatus'], $admin);

// Categories
$router->get('/admin/categories', ['Admin\CategoryAdminController', 'index'], $admin);
$router->post('/admin/categories', ['Admin\CategoryAdminController', 'store'], $admin);

// Brands
$router->get('/admin/brands', ['Admin\BrandAdminController', 'index'], $admin);
$router->post('/admin/brands', ['Admin\BrandAdminController', 'store'], $admin);

// Coupons
$router->get('/admin/coupons', ['Admin\CouponAdminController', 'index'], $admin);
$router->post('/admin/coupons', ['Admin\CouponAdminController', 'store'], $admin);

// Sliders
$router->get('/admin/sliders', ['Admin\SliderAdminController', 'index'], $admin);
$router->post('/admin/sliders', ['Admin\SliderAdminController', 'store'], $admin);

// Customers
$router->get('/admin/customers', ['Admin\CustomerAdminController', 'index'], $admin);

// Blog
$router->get('/admin/blog', ['Admin\BlogAdminController', 'index'], $admin);

// Tickets
$router->get('/admin/tickets', ['Admin\TicketAdminController', 'index'], $admin);
$router->post('/admin/tickets/reply', ['Admin\TicketAdminController', 'reply'], $admin);

// Settings
$router->get('/admin/settings', ['Admin\SettingsAdminController', 'index'], $admin);
$router->post('/admin/settings', ['Admin\SettingsAdminController', 'update'], $admin);
