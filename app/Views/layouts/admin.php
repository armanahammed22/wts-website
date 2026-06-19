<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::escape($title ?? 'Admin') ?> | WTS Tech Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body style="background:#f0f2f5">
    <div class="admin-sidebar">
        <div class="px-3 mb-4">
            <a href="/admin" class="logo text-white"><span class="logo-icon"><i class="bi bi-cpu"></i></span> WTS Admin</a>
        </div>
        <nav class="nav flex-column">
            <a href="/admin/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="/admin/products" class="nav-link"><i class="bi bi-box"></i> Products</a>
            <a href="/admin/categories" class="nav-link"><i class="bi bi-folder"></i> Categories</a>
            <a href="/admin/brands" class="nav-link"><i class="bi bi-bookmark"></i> Brands</a>
            <a href="/admin/orders" class="nav-link"><i class="bi bi-cart-check"></i> Orders</a>
            <a href="/admin/customers" class="nav-link"><i class="bi bi-people"></i> Customers</a>
            <a href="/admin/coupons" class="nav-link"><i class="bi bi-tag"></i> Coupons</a>
            <a href="/admin/sliders" class="nav-link"><i class="bi bi-images"></i> Sliders</a>
            <a href="/admin/blog" class="nav-link"><i class="bi bi-journal-text"></i> Blog</a>
            <a href="/admin/tickets" class="nav-link"><i class="bi bi-headset"></i> Tickets</a>
            <a href="/admin/settings" class="nav-link"><i class="bi bi-gear"></i> Settings</a>
            <hr class="border-secondary mx-3">
            <a href="/" class="nav-link"><i class="bi bi-shop"></i> View Store</a>
            <a href="/logout" class="nav-link"><i class="bi bi-box-arrow-left"></i> Logout</a>
        </nav>
    </div>
    <div class="admin-content">
        <?php $flash = \App\Core\App::getInstance()->session()->flash('flash'); ?>
        <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show">
            <?= \App\Core\View::escape($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <?= $content ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
