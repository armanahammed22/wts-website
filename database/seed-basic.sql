-- WTS Tech eCommerce Seed Data - Basic (without products)
-- Run after schema.sql

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

USE wts_ecommerce;

-- ============================================================
-- USERS
-- Password: Admin@123 (admin), Customer@123 (customers)
-- ============================================================
INSERT INTO users (id, name, email, phone, password, role, email_verified_at, status, created_at) VALUES
(1, 'WTS Admin', 'admin@wtstech.com.bd', '09678300400', '$2y$10$W1a8R6jdktsZ9RL82cVBNePtXfZCqOMoBJ4DDGlKSzo5p.k02mWDq', 'super_admin', NOW(), 1, NOW()),
(2, 'Rahim Uddin', 'rahim@example.com', '01712345678', '$2y$10$1LXClXmBVpPMuDFNPqLHJ.DlEIYhRZyAdrs137UkxE1VMAQjUYRui', 'customer', NOW(), 1, NOW()),
(3, 'Fatima Akter', 'fatima@example.com', '01823456789', '$2y$10$1LXClXmBVpPMuDFNPqLHJ.DlEIYhRZyAdrs137UkxE1VMAQjUYRui', 'customer', NOW(), 1, NOW()),
(4, 'Karim Hassan', 'karim@example.com', '01934567890', '$2y$10$1LXClXmBVpPMuDFNPqLHJ.DlEIYhRZyAdrs137UkxE1VMAQjUYRui', 'customer', NOW(), 1, NOW()),
(5, 'Nusrat Jahan', 'nusrat@example.com', '01645678901', '$2y$10$1LXClXmBVpPMuDFNPqLHJ.DlEIYhRZyAdrs137UkxE1VMAQjUYRui', 'customer', NOW(), 1, NOW()),
(6, 'Tanvir Ahmed', 'tanvir@example.com', '01556789012', '$2y$10$1LXClXmBVpPMuDFNPqLHJ.DlEIYhRZyAdrs137UkxE1VMAQjUYRui', 'customer', NOW(), 1, NOW());

-- ============================================================
-- BRANDS
-- ============================================================
INSERT INTO brands (id, name, slug, website, description, is_featured, sort_order, status) VALUES
(1, 'ASUS',       'asus',       'https://www.asus.com',       'Laptops, desktop components and gaming peripherals',         1, 1, 1),
(2, 'MSI',        'msi',        'https://www.msi.com',        'Motherboards, GPUs, laptops and gaming gear',                1, 2, 1),
(3, 'Gigabyte',   'gigabyte',   'https://www.gigabyte.com',   'Motherboards, graphics cards and cooling solutions',         1, 3, 1),
(4, 'HP',         'hp',         'https://www.hp.com',         'Laptops, desktops and printers',                             1, 4, 1),
(5, 'Dell',       'dell',       'https://www.dell.com',       'Laptops, desktops and enterprise solutions',                1, 5, 1),
(6, 'Lenovo',     'lenovo',     'https://www.lenovo.com',     'Laptops, desktops and mobile devices',                       1, 6, 1),
(7, 'Intel',      'intel',      'https://www.intel.com',      'Processors for desktop and laptop',                          1, 7, 1),
(8, 'AMD',        'amd',        'https://www.amd.com',        'Processors, graphics cards and APUs',                        1, 8, 1),
(9, 'Samsung',    'samsung',    'https://www.samsung.com',    'SSDs, storage and displays',                                 1, 9, 1),
(10, 'Apple',     'apple',      'https://www.apple.com',      'MacBooks and Apple devices',                                 1, 10, 1),
(11, 'Razer',     'razer',      'https://www.razer.com',      'Gaming mice, keyboards and headsets',                        1, 11, 1),
(12, 'TP-Link',   'tp-link',    'https://www.tp-link.com',    'Routers, switches and networking products',                  1, 12, 1),
(13, 'Corsair',   'corsair',    'https://www.corsair.com',    'RAM, PSU, cases and gaming peripherals',                     1, 13, 1),
(14, 'Logitech',  'logitech',   'https://www.logitech.com',   'Keyboards, mice, webcams and headsets',                      1, 14, 1),
(15, 'Seagate',   'seagate',    'https://www.seagate.com',    'Hard drives and external storage',                           1, 15, 1);

-- ============================================================
-- CATEGORIES (Parent + Subcategories)
-- ============================================================
INSERT INTO categories (id, parent_id, name, slug, icon, description, sort_order, is_featured, show_in_menu, status, meta_title, meta_description) VALUES
(1,  NULL, 'Laptop',           'laptop',           'laptop',           'Gaming, business and ultrabook laptops for every need',           1, 1, 1, 1, 'Buy Laptop in Bangladesh | WTS Tech', 'Shop latest laptops at best price in BD. Gaming, business & ultrabook laptops with warranty.'),
(2,  NULL, 'Desktop',          'desktop',          'desktop',          'Pre-built desktops, all-in-one PCs and workstations',             2, 1, 1, 1, 'Desktop PC Price in Bangladesh | WTS Tech', 'Buy branded desktop computers, AIO PCs and workstations at WTS Tech.'),
(3,  NULL, 'Component',        'component',        'cpu',              'PC components — CPU, motherboard, GPU, RAM and more',             3, 1, 1, 1, 'PC Components Price BD | WTS Tech', 'Processor, motherboard, graphics card, RAM and storage at lowest price in Bangladesh.'),
(4,  NULL, 'Monitor',          'monitor',          'monitor',          'Gaming, business and curved monitors',                            4, 1, 1, 1, 'Monitor Price in Bangladesh | WTS Tech', 'Buy gaming, IPS and curved monitors from top brands at WTS Tech.'),
(5,  NULL, 'Networking',       'networking',       'wifi',             'Routers, switches and network adapters',                          5, 0, 1, 1, 'Networking Products BD | WTS Tech', 'WiFi routers, switches and adapters for home and office networking.'),
(6,  NULL, 'Gaming',           'gaming',           'gamepad',          'Gaming mice, keyboards, headsets and gear',                       6, 1, 1, 1, 'Gaming Gear Bangladesh | WTS Tech', 'Gaming mouse, keyboard, headset and accessories from Razer, Logitech, Corsair.'),
(7,  NULL, 'Mobile & Gadget',  'mobile-gadget',    'smartphone',       'Smartphones, smartwatches and tablets',                           7, 1, 1, 1, 'Mobile & Gadget Price BD | WTS Tech', 'Latest smartphones, smartwatches and tablets at best price in Bangladesh.'),
(8,  NULL, 'Accessories',      'accessories',      'keyboard',         'Keyboards, cables, storage and peripherals',                      8, 0, 1, 1, 'Computer Accessories BD | WTS Tech', 'Keyboard, mouse, cables, webcams and storage devices at WTS Tech.'),
(10, 1, 'Gaming Laptop',      'gaming-laptop',      'gamepad',  'High-performance gaming laptops with dedicated GPU',  1, 0, 1, 1, 'Gaming Laptop Price BD', 'Best gaming laptop deals in Bangladesh with RTX graphics.'),
(11, 1, 'Business Laptop',    'business-laptop',    'briefcase','Reliable laptops for office and professional use',    2, 0, 1, 1, 'Business Laptop Price BD', 'ThinkPad, Latitude and business laptops at WTS Tech.'),
(12, 1, 'Ultrabook',          'ultrabook',          'laptop',   'Thin, light and premium ultrabook laptops',         3, 0, 1, 1, 'Ultrabook Price BD', 'Premium ultrabooks — MacBook, ZenBook and more.'),
(13, 2, 'Pre-built Desktop',  'pre-built-desktop',  'desktop',  'Ready-to-use branded desktop computers',            1, 0, 1, 1, 'Pre-built Desktop PC BD', 'Branded pre-built desktop PCs for home and office.'),
(16, 3, 'Processor (CPU)',    'processor-cpu',      'cpu',      'Intel and AMD desktop processors',                  1, 0, 1, 1, 'CPU Processor Price BD', 'Intel Core and AMD Ryzen processors at lowest price.'),
(17, 3, 'Motherboard',        'motherboard',        'chip',     'Intel and AMD compatible motherboards',             2, 0, 1, 1, 'Motherboard Price BD', 'Gigabyte, MSI and ASUS motherboards for your PC build.'),
(18, 3, 'Graphics Card',      'graphics-card',      'gpu',      'NVIDIA and AMD graphics cards',                     3, 0, 1, 1, 'Graphics Card Price BD', 'RTX and Radeon graphics cards at best price in Bangladesh.'),
(19, 4, 'Gaming Monitor',     'gaming-monitor',     'monitor',  'High refresh rate gaming monitors',                 1, 0, 1, 1, 'Gaming Monitor Price BD', '144Hz, 165Hz and 240Hz gaming monitors at WTS Tech.'),
(20, 4, 'Business Monitor',   'business-monitor',   'monitor',  'IPS monitors for office and productivity',          2, 0, 1, 1, 'Business Monitor Price BD', 'Full HD and QHD IPS monitors for professional use.');

-- ============================================================
-- SLIDERS (Homepage banners)
-- ============================================================
INSERT INTO sliders (id, title, subtitle, image, link, button_text, sort_order, status) VALUES
(1, 'Premium Gaming Laptops', 'RTX 4060 Gaming Laptops from ৳98,500', 'uploads/sliders/gaming-laptop-banner.jpg', '/product/category/gaming-laptop', 'Shop Now', 1, 1),
(2, 'Build Your Dream PC', 'High-Performance Components at Best Price', 'uploads/sliders/pc-builder-banner.jpg', '/pc-builder', 'Get Started', 2, 1),
(3, 'New Arrivals', 'Latest Tech Products Available Now', 'uploads/sliders/new-arrivals-banner.jpg', '/product/search?new=1', 'Explore', 3, 1);

-- ============================================================
-- SIMPLE SAMPLE PRODUCTS
-- ============================================================
INSERT INTO products (id, category_id, brand_id, name, slug, sku, model, short_description, description, specifications, price, sale_price, cost_price, stock, low_stock_threshold, warranty, weight, is_featured, is_trending, is_bestseller, rating_avg, rating_count, view_count, sold_count, status, meta_title, meta_description) VALUES
(1, 10, 1, 'ASUS TUF Gaming A15 RTX 4060', 'asus-tuf-gaming-a15-rtx-4060', 'WTS-LAP-001', 'FA507NV', '15.6" Gaming Laptop with RTX 4060', 'ASUS TUF Gaming A15 - High-performance gaming laptop with RTX 4060, Ryzen 7, 16GB DDR5, 512GB SSD.', '{"display":"15.6 FHD 144Hz","processor":"Ryzen 7 7735HS","ram":"16GB DDR5","storage":"512GB SSD","graphics":"RTX 4060 8GB","weight":"2.2kg","battery":"90Wh"}', 129900.00, 124900.00, 118000.00, 12, 3, '2 Years', 2.20, 1, 1, 1, 4.70, 8, 1250, 45, 1, 'ASUS TUF A15 Gaming Laptop', 'ASUS TUF Gaming A15 RTX 4060 laptop price in Bangladesh'),
(2, 10, 4, 'HP Victus 15 RTX 4050', 'hp-victus-15-rtx-4050', 'WTS-LAP-002', '15-fb3033dx', 'Budget Gaming Laptop with RTX 4050', 'HP Victus 15 - Affordable gaming laptop with RTX 4050, Ryzen 7, 16GB RAM, 144Hz display.', '{"display":"15.6 FHD 144Hz","processor":"Ryzen 7 7840HS","ram":"16GB DDR5","storage":"512GB SSD","graphics":"RTX 4050 6GB","weight":"2.29kg","battery":"70Wh"}', 98500.00, NULL, 89000.00, 18, 3, '2 Years', 2.29, 1, 1, 0, 4.50, 5, 980, 32, 1, 'HP Victus 15 Gaming Laptop', 'HP Victus 15 RTX 4050 gaming laptop price in Bangladesh'),
(3, 11, 6, 'Lenovo ThinkPad E14 Gen 5', 'lenovo-thinkpad-e14-gen-5', 'WTS-LAP-003', '21JR0068TX', 'Business Laptop with Core i5', 'Lenovo ThinkPad E14 Gen 5 - Professional business laptop with Core i5-1335U, 16GB RAM, SSD storage.', '{"display":"14 FHD IPS","processor":"Core i5-1335U","ram":"16GB DDR4","storage":"512GB SSD","weight":"1.59kg","battery":"57Wh"}', 72900.00, NULL, 66000.00, 25, 5, '3 Years', 1.59, 0, 0, 1, 4.60, 4, 650, 28, 1, 'ThinkPad E14 Business Laptop', 'Lenovo ThinkPad E14 Gen 5 Core i5 price in Bangladesh'),
(4, 16, 7, 'Intel Core i5-13400F Processor', 'intel-core-i5-13400f', 'WTS-CPU-001', 'i5-13400F', '10-Core Desktop Processor', 'Intel Core i5-13400F - 10 cores for gaming and productivity. LGA1700 socket, 65W TDP.', '{"cores":"10","threads":"16","base_clock":"2.5GHz","boost_clock":"4.6GHz","socket":"LGA1700","tdp":"65W"}', 18900.00, NULL, 17000.00, 40, 10, '3 Years', 0.05, 1, 1, 1, 4.80, 15, 3200, 120, 1, 'Intel i5-13400F Processor', 'Intel Core i5-13400F price in Bangladesh'),
(5, 18, 2, 'MSI RTX 4060 VENTUS 8G', 'msi-rtx-4060-ventus', 'WTS-GPU-001', 'RTX 4060 VENTUS 2X', '8GB Graphics Card for 1080p Gaming', 'MSI GeForce RTX 4060 - 8GB GDDR6 memory, perfect for 1080p gaming at high settings.', '{"gpu":"RTX 4060","memory":"8GB GDDR6","interface":"PCIe 4.0 x16","cooling":"Dual Fan","tdp":"115W"}', 46900.00, 44900.00, 42000.00, 15, 3, '3 Years', 0.85, 1, 1, 1, 4.80, 20, 4500, 180, 1, 'MSI RTX 4060 Graphics Card', 'MSI RTX 4060 VENTUS 8GB price in Bangladesh'),
(6, 19, 9, 'Samsung Odyssey G5 27" 144Hz', 'samsung-odyssey-g5-27-144hz', 'WTS-MON-001', 'LC27G55TQW', '27" Curved Gaming Monitor 144Hz', 'Samsung Odyssey G5 - 27" curved QHD display, 144Hz refresh rate, 1ms response time.', '{"size":"27 inch","resolution":"2560x1440","panel":"VA Curved","refresh_rate":"144Hz","response_time":"1ms"}', 32900.00, 30900.00, 29000.00, 20, 5, '3 Years', 5.80, 1, 1, 1, 4.70, 9, 1650, 78, 1, 'Samsung Odyssey G5 Monitor', 'Samsung Odyssey G5 27 144Hz gaming monitor price BD'),
(7, 3, 13, 'Corsair Vengeance LPX 16GB DDR4', 'corsair-vengeance-16gb-ddr4', 'WTS-RAM-001', 'CMK16GX4M2E3200C16', '16GB RAM Kit 3200MHz', 'Corsair Vengeance LPX - 16GB (2x8GB) DDR4 RAM, 3200MHz CL16, for Intel and AMD builds.', '{"capacity":"16GB","type":"DDR4","speed":"3200MHz","latency":"CL16","form":"DIMM"}', 5200.00, 4900.00, 4500.00, 50, 10, 'Lifetime', 0.10, 0, 1, 1, 4.60, 18, 2100, 200, 1, 'Corsair 16GB DDR4 RAM', 'Corsair Vengeance LPX 16GB RAM price in Bangladesh');

-- ============================================================
-- COUPONS
-- ============================================================
INSERT INTO coupons (id, code, type, value, min_order_amount, max_discount, usage_limit, used_count, starts_at, expires_at, status) VALUES
(1, 'WELCOME500',  'fixed',      500.00,  3000.00,  NULL,    500,  42,  '2025-01-01 00:00:00', '2026-12-31 23:59:59', 1),
(2, 'TECH10',      'percentage',  10.00,   5000.00,  3000.00, 1000, 128,  '2025-01-01 00:00:00', '2026-12-31 23:59:59', 1),
(3, 'FLASH2000',   'fixed',      2000.00, 50000.00,  NULL,    200,  35,  '2026-01-01 00:00:00', '2026-06-30 23:59:59', 1),
(4, 'GAMING15',    'percentage',  15.00,   10000.00, 5000.00, 500,  67,  '2025-06-01 00:00:00', '2026-08-31 23:59:59', 1),
(5, 'FREESHIP',    'fixed',      150.00,  2000.00,   NULL,    NULL, 890,  '2025-01-01 00:00:00', '2026-12-31 23:59:59', 1);

-- ============================================================
-- SETTINGS
-- ============================================================
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('site_name',              'WTS Tech',                                                                 'general'),
('site_tagline',           'Leading Computer, Laptop & Gadget Shop in Bangladesh',                     'general'),
('site_description',       'WTS Tech is Bangladesh trusted online tech store for laptops, desktops, PC components, monitors and gaming gear. Best price with genuine warranty.', 'general'),
('currency',               'BDT',                                                                      'general'),
('currency_symbol',        '৳',                                                                        'general'),
('timezone',               'Asia/Dhaka',                                                               'general'),
('items_per_page',         '24',                                                                      'general'),
('free_shipping_threshold','5000',                                                                     'general'),
('default_shipping_cost',  '150',                                                                      'general'),
('meta_title',             'WTS Tech — Buy Laptop, PC & Gadget at Best Price in Bangladesh',           'seo'),
('meta_description',       'Shop laptops, gaming PCs, components, monitors and accessories at WTS Tech. Genuine products, best price, nationwide delivery across Bangladesh.', 'seo'),
('meta_keywords',          'wts tech, laptop price bd, computer shop dhaka, gaming pc bangladesh, graphics card price, monitor price bd', 'seo');

SET FOREIGN_KEY_CHECKS = 1;
