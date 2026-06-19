<?php
use App\Core\View;
use App\Models\Category;
$categoryModel = new Category();
$menuCategories = $categoryModel->getMenuCategories();
$flash = App::getInstance()->session()->flash('flash');
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::escape($title ?? 'Home') ?> | <?= View::escape($app['name']) ?></title>
    <meta name="description" content="<?= View::escape($meta_description ?? $app['tagline']) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <link rel="icon" href="/assets/images/favicon.ico" type="image/x-icon">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="top-bar-left d-none d-md-flex gap-3">
                    <span><i class="bi bi-telephone"></i> <?= View::escape($app['phone']) ?></span>
                    <span><i class="bi bi-envelope"></i> <?= View::escape($app['support_email']) ?></span>
                </div>
                <div class="top-bar-right d-flex align-items-center gap-3">
                    <a href="/order/track"><i class="bi bi-truck"></i> Track Order</a>
                    <a href="/pc-builder"><i class="bi bi-pc-display"></i> PC Builder</a>
                    <button class="btn-theme-toggle" id="themeToggle" aria-label="Toggle theme">
                        <i class="bi bi-moon-fill"></i>
                    </button>
                    <?php if ($user): ?>
                        <a href="/account/dashboard"><i class="bi bi-person"></i> <?= View::escape($user['name']) ?></a>
                        <?php if (in_array($user['role'], ['admin','super_admin','manager'])): ?>
                            <a href="/admin"><i class="bi bi-speedometer2"></i> Admin</a>
                        <?php endif; ?>
                        <a href="/logout">Logout</a>
                    <?php else: ?>
                        <a href="/login"><i class="bi bi-person"></i> Login</a>
                        <a href="/register">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="main-header sticky-top">
        <div class="container">
            <div class="header-inner">
                <a href="/" class="logo">
                    <span class="logo-icon"><i class="bi bi-cpu"></i></span>
                    <span class="logo-text">WTS<span class="logo-accent">Tech</span></span>
                </a>

                <div class="search-box">
                    <form action="/search" method="GET" class="search-form" id="searchForm">
                        <input type="text" name="q" id="searchInput" placeholder="Search products..." autocomplete="off" value="<?= View::escape($_GET['q'] ?? '') ?>">
                        <button type="submit"><i class="bi bi-search"></i></button>
                    </form>
                    <div class="search-suggestions" id="searchSuggestions"></div>
                </div>

                <div class="header-actions">
                    <a href="/compare" class="header-action" title="Compare">
                        <i class="bi bi-arrow-left-right"></i>
                        <span class="action-label d-none d-lg-inline">Compare</span>
                    </a>
                    <a href="/account/wishlist" class="header-action" title="Wishlist">
                        <i class="bi bi-heart"></i>
                        <span class="badge-count" id="wishlistCount"><?= $wishlist_count ?></span>
                        <span class="action-label d-none d-lg-inline">Wishlist</span>
                    </a>
                    <a href="/cart" class="header-action cart-action" title="Cart">
                        <i class="bi bi-cart3"></i>
                        <span class="badge-count" id="cartCount"><?= $cart_count ?></span>
                        <span class="action-label d-none d-lg-inline">Cart</span>
                    </a>
                </div>

                <button class="mobile-menu-btn d-lg-none" id="mobileMenuBtn" aria-label="Menu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>

        <!-- Navigation with Mega Menu -->
        <nav class="main-nav" id="mainNav">
            <div class="container">
                <ul class="nav-list">
                    <li class="nav-item nav-all-categories">
                        <a href="#" class="nav-link categories-btn">
                            <i class="bi bi-grid-3x3-gap-fill"></i> All Categories
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="mega-menu">
                            <div class="mega-menu-inner">
                                <?php foreach ($menuCategories as $cat): ?>
                                <div class="mega-col">
                                    <a href="/category/<?= View::escape($cat['slug']) ?>" class="mega-title">
                                        <?php if ($cat['icon']): ?><i class="bi bi-<?= View::escape($cat['icon']) ?>"></i><?php endif; ?>
                                        <?= View::escape($cat['name']) ?>
                                    </a>
                                    <?php if (!empty($cat['children'])): ?>
                                    <ul class="mega-sub">
                                        <?php foreach ($cat['children'] as $child): ?>
                                        <li><a href="/category/<?= View::escape($child['slug']) ?>"><?= View::escape($child['name']) ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </li>
                    <?php foreach (array_slice($menuCategories, 0, 7) as $cat): ?>
                    <li class="nav-item">
                        <a href="/category/<?= View::escape($cat['slug']) ?>" class="nav-link"><?= View::escape($cat['name']) ?></a>
                    </li>
                    <?php endforeach; ?>
                    <li class="nav-item"><a href="/pc-builder" class="nav-link nav-highlight">PC Builder</a></li>
                    <li class="nav-item"><a href="/blog" class="nav-link">Blog</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <?php if ($flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show">
            <?= View::escape($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <main><?= $content ?></main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-top">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-brand">
                            <a href="/" class="logo">
                                <span class="logo-icon"><i class="bi bi-cpu"></i></span>
                                <span class="logo-text">WTS<span class="logo-accent">Tech</span></span>
                            </a>
                            <p><?= View::escape($app['tagline']) ?></p>
                            <div class="footer-social">
                                <a href="#"><i class="bi bi-facebook"></i></a>
                                <a href="#"><i class="bi bi-youtube"></i></a>
                                <a href="#"><i class="bi bi-instagram"></i></a>
                                <a href="<?= View::escape($app['messenger']) ?>"><i class="bi bi-messenger"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <h5>About Us</h5>
                        <ul class="footer-links">
                            <li><a href="#">About WTS Tech</a></li>
                            <li><a href="#">Terms & Conditions</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Return Policy</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <h5>Customer Service</h5>
                        <ul class="footer-links">
                            <li><a href="/order/track">Track Order</a></li>
                            <li><a href="/account/tickets">Support</a></li>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Warranty Info</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <h5>Categories</h5>
                        <ul class="footer-links">
                            <?php foreach (array_slice($menuCategories, 0, 5) as $cat): ?>
                            <li><a href="/category/<?= View::escape($cat['slug']) ?>"><?= View::escape($cat['name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h5>Newsletter</h5>
                        <p>Subscribe for latest deals & offers</p>
                        <form action="/newsletter/subscribe" method="POST" class="newsletter-form" id="newsletterForm">
                            <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="Your email" required>
                                <button type="submit" class="btn btn-accent">Subscribe</button>
                            </div>
                        </form>
                        <div class="footer-contact mt-3">
                            <p><i class="bi bi-geo-alt"></i> <?= View::escape($app['address']) ?></p>
                            <p><i class="bi bi-telephone"></i> <?= View::escape($app['phone']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <p>&copy; <?= date('Y') ?> WTS Tech Ltd. All rights reserved.</p>
                    <div class="payment-icons">
                        <span>We Accept:</span>
                        <i class="bi bi-credit-card" title="Card"></i>
                        <span class="payment-badge">bKash</span>
                        <span class="payment-badge">Nagad</span>
                        <span class="payment-badge">COD</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Chat -->
    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $app['whatsapp']) ?>" class="whatsapp-float" target="_blank" title="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/app.js"></script>
    <input type="hidden" id="csrfToken" value="<?= View::escape($csrf_token) ?>">
</body>
</html>
