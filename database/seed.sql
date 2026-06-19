-- WTS Tech eCommerce Seed Data
-- Bangladesh tech store sample data
-- Run after schema.sql: mysql -u root -p wts_ecommerce < database/seed.sql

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
-- CATEGORIES (9 parent + 27 subcategories)
-- ============================================================
INSERT INTO categories (id, parent_id, name, slug, icon, description, sort_order, is_featured, show_in_menu, status, meta_title, meta_description) VALUES
-- Parent categories
(1,  NULL, 'Laptop',           'laptop',           'laptop',           'Gaming, business and ultrabook laptops for every need',           1, 1, 1, 1, 'Buy Laptop in Bangladesh | WTS Tech', 'Shop latest laptops at best price in BD. Gaming, business & ultrabook laptops with warranty.'),
(2,  NULL, 'Desktop',          'desktop',          'desktop',          'Pre-built desktops, all-in-one PCs and workstations',             2, 1, 1, 1, 'Desktop PC Price in Bangladesh | WTS Tech', 'Buy branded desktop computers, AIO PCs and workstations at WTS Tech.'),
(3,  NULL, 'Component',        'component',        'cpu',              'PC components — CPU, motherboard, GPU, RAM and more',             3, 1, 1, 1, 'PC Components Price BD | WTS Tech', 'Processor, motherboard, graphics card, RAM and storage at lowest price in Bangladesh.'),
(4,  NULL, 'Monitor',          'monitor',          'monitor',          'Gaming, business and curved monitors',                            4, 1, 1, 1, 'Monitor Price in Bangladesh | WTS Tech', 'Buy gaming, IPS and curved monitors from top brands at WTS Tech.'),
(5,  NULL, 'Networking',       'networking',       'wifi',             'Routers, switches and network adapters',                          5, 0, 1, 1, 'Networking Products BD | WTS Tech', 'WiFi routers, switches and adapters for home and office networking.'),
(6,  NULL, 'CCTV',             'cctv',             'cctv',             'IP cameras, DVR/NVR and surveillance accessories',                6, 0, 1, 1, 'CCTV Camera Price BD | WTS Tech', 'IP cameras, DVR/NVR systems and CCTV accessories with installation support.'),
(7,  NULL, 'Gaming',           'gaming',           'gamepad',          'Gaming mice, keyboards, headsets and gear',                       7, 1, 1, 1, 'Gaming Gear Bangladesh | WTS Tech', 'Gaming mouse, keyboard, headset and accessories from Razer, Logitech, Corsair.'),
(8,  NULL, 'Mobile & Gadget',  'mobile-gadget',    'smartphone',       'Smartphones, smartwatches and tablets',                           8, 1, 1, 1, 'Mobile & Gadget Price BD | WTS Tech', 'Latest smartphones, smartwatches and tablets at best price in Bangladesh.'),
(9,  NULL, 'Accessories',      'accessories',      'keyboard',         'Keyboards, cables, storage and peripherals',                      9, 0, 1, 1, 'Computer Accessories BD | WTS Tech', 'Keyboard, mouse, cables, webcams and storage devices at WTS Tech.'),
-- Laptop subcategories
(10, 1, 'Gaming Laptop',      'gaming-laptop',      'gamepad',  'High-performance gaming laptops with dedicated GPU',  1, 0, 1, 1, 'Gaming Laptop Price BD', 'Best gaming laptop deals in Bangladesh with RTX graphics.'),
(11, 1, 'Business Laptop',    'business-laptop',    'briefcase','Reliable laptops for office and professional use',    2, 0, 1, 1, 'Business Laptop Price BD', 'ThinkPad, Latitude and business laptops at WTS Tech.'),
(12, 1, 'Ultrabook',          'ultrabook',          'laptop',   'Thin, light and premium ultrabook laptops',         3, 0, 1, 1, 'Ultrabook Price BD', 'Premium ultrabooks — MacBook, ZenBook and more.'),
-- Desktop subcategories
(13, 2, 'Pre-built Desktop',  'pre-built-desktop',  'desktop',  'Ready-to-use branded desktop computers',            1, 0, 1, 1, 'Pre-built Desktop PC BD', 'Branded pre-built desktop PCs for home and office.'),
(14, 2, 'All-in-One PC',      'all-in-one-pc',      'monitor',  'Space-saving all-in-one desktop computers',         2, 0, 1, 1, 'All-in-One PC Price BD', 'HP, Lenovo and ASUS all-in-one PCs at best price.'),
(15, 2, 'Workstation',        'workstation',        'server',   'Powerful workstations for creative professionals',  3, 0, 1, 1, 'Workstation PC BD', 'High-end workstation PCs for design, video editing and CAD.'),
-- Component subcategories
(16, 3, 'Processor (CPU)',    'processor-cpu',      'cpu',      'Intel and AMD desktop processors',                  1, 0, 1, 1, 'CPU Processor Price BD', 'Intel Core and AMD Ryzen processors at lowest price.'),
(17, 3, 'Motherboard',        'motherboard',        'chip',     'Intel and AMD compatible motherboards',             2, 0, 1, 1, 'Motherboard Price BD', 'Gigabyte, MSI and ASUS motherboards for your PC build.'),
(18, 3, 'Graphics Card',      'graphics-card',      'gpu',      'NVIDIA and AMD graphics cards',                     3, 0, 1, 1, 'Graphics Card Price BD', 'RTX and Radeon graphics cards at best price in Bangladesh.'),
-- Monitor subcategories
(19, 4, 'Gaming Monitor',     'gaming-monitor',     'monitor',  'High refresh rate gaming monitors',                 1, 0, 1, 1, 'Gaming Monitor Price BD', '144Hz, 165Hz and 240Hz gaming monitors at WTS Tech.'),
(20, 4, 'Business Monitor',   'business-monitor',   'monitor',  'IPS monitors for office and productivity',          2, 0, 1, 1, 'Business Monitor Price BD', 'Full HD and QHD IPS monitors for professional use.'),
(21, 4, 'Curved Monitor',     'curved-monitor',     'monitor',  'Immersive curved display monitors',                 3, 0, 1, 1, 'Curved Monitor Price BD', 'Ultra-wide and curved monitors for gaming and work.'),
-- Networking subcategories
(22, 5, 'Router',             'router',             'wifi',     'WiFi routers for home and office',                  1, 0, 1, 1, 'WiFi Router Price BD', 'TP-Link, ASUS and dual-band WiFi 6 routers.'),
(23, 5, 'Network Switch',     'network-switch',     'switch',   'Ethernet switches for wired networking',            2, 0, 1, 1, 'Network Switch Price BD', 'Gigabit network switches for office and home lab.'),
(24, 5, 'Network Adapter',    'network-adapter',    'usb',      'USB WiFi adapters and PCIe network cards',          3, 0, 1, 1, 'Network Adapter Price BD', 'USB and PCIe WiFi adapters for desktop and laptop.'),
-- CCTV subcategories
(25, 6, 'IP Camera',          'ip-camera',          'camera',   'Indoor and outdoor IP surveillance cameras',        1, 0, 1, 1, 'IP Camera Price BD', 'WiFi and PoE IP cameras for home and business security.'),
(26, 6, 'DVR & NVR',          'dvr-nvr',            'server',   'Digital and network video recorders',               2, 0, 1, 1, 'DVR NVR Price BD', '4/8/16 channel DVR and NVR systems with HDD support.'),
(27, 6, 'CCTV Accessories',   'cctv-accessories',   'cable',    'Cables, power supplies and mounting accessories',   3, 0, 1, 1, 'CCTV Accessories BD', 'BNC cables, power adapters and brackets for CCTV setup.'),
-- Gaming subcategories
(28, 7, 'Gaming Mouse',       'gaming-mouse',       'mouse',    'Precision gaming mice with high DPI sensors',       1, 0, 1, 1, 'Gaming Mouse Price BD', 'Razer, Logitech and Corsair gaming mice at WTS Tech.'),
(29, 7, 'Gaming Keyboard',    'gaming-keyboard',    'keyboard', 'Mechanical and RGB gaming keyboards',               2, 0, 1, 1, 'Gaming Keyboard Price BD', 'Mechanical gaming keyboards with Cherry MX switches.'),
(30, 7, 'Gaming Headset',     'gaming-headset',     'headset',  'Surround sound gaming headsets with mic',            3, 0, 1, 1, 'Gaming Headset Price BD', 'Wireless and wired gaming headsets from top brands.'),
-- Mobile & Gadget subcategories
(31, 8, 'Smartphone',         'smartphone',         'phone',    'Latest Android and iPhone smartphones',             1, 0, 1, 1, 'Smartphone Price BD', 'Samsung, Apple and other smartphones at best price.'),
(32, 8, 'Smartwatch',         'smartwatch',         'watch',    'Fitness and smart watches with health tracking',    2, 0, 1, 1, 'Smartwatch Price BD', 'Samsung Galaxy Watch, Apple Watch and fitness trackers.'),
(33, 8, 'Tablet',             'tablet',             'tablet',   'Android and iPad tablets for work and entertainment',3, 0, 1, 1, 'Tablet Price BD', 'Samsung Galaxy Tab and Apple iPad at WTS Tech.'),
-- Accessories subcategories
(34, 9, 'Keyboard & Mouse',   'keyboard-mouse',     'keyboard', 'Wireless and wired keyboard mouse combos',          1, 0, 1, 1, 'Keyboard Mouse Combo BD', 'Logitech and other keyboard mouse combos at best price.'),
(35, 9, 'Cable & Adapter',    'cable-adapter',      'cable',    'HDMI, USB-C, power and data cables',                2, 0, 1, 1, 'Cable Adapter Price BD', 'HDMI, USB-C and charging cables for all devices.'),
(36, 9, 'Storage Device',     'storage-device',     'hdd',      'External HDD, SSD and USB flash drives',            3, 0, 1, 1, 'External Storage Price BD', 'Portable SSD, external HDD and USB drives at WTS Tech.');

-- ============================================================
-- BRANDS
-- ============================================================
INSERT INTO brands (id, name, slug, website, description, is_featured, sort_order, status) VALUES
(1,  'Asus',     'asus',     'https://www.asus.com',     'Leading PC, laptop and component manufacturer',           1, 1,  1),
(2,  'MSI',      'msi',      'https://www.msi.com',      'Gaming laptops, motherboards and graphics cards',           1, 2,  1),
(3,  'Gigabyte', 'gigabyte', 'https://www.gigabyte.com', 'Motherboards, GPUs and PC components',                      1, 3,  1),
(4,  'HP',       'hp',       'https://www.hp.com',       'Laptops, desktops and printers for home and business',      1, 4,  1),
(5,  'Dell',     'dell',     'https://www.dell.com',     'Business laptops, desktops and monitors',                   1, 5,  1),
(6,  'Lenovo',   'lenovo',   'https://www.lenovo.com',   'ThinkPad, IdeaPad and desktop solutions',                   1, 6,  1),
(7,  'Intel',    'intel',    'https://www.intel.com',    'Processors and networking solutions',                       1, 7,  1),
(8,  'AMD',      'amd',      'https://www.amd.com',      'Ryzen processors and Radeon graphics',                      1, 8,  1),
(9,  'Samsung',  'samsung',  'https://www.samsung.com',  'Smartphones, monitors, SSDs and gadgets',                   1, 9,  1),
(10, 'Apple',    'apple',    'https://www.apple.com',    'MacBook, iPhone, iPad and Apple Watch',                     1, 10, 1),
(11, 'Canon',    'canon',    'https://www.canon.com',    'Printers, cameras and imaging solutions',                   0, 11, 1),
(12, 'TP-Link',  'tp-link',  'https://www.tp-link.com',  'Routers, switches, CCTV and networking gear',               1, 12, 1),
(13, 'Razer',    'razer',    'https://www.razer.com',    'Premium gaming peripherals and laptops',                    1, 13, 1),
(14, 'Logitech', 'logitech', 'https://www.logitech.com', 'Keyboards, mice, webcams and headsets',                     1, 14, 1),
(15, 'Corsair',  'corsair',  'https://www.corsair.com',  'RAM, PSU, cases and gaming peripherals',                    1, 15, 1);

-- ============================================================
-- PRODUCTS (35 items)
-- ============================================================
INSERT INTO products (id, category_id, brand_id, name, slug, sku, model, short_description, description, specifications, price, sale_price, cost_price, stock, low_stock_threshold, warranty, weight, is_featured, is_trending, is_bestseller, rating_avg, rating_count, view_count, sold_count, status, meta_title, meta_description) VALUES

-- Laptops
(1, 10, 1, 'ASUS TUF Gaming A15 FA507NV Ryzen 7 RTX 4060', 'asus-tuf-gaming-a15-fa507nv-ryzen-7-rtx-4060', 'WTS-LAP-001', 'FA507NV', '15.6" FHD 144Hz gaming laptop with Ryzen 7 7735HS and RTX 4060 8GB', 'ASUS TUF Gaming A15 delivers excellent gaming performance with AMD Ryzen 7 7735HS, NVIDIA RTX 4060 8GB, 16GB DDR5 RAM and 512GB NVMe SSD. Military-grade durability with MUX switch for optimal GPU performance.', '{"display":"15.6\" FHD IPS 144Hz","processor":"AMD Ryzen 7 7735HS","ram":"16GB DDR5","storage":"512GB NVMe SSD","graphics":"NVIDIA RTX 4060 8GB","battery":"90Wh","weight":"2.2 kg","os":"Windows 11 Home"}', 129900.00, 124900.00, 118000.00, 12, 3, '2 Years Warranty', 2.20, 1, 1, 1, 4.70, 8, 1250, 45, 1, 'ASUS TUF A15 RTX 4060 Price BD', 'ASUS TUF Gaming A15 FA507NV Ryzen 7 RTX 4060 laptop price in Bangladesh at WTS Tech.'),

(2, 10, 4, 'HP Victus 15-fb3033dx Ryzen 7 RTX 4050', 'hp-victus-15-fb3033dx-ryzen-7-rtx-4050', 'WTS-LAP-002', '15-fb3033dx', 'Affordable gaming laptop with Ryzen 7 and RTX 4050 graphics', 'HP Victus 15 is a budget-friendly gaming laptop featuring AMD Ryzen 7 7840HS, NVIDIA RTX 4050 6GB, 16GB RAM and 512GB SSD with a 144Hz display.', '{"display":"15.6\" FHD IPS 144Hz","processor":"AMD Ryzen 7 7840HS","ram":"16GB DDR5","storage":"512GB NVMe SSD","graphics":"NVIDIA RTX 4050 6GB","battery":"70Wh","weight":"2.29 kg","os":"Windows 11 Home"}', 98500.00, NULL, 89000.00, 18, 3, '2 Years Warranty', 2.29, 1, 1, 0, 4.50, 5, 980, 32, 1, 'HP Victus 15 RTX 4050 Price BD', 'HP Victus 15 Ryzen 7 RTX 4050 gaming laptop at best price in Bangladesh.'),

(3, 11, 6, 'Lenovo ThinkPad E14 Gen 5 Core i5', 'lenovo-thinkpad-e14-gen-5-core-i5', 'WTS-LAP-003', '21JR0068TX', 'Business laptop with Intel Core i5, 16GB RAM and 512GB SSD', 'Lenovo ThinkPad E14 Gen 5 is built for professionals with Intel Core i5-1335U, 16GB DDR4 RAM, 512GB SSD and legendary ThinkPad keyboard durability.', '{"display":"14\" FHD IPS","processor":"Intel Core i5-1335U","ram":"16GB DDR4","storage":"512GB NVMe SSD","graphics":"Intel Iris Xe","battery":"57Wh","weight":"1.59 kg","os":"Windows 11 Pro"}', 72900.00, NULL, 66000.00, 25, 5, '3 Years Warranty', 1.59, 0, 0, 1, 4.60, 4, 650, 28, 1, 'ThinkPad E14 Gen 5 Price BD', 'Lenovo ThinkPad E14 Gen 5 Core i5 business laptop price in Bangladesh.'),

(4, 11, 5, 'Dell Latitude 5440 Core i7 16GB', 'dell-latitude-5440-core-i7-16gb', 'WTS-LAP-004', '5440-i7', 'Premium business laptop with Core i7 and enterprise security', 'Dell Latitude 5440 offers Intel Core i7-1365U, 16GB RAM, 512GB SSD with TPM 2.0, fingerprint reader and MIL-STD durability for corporate users.', '{"display":"14\" FHD IPS","processor":"Intel Core i7-1365U","ram":"16GB DDR5","storage":"512GB NVMe SSD","graphics":"Intel Iris Xe","battery":"54Wh","weight":"1.35 kg","os":"Windows 11 Pro"}', 85000.00, 81900.00, 77000.00, 10, 3, '3 Years Warranty', 1.35, 0, 1, 0, 4.80, 3, 420, 15, 1, 'Dell Latitude 5440 Price BD', 'Dell Latitude 5440 Core i7 business laptop at WTS Tech Bangladesh.'),

(5, 12, 10, 'Apple MacBook Air 13 M2 8GB 256GB', 'apple-macbook-air-13-m2-8gb-256gb', 'WTS-LAP-005', 'MLY33', 'Ultra-thin MacBook Air with Apple M2 chip and 18-hour battery', 'Apple MacBook Air M2 features the powerful Apple M2 chip, 8GB unified memory, 256GB SSD, Liquid Retina display and fanless silent design.', '{"display":"13.6\" Liquid Retina","processor":"Apple M2 8-core CPU","ram":"8GB Unified Memory","storage":"256GB SSD","graphics":"8-core GPU","battery":"Up to 18 hours","weight":"1.24 kg","os":"macOS Sonoma"}', 134900.00, NULL, 128000.00, 8, 2, '1 Year Apple Warranty', 1.24, 1, 1, 1, 4.90, 12, 2100, 67, 1, 'MacBook Air M2 Price BD', 'Apple MacBook Air M2 13 inch price in Bangladesh at WTS Tech.'),

(6, 12, 1, 'ASUS Zenbook 14 OLED UX3405MA Core Ultra 7', 'asus-zenbook-14-oled-ux3405ma-core-ultra-7', 'WTS-LAP-006', 'UX3405MA', 'Premium ultrabook with 3K OLED display and Core Ultra 7', 'ASUS Zenbook 14 OLED combines stunning 3K OLED display with Intel Core Ultra 7 155H, 16GB LPDDR5X and 1TB SSD in a 1.2kg magnesium alloy body.', '{"display":"14\" 3K OLED 120Hz","processor":"Intel Core Ultra 7 155H","ram":"16GB LPDDR5X","storage":"1TB NVMe SSD","graphics":"Intel Arc","battery":"75Wh","weight":"1.2 kg","os":"Windows 11 Home"}', 142500.00, 138900.00, 130000.00, 6, 2, '2 Years Warranty', 1.20, 1, 0, 0, 4.70, 2, 380, 8, 1, 'ASUS Zenbook 14 OLED Price BD', 'ASUS Zenbook 14 OLED Core Ultra 7 ultrabook price in Bangladesh.'),

-- Desktops
(7, 13, 5, 'Dell OptiPlex 7010 MT Core i5 8GB 256GB', 'dell-optiplex-7010-mt-core-i5-8gb-256gb', 'WTS-DES-001', '7010-MT', 'Reliable office desktop with Core i5 and Windows 11 Pro', 'Dell OptiPlex 7010 Micro Tower is ideal for office use with Intel Core i5-13500, 8GB DDR4, 256GB SSD and comprehensive port selection.', '{"form_factor":"Micro Tower","processor":"Intel Core i5-13500","ram":"8GB DDR4","storage":"256GB NVMe SSD","graphics":"Intel UHD 770","ports":"USB 3.2, HDMI, DisplayPort","os":"Windows 11 Pro"}', 62000.00, NULL, 56000.00, 20, 5, '3 Years Warranty', 5.50, 0, 0, 1, 4.40, 3, 290, 22, 1, 'Dell OptiPlex 7010 Price BD', 'Dell OptiPlex 7010 desktop PC price in Bangladesh.'),

(8, 13, 4, 'HP Pavilion Desktop TP01-3004 Core i5', 'hp-pavilion-desktop-tp01-3004-core-i5', 'WTS-DES-002', 'TP01-3004', 'Home desktop PC with Core i5, 8GB RAM and 512GB SSD', 'HP Pavilion Desktop TP01-3004 is perfect for home and student use with Intel Core i5-13400, 8GB RAM, 512GB SSD and WiFi 6 connectivity.', '{"form_factor":"Tower","processor":"Intel Core i5-13400","ram":"8GB DDR4","storage":"512GB NVMe SSD","graphics":"Intel UHD 730","wifi":"WiFi 6","os":"Windows 11 Home"}', 48500.00, 45900.00, 42000.00, 15, 5, '2 Years Warranty', 6.20, 0, 1, 0, 4.30, 2, 510, 35, 1, 'HP Pavilion Desktop Price BD', 'HP Pavilion Desktop TP01 Core i5 price in Bangladesh at WTS Tech.'),

(9, 14, 6, 'Lenovo IdeaCentre AIO 3 24ITL6 Core i5', 'lenovo-ideacentre-aio-3-24itl6-core-i5', 'WTS-DES-003', 'F0G0008WIN', '24-inch all-in-one PC with FHD display and wireless keyboard', 'Lenovo IdeaCentre AIO 3 features a 23.8" FHD display, Intel Core i5-1135G7, 8GB RAM, 512GB SSD with included wireless keyboard and mouse.', '{"display":"23.8\" FHD IPS","processor":"Intel Core i5-1135G7","ram":"8GB DDR4","storage":"512GB NVMe SSD","graphics":"Intel Iris Xe","webcam":"720p with privacy shutter","os":"Windows 11 Home"}', 55800.00, NULL, 50000.00, 12, 3, '2 Years Warranty', 7.80, 0, 0, 0, 4.50, 1, 180, 10, 1, 'Lenovo AIO 3 Price BD', 'Lenovo IdeaCentre AIO 3 24 inch all-in-one PC price in BD.'),

(10, 15, 1, 'ASUS ExpertCenter D700SD Core i7 Workstation', 'asus-expertcenter-d700sd-core-i7-workstation', 'WTS-DES-004', 'D700SD', 'Professional workstation with Core i7 and NVIDIA T400 graphics', 'ASUS ExpertCenter D700SD workstation features Intel Core i7-12700, 16GB RAM, 512GB SSD + 1TB HDD and NVIDIA T400 4GB for CAD and content creation.', '{"form_factor":"Tower","processor":"Intel Core i7-12700","ram":"16GB DDR4","storage":"512GB SSD + 1TB HDD","graphics":"NVIDIA T400 4GB","expansion":"Tool-free chassis","os":"Windows 11 Pro"}', 112000.00, NULL, 102000.00, 5, 2, '3 Years Warranty', 9.50, 0, 0, 0, 4.60, 1, 95, 4, 1, 'ASUS Workstation Price BD', 'ASUS ExpertCenter D700SD workstation price in Bangladesh.'),

-- Components
(11, 16, 7, 'Intel Core i5-13400F 13th Gen Processor', 'intel-core-i5-13400f-13th-gen-processor', 'WTS-CMP-001', 'i5-13400F', '10-core desktop processor without integrated graphics', 'Intel Core i5-13400F offers 10 cores (6P+4E) with up to 4.6GHz boost clock on LGA1700 socket. Perfect for gaming and productivity builds.', '{"cores":"10 (6 Performance + 4 Efficient)","threads":"16","base_clock":"2.5 GHz","boost_clock":"4.6 GHz","cache":"20MB Intel Smart Cache","socket":"LGA1700","tdp":"65W","igpu":"None"}', 18900.00, NULL, 17000.00, 40, 10, '3 Years Warranty', 0.05, 1, 1, 1, 4.80, 15, 3200, 120, 1, 'Intel i5-13400F Price BD', 'Intel Core i5-13400F processor price in Bangladesh at WTS Tech.'),

(12, 16, 8, 'AMD Ryzen 5 7600 Processor', 'amd-ryzen-5-7600-processor', 'WTS-CMP-002', '100-100000593WOF', '6-core AM5 processor with Radeon Graphics', 'AMD Ryzen 5 7600 features 6 cores, 12 threads, up to 5.1GHz boost on AM5 socket with integrated Radeon Graphics and DDR5 support.', '{"cores":"6","threads":"12","base_clock":"3.8 GHz","boost_clock":"5.1 GHz","cache":"32MB L3","socket":"AM5","tdp":"65W","igpu":"AMD Radeon Graphics"}', 21500.00, 20500.00, 19500.00, 35, 10, '3 Years Warranty', 0.05, 1, 1, 0, 4.70, 10, 2800, 95, 1, 'AMD Ryzen 5 7600 Price BD', 'AMD Ryzen 5 7600 processor price in Bangladesh.'),

(13, 17, 3, 'Gigabyte B760M DS3H DDR4 Motherboard', 'gigabyte-b760m-ds3h-ddr4-motherboard', 'WTS-CMP-003', 'B760M DS3H', 'Intel B760 mATX motherboard with DDR4 support', 'Gigabyte B760M DS3H supports 13th/12th Gen Intel processors with DDR4 up to 5333MHz, PCIe 4.0 x16, M.2 slot and Realtek 2.5GbE LAN.', '{"chipset":"Intel B760","socket":"LGA1700","form_factor":"Micro-ATX","memory":"4x DDR4 up to 5333MHz","pcie":"PCIe 4.0 x16","storage":"2x M.2, 4x SATA","lan":"Realtek 2.5GbE","audio":"Realtek ALC897"}', 14200.00, NULL, 12800.00, 30, 5, '3 Years Warranty', 0.80, 0, 0, 1, 4.50, 6, 890, 55, 1, 'Gigabyte B760M DS3H Price BD', 'Gigabyte B760M DS3H motherboard price in Bangladesh.'),

(14, 17, 2, 'MSI PRO B650M-P WiFi DDR5 Motherboard', 'msi-pro-b650m-p-wifi-ddr5-motherboard', 'WTS-CMP-004', 'PRO B650M-P WiFi', 'AMD B650 mATX motherboard with WiFi 6E and DDR5', 'MSI PRO B650M-P WiFi supports Ryzen 7000 series with DDR5, PCIe 4.0, WiFi 6E, 2.5G LAN and dual M.2 slots for modern AM5 builds.', '{"chipset":"AMD B650","socket":"AM5","form_factor":"Micro-ATX","memory":"2x DDR5 up to 6400MHz","pcie":"PCIe 4.0 x16","storage":"2x M.2 Gen4","wifi":"WiFi 6E","lan":"Realtek 2.5G"}', 16800.00, NULL, 15200.00, 22, 5, '3 Years Warranty', 0.85, 0, 1, 0, 4.60, 4, 720, 38, 1, 'MSI B650M-P WiFi Price BD', 'MSI PRO B650M-P WiFi motherboard price in Bangladesh.'),

(15, 18, 2, 'MSI GeForce RTX 4060 VENTUS 2X BLACK 8G OC', 'msi-geforce-rtx-4060-ventus-2x-black-8g-oc', 'WTS-CMP-005', 'RTX 4060 VENTUS 2X', 'NVIDIA RTX 4060 8GB GDDR6 graphics card with DLSS 3', 'MSI GeForce RTX 4060 VENTUS 2X delivers excellent 1080p gaming with 8GB GDDR6, ray tracing, DLSS 3 and dual-fan TORX Fan 4.0 cooling.', '{"gpu":"NVIDIA GeForce RTX 4060","memory":"8GB GDDR6","boost_clock":"2505 MHz","interface":"PCIe 4.0 x16","outputs":"3x DisplayPort 1.4a, 1x HDMI 2.1","tdp":"115W","cooling":"Dual Fan"}', 46900.00, 44900.00, 42000.00, 15, 3, '3 Years Warranty', 0.85, 1, 1, 1, 4.80, 20, 4500, 180, 1, 'RTX 4060 Price BD', 'MSI RTX 4060 VENTUS 2X graphics card price in Bangladesh.'),

(16, 18, 3, 'Gigabyte Radeon RX 7700 XT GAMING OC 12G', 'gigabyte-radeon-rx-7700-xt-gaming-oc-12g', 'WTS-CMP-006', 'RX 7700 XT GAMING OC', 'AMD RX 7700 XT 12GB for high-refresh 1440p gaming', 'Gigabyte Radeon RX 7700 XT GAMING OC features 12GB GDDR6, WINDFORCE cooling and excellent 1440p gaming performance with FSR 3 support.', '{"gpu":"AMD Radeon RX 7700 XT","memory":"12GB GDDR6","boost_clock":"2585 MHz","interface":"PCIe 4.0 x16","outputs":"2x DisplayPort 2.1, 2x HDMI 2.1","tdp":"245W","cooling":"WINDFORCE 3X"}', 58900.00, NULL, 54000.00, 8, 2, '3 Years Warranty', 1.10, 1, 0, 0, 4.70, 7, 1800, 42, 1, 'RX 7700 XT Price BD', 'Gigabyte RX 7700 XT 12GB graphics card price in Bangladesh.'),

(17, 3, 15, 'Corsair Vengeance LPX 16GB DDR4 3200MHz', 'corsair-vengeance-lpx-16gb-ddr4-3200mhz', 'WTS-CMP-007', 'CMK16GX4M2E3200C16', '16GB (2x8GB) DDR4 RAM kit for Intel and AMD builds', 'Corsair Vengeance LPX 16GB (2x8GB) DDR4 3200MHz CL16 kit with aluminum heatspreader for reliable performance in compact builds.', '{"capacity":"16GB (2x8GB)","type":"DDR4","speed":"3200MHz","latency":"CL16","voltage":"1.35V","form_factor":"DIMM","heatspreader":"Aluminum"}', 5200.00, 4900.00, 4500.00, 50, 10, 'Lifetime Warranty', 0.10, 0, 1, 1, 4.60, 18, 2100, 200, 1, 'Corsair 16GB DDR4 Price BD', 'Corsair Vengeance LPX 16GB DDR4 RAM price in Bangladesh.'),

(18, 36, 9, 'Samsung 990 PRO 1TB NVMe M.2 SSD', 'samsung-990-pro-1tb-nvme-m2-ssd', 'WTS-CMP-008', 'MZ-V9P1T0BW', 'PCIe 4.0 NVMe SSD with 7450 MB/s read speed', 'Samsung 990 PRO 1TB delivers blazing fast PCIe 4.0 performance with up to 7450/6900 MB/s read/write speeds and Samsung Magician software.', '{"capacity":"1TB","interface":"PCIe 4.0 x4 NVMe","form_factor":"M.2 2280","read_speed":"7450 MB/s","write_speed":"6900 MB/s","nand":"Samsung V-NAND","tbw":"600 TBW"}', 12800.00, NULL, 11500.00, 45, 10, '5 Years Warranty', 0.01, 1, 1, 1, 4.90, 25, 3800, 250, 1, 'Samsung 990 PRO 1TB Price BD', 'Samsung 990 PRO 1TB NVMe SSD price in Bangladesh at WTS Tech.'),

-- Monitors
(19, 19, 9, 'Samsung Odyssey G5 27" 144Hz Gaming Monitor', 'samsung-odyssey-g5-27-144hz-gaming-monitor', 'WTS-MON-001', 'LC27G55TQW', '27-inch curved QHD 144Hz VA gaming monitor', 'Samsung Odyssey G5 27" features 2560x1440 QHD resolution, 144Hz refresh rate, 1ms response time and AMD FreeSync Premium for smooth gaming.', '{"size":"27 inch","resolution":"2560x1440 QHD","panel":"VA Curved 1000R","refresh_rate":"144Hz","response_time":"1ms MPRT","sync":"AMD FreeSync Premium","ports":"DisplayPort 1.2, HDMI"}', 32900.00, 30900.00, 29000.00, 20, 5, '3 Years Warranty', 5.80, 1, 1, 1, 4.70, 9, 1650, 78, 1, 'Samsung Odyssey G5 27 Price BD', 'Samsung Odyssey G5 27 inch 144Hz gaming monitor price in BD.'),

(20, 20, 1, 'ASUS ProArt PA248QV 24.1" IPS Monitor', 'asus-proart-pa248qv-24-ips-monitor', 'WTS-MON-002', 'PA248QV', 'Color-accurate IPS monitor for designers and editors', 'ASUS ProArt PA248QV offers 1920x1200 WUXGA IPS panel with 100% sRGB, Calman Verified and extensive connectivity for creative professionals.', '{"size":"24.1 inch","resolution":"1920x1200 WUXGA","panel":"IPS","color_gamut":"100% sRGB, 100% Rec.709","refresh_rate":"75Hz","ports":"HDMI, DisplayPort, DVI-D, USB hub","calibration":"Calman Verified"}', 28500.00, NULL, 26000.00, 14, 3, '3 Years Warranty', 5.20, 0, 0, 0, 4.80, 4, 420, 18, 1, 'ASUS ProArt PA248QV Price BD', 'ASUS ProArt PA248QV 24 inch IPS monitor price in Bangladesh.'),

(21, 21, 2, 'MSI MAG 344CQR 34" Curved Gaming Monitor', 'msi-mag-344cqr-34-curved-gaming-monitor', 'WTS-MON-003', 'MAG 344CQR', 'Ultra-wide 3440x1440 165Hz curved gaming monitor', 'MSI MAG 344CQR delivers immersive 34" 1500R curved ultrawide display with 3440x1440 resolution, 165Hz refresh rate and HDR-ready VA panel.', '{"size":"34 inch","resolution":"3440x1440 UWQHD","panel":"VA Curved 1500R","refresh_rate":"165Hz","response_time":"1ms MPRT","sync":"AMD FreeSync Premium","ports":"DisplayPort 1.4, 2x HDMI 2.0"}', 68900.00, 65900.00, 62000.00, 6, 2, '3 Years Warranty', 8.50, 1, 0, 0, 4.60, 3, 890, 12, 1, 'MSI MAG 344CQR Price BD', 'MSI MAG 344CQR 34 inch curved monitor price in Bangladesh.'),

-- Networking
(22, 22, 12, 'TP-Link Archer AX73 AX5400 WiFi 6 Router', 'tp-link-archer-ax73-ax5400-wifi-6-router', 'WTS-NET-001', 'Archer AX73', 'Dual-band WiFi 6 router with 5400 Mbps and HomeShield', 'TP-Link Archer AX73 delivers AX5400 WiFi 6 speeds with 4T4R MU-MIMO, OFDMA, 1×2.5G WAN port and TP-Link HomeShield security features.', '{"wifi_standard":"WiFi 6 (802.11ax)","speed":"5400 Mbps (574+4804)","bands":"Dual-band 2.4GHz + 5GHz","ports":"1x 2.5G WAN, 4x Gigabit LAN","antennas":"6 external","features":"OFDMA, MU-MIMO, HomeShield"}', 12500.00, 11500.00, 10500.00, 35, 5, '2 Years Warranty', 1.20, 0, 1, 1, 4.50, 7, 1100, 85, 1, 'TP-Link AX73 Router Price BD', 'TP-Link Archer AX73 WiFi 6 router price in Bangladesh.'),

(23, 23, 12, 'TP-Link TL-SG108 8-Port Gigabit Switch', 'tp-link-tl-sg108-8-port-gigabit-switch', 'WTS-NET-002', 'TL-SG108', 'Unmanaged 8-port desktop gigabit ethernet switch', 'TP-Link TL-SG108 is a plug-and-play 8-port gigabit switch with fanless design, steel casing and auto-negotiation for home and small office networks.', '{"ports":"8x Gigabit Ethernet","type":"Unmanaged","speed":"10/100/1000 Mbps","mac_table":"8000 entries","power":"External adapter","casing":"Metal, fanless"}', 2800.00, NULL, 2400.00, 60, 10, 'Limited Lifetime Warranty', 0.45, 0, 0, 0, 4.40, 5, 650, 120, 1, 'TP-Link TL-SG108 Price BD', 'TP-Link TL-SG108 8-port switch price in Bangladesh.'),

(24, 24, 12, 'TP-Link Archer T4U Plus AC1300 USB WiFi Adapter', 'tp-link-archer-t4u-plus-ac1300-usb-wifi-adapter', 'WTS-NET-003', 'Archer T4U Plus', 'High-gain dual-band USB WiFi adapter for desktop PC', 'TP-Link Archer T4U Plus provides AC1300 dual-band WiFi with high-gain 5dBi antennas for stable wireless connection on desktop computers.', '{"wifi_standard":"WiFi 5 (802.11ac)","speed":"1300 Mbps","bands":"Dual-band 2.4GHz + 5GHz","interface":"USB 3.0","antennas":"2x 5dBi external","os_support":"Windows, macOS, Linux"}', 3200.00, NULL, 2800.00, 40, 10, '2 Years Warranty', 0.15, 0, 0, 0, 4.30, 3, 380, 45, 1, 'TP-Link T4U Plus Price BD', 'TP-Link Archer T4U Plus USB WiFi adapter price in BD.'),

-- CCTV
(25, 25, 12, 'TP-Link Tapo C200 Pan/Tilt Home Security Camera', 'tp-link-tapo-c200-pan-tilt-home-security-camera', 'WTS-CCTV-001', 'Tapo C200', '1080p WiFi IP camera with pan/tilt and night vision', 'TP-Link Tapo C200 features 1080p Full HD, 360° horizontal pan, motion detection, two-way audio and local SD card storage up to 512GB.', '{"resolution":"1080p Full HD","lens":"Pan/Tilt 360° horizontal","night_vision":"Up to 30ft","storage":"MicroSD up to 512GB","connectivity":"WiFi 2.4GHz","features":"Motion detection, two-way audio, Tapo app"}', 2850.00, 2650.00, 2300.00, 50, 10, '2 Years Warranty', 0.25, 0, 1, 1, 4.60, 11, 920, 95, 1, 'Tapo C200 Camera Price BD', 'TP-Link Tapo C200 IP camera price in Bangladesh at WTS Tech.'),

(26, 26, 12, 'TP-Link VIGI NVR1008H 8-Channel Network Video Recorder', 'tp-link-vigi-nvr1008h-8-channel-network-video-recorder', 'WTS-CCTV-002', 'VIGI NVR1008H', '8-channel PoE NVR for IP camera systems', 'TP-Link VIGI NVR1008H supports up to 8 IP cameras with 80Mbps throughput, H.265+ compression and up to 10TB storage per HDD bay.', '{"channels":"8 IP channels","throughput":"80 Mbps","compression":"H.265+ / H.264+","storage":"1x HDD bay up to 10TB","poe_ports":"8x PoE (via separate switch)","resolution":"Up to 8MP per channel"}', 18500.00, NULL, 16500.00, 12, 3, '2 Years Warranty', 1.50, 0, 0, 0, 4.50, 2, 210, 8, 1, 'TP-Link NVR1008H Price BD', 'TP-Link VIGI NVR1008H 8-channel NVR price in Bangladesh.'),

-- Gaming peripherals
(27, 28, 13, 'Razer DeathAdder V3 Gaming Mouse', 'razer-deathadder-v3-gaming-mouse', 'WTS-GAM-001', 'RZ01-04640100', 'Ergonomic esports mouse with Focus Pro 30K sensor', 'Razer DeathAdder V3 features the Focus Pro 30K optical sensor, 90-hour battery life, HyperSpeed wireless and ergonomic right-handed design.', '{"sensor":"Focus Pro 30K Optical","dpi":"Up to 30000","polling_rate":"1000Hz (8000Hz with dongle)","buttons":"5 programmable","connectivity":"HyperSpeed Wireless + USB-C","weight":"59g (without cable)"}', 6500.00, 5990.00, 5500.00, 30, 5, '2 Years Warranty', 0.06, 1, 1, 1, 4.80, 14, 2200, 110, 1, 'Razer DeathAdder V3 Price BD', 'Razer DeathAdder V3 gaming mouse price in Bangladesh.'),

(28, 29, 15, 'Corsair K70 RGB PRO Mechanical Gaming Keyboard', 'corsair-k70-rgb-pro-mechanical-gaming-keyboard', 'WTS-GAM-002', 'CH-9109410-NA', 'Full-size mechanical keyboard with Cherry MX switches', 'Corsair K70 RGB PRO features Cherry MX Red switches, per-key RGB, aluminum frame, PBT double-shot keycaps and 8000Hz polling rate.', '{"switches":"Cherry MX Red","layout":"Full-size 104 keys","polling_rate":"8000Hz","backlight":"Per-key RGB","frame":"Aluminum","keycaps":"PBT double-shot","connectivity":"USB wired"}', 12800.00, NULL, 11500.00, 18, 5, '2 Years Warranty', 1.15, 1, 0, 0, 4.70, 6, 980, 42, 1, 'Corsair K70 RGB PRO Price BD', 'Corsair K70 RGB PRO mechanical keyboard price in BD.'),

(29, 30, 14, 'Logitech G733 LIGHTSPEED Wireless Gaming Headset', 'logitech-g733-lightspeed-wireless-gaming-headset', 'WTS-GAM-003', '981-000863', 'Lightweight wireless RGB gaming headset with Blue VO!CE mic', 'Logitech G733 LIGHTSPEED offers 29-hour battery, PRO-G 40mm drivers, Blue VO!CE mic technology and customizable LIGHTSYNC RGB.', '{"driver":"PRO-G 40mm","connectivity":"LIGHTSPEED Wireless + 3.5mm","battery":"Up to 29 hours","microphone":"Detachable with Blue VO!CE","surround":"DTS Headphone:X 2.0","weight":"278g"}', 11500.00, 10900.00, 9800.00, 22, 5, '2 Years Warranty', 0.28, 0, 1, 0, 4.60, 8, 750, 55, 1, 'Logitech G733 Price BD', 'Logitech G733 LIGHTSPEED wireless headset price in Bangladesh.'),

-- Mobile & Gadget
(30, 31, 9, 'Samsung Galaxy A55 5G 8GB 256GB', 'samsung-galaxy-a55-5g-8gb-256gb', 'WTS-MOB-001', 'SM-A556E', 'Mid-range 5G smartphone with 50MP OIS camera', 'Samsung Galaxy A55 5G features Exynos 1480, 6.6" Super AMOLED 120Hz display, 50MP OIS main camera, IP67 rating and 5000mAh battery.', '{"display":"6.6\" Super AMOLED 120Hz","processor":"Exynos 1480","ram":"8GB","storage":"256GB","camera":"50MP OIS + 12MP UW + 5MP Macro","battery":"5000mAh","5g":"Yes","os":"Android 14"}', 42900.00, 40900.00, 39000.00, 25, 5, '1 Year Official Warranty', 0.21, 1, 1, 1, 4.50, 10, 3500, 140, 1, 'Samsung Galaxy A55 Price BD', 'Samsung Galaxy A55 5G price in Bangladesh at WTS Tech.'),

(31, 31, 10, 'Apple iPhone 15 128GB', 'apple-iphone-15-128gb', 'WTS-MOB-002', 'MTP03', 'Latest iPhone with Dynamic Island and USB-C', 'Apple iPhone 15 features A16 Bionic chip, 6.1" Super Retina XDR display, 48MP main camera, Dynamic Island and USB-C connectivity.', '{"display":"6.1\" Super Retina XDR OLED","processor":"Apple A16 Bionic","ram":"6GB","storage":"128GB","camera":"48MP Main + 12MP Ultra Wide","battery":"Up to 20 hours video","5g":"Yes","os":"iOS 17"}', 96900.00, 94900.00, 92000.00, 15, 3, '1 Year Apple Warranty', 0.17, 1, 1, 1, 4.80, 15, 5200, 200, 1, 'iPhone 15 128GB Price BD', 'Apple iPhone 15 128GB price in Bangladesh at WTS Tech.'),

(32, 32, 9, 'Samsung Galaxy Watch 6 44mm Bluetooth', 'samsung-galaxy-watch-6-44mm-bluetooth', 'WTS-MOB-003', 'SM-R940', 'Advanced smartwatch with body composition and sleep coaching', 'Samsung Galaxy Watch 6 44mm features Exynos W930, Super AMOLED display, advanced health tracking, body composition and Wear OS.', '{"display":"1.5\" Super AMOLED","processor":"Exynos W930","storage":"16GB","battery":"425mAh (up to 40 hours)","health":"Heart rate, SpO2, body composition","water_resistance":"5ATM + IP68","os":"Wear OS powered by Samsung"}', 28900.00, NULL, 26500.00, 18, 5, '1 Year Warranty', 0.03, 0, 1, 0, 4.60, 5, 890, 35, 1, 'Galaxy Watch 6 Price BD', 'Samsung Galaxy Watch 6 44mm price in Bangladesh.'),

(33, 33, 10, 'Apple iPad 10.9" 64GB WiFi', 'apple-ipad-10-9-64gb-wifi', 'WTS-MOB-004', 'MPQ13', 'Versatile tablet with A14 Bionic and USB-C', 'Apple iPad 10.9-inch features A14 Bionic chip, 10.9" Liquid Retina display, 12MP cameras, Touch ID and all-day battery life.', '{"display":"10.9\" Liquid Retina IPS","processor":"Apple A14 Bionic","storage":"64GB","camera":"12MP Wide + 12MP Ultra Wide front","battery":"Up to 10 hours","connectivity":"WiFi 6, USB-C","os":"iPadOS 17"}', 52900.00, 50900.00, 49000.00, 12, 3, '1 Year Apple Warranty', 0.48, 0, 0, 1, 4.70, 7, 1200, 48, 1, 'iPad 10.9 Price BD', 'Apple iPad 10.9 inch 64GB WiFi price in Bangladesh.'),

-- Accessories
(34, 34, 14, 'Logitech MK270 Wireless Keyboard Mouse Combo', 'logitech-mk270-wireless-keyboard-mouse-combo', 'WTS-ACC-001', '920-004536', 'Reliable wireless keyboard and mouse combo with long battery life', 'Logitech MK270 combo includes full-size wireless keyboard and compact mouse with 2.4GHz USB receiver, 24-month keyboard battery life.', '{"keyboard":"Full-size with 8 hotkeys","mouse":"Compact optical","connectivity":"2.4GHz wireless","range":"Up to 10 meters","battery_keyboard":"24 months","battery_mouse":"12 months"}', 2650.00, NULL, 2300.00, 80, 15, '1 Year Warranty', 0.50, 0, 0, 1, 4.40, 9, 1500, 180, 1, 'Logitech MK270 Price BD', 'Logitech MK270 wireless keyboard mouse combo price in BD.'),

(35, 35, 14, 'Logitech C920 HD Pro Webcam', 'logitech-c920-hd-pro-webcam', 'WTS-ACC-002', '960-001093', 'Full HD 1080p webcam with stereo microphones', 'Logitech C920 HD Pro Webcam captures 1080p video at 30fps with Carl Zeiss optics, autofocus and dual stereo microphones for clear video calls.', '{"resolution":"1080p at 30fps","lens":"Carl Zeiss with autofocus","fov":"78° diagonal","microphone":"Dual stereo","mount":"Universal clip","connectivity":"USB 2.0"}', 7200.00, 6900.00, 6200.00, 35, 5, '2 Years Warranty', 0.16, 0, 1, 0, 4.50, 6, 680, 52, 1, 'Logitech C920 Price BD', 'Logitech C920 HD Pro webcam price in Bangladesh.');

-- ============================================================
-- PRODUCT IMAGES (primary thumbnails)
-- ============================================================
INSERT INTO product_images (product_id, image_path, alt_text, sort_order, is_primary) VALUES
(1,  'uploads/products/asus-tuf-a15.jpg',           'ASUS TUF Gaming A15 FA507NV',           1, 1),
(2,  'uploads/products/hp-victus-15.jpg',           'HP Victus 15 Gaming Laptop',              1, 1),
(3,  'uploads/products/thinkpad-e14.jpg',           'Lenovo ThinkPad E14 Gen 5',               1, 1),
(4,  'uploads/products/dell-latitude-5440.jpg',     'Dell Latitude 5440',                      1, 1),
(5,  'uploads/products/macbook-air-m2.jpg',         'Apple MacBook Air M2',                    1, 1),
(6,  'uploads/products/asus-zenbook-14.jpg',        'ASUS Zenbook 14 OLED',                    1, 1),
(15, 'uploads/products/msi-rtx-4060.jpg',           'MSI RTX 4060 VENTUS 2X',                  1, 1),
(19, 'uploads/products/samsung-odyssey-g5.jpg',     'Samsung Odyssey G5 27',                   1, 1),
(27, 'uploads/products/razer-deathadder-v3.jpg',    'Razer DeathAdder V3',                     1, 1),
(30, 'uploads/products/samsung-galaxy-a55.jpg',     'Samsung Galaxy A55 5G',                   1, 1),
(31, 'uploads/products/iphone-15.jpg',              'Apple iPhone 15 128GB',                   1, 1);

-- ============================================================
-- HERO SLIDERS
-- ============================================================
INSERT INTO sliders (id, title, subtitle, image, link, button_text, sort_order, position, status, starts_at, expires_at) VALUES
(1, 'Gaming Season Sale',        'Up to 15% off on gaming laptops & RTX graphics cards', 'uploads/sliders/hero-gaming-sale.jpg',        '/category/gaming-laptop',  'Shop Gaming',  1, 'hero', 1, '2025-01-01 00:00:00', '2026-12-31 23:59:59'),
(2, 'Build Your Dream PC',       'Latest Intel & AMD processors with expert PC building support', 'uploads/sliders/hero-pc-builder.jpg',   '/pc-builder',              'Start Building', 2, 'hero', 1, '2025-01-01 00:00:00', '2026-12-31 23:59:59'),
(3, 'New iPhone & Samsung Deals','Genuine smartphones with official warranty at best price',    'uploads/sliders/hero-mobile-deals.jpg', '/category/smartphone',     'View Phones',  3, 'hero', 1, '2025-01-01 00:00:00', '2026-12-31 23:59:59');

-- ============================================================
-- BLOG POSTS
-- ============================================================
INSERT INTO blog_posts (id, author_id, title, slug, excerpt, content, featured_image, category, tags, view_count, status, published_at, meta_title, meta_description) VALUES
(1, 1, 'Best Gaming Laptops Under ৳1,00,000 in Bangladesh 2026', 'best-gaming-laptops-under-1-lakh-bangladesh-2026',
 'Looking for an affordable gaming laptop in Bangladesh? Here are our top picks under ৳1 lakh with RTX graphics and high refresh rate displays.',
 '<h2>Top Gaming Laptops Under ৳1,00,000</h2><p>The gaming laptop market in Bangladesh has grown significantly. You no longer need to spend ৳2 lakh to enjoy smooth 1080p gaming. Models like the HP Victus 15 with RTX 4050 and ASUS TUF A15 with RTX 4060 offer excellent value.</p><h3>What to Look For</h3><ul><li>Minimum RTX 4050 or RX 7600M XT graphics</li><li>144Hz display for competitive gaming</li><li>16GB RAM (upgradeable preferred)</li><li>512GB NVMe SSD minimum</li></ul><p>Visit WTS Tech showroom or order online with cash on delivery across Bangladesh.</p>',
 'uploads/blog/gaming-laptops-guide.jpg', 'Buying Guide', 'gaming laptop,budget,bangladesh,rtx', 1250, 'published', '2026-01-15 10:00:00', 'Best Gaming Laptops Under 1 Lakh BD 2026', 'Top gaming laptops under ৳1,00,000 in Bangladesh — expert buying guide from WTS Tech.'),

(2, 1, 'How to Build a Budget Gaming PC in Bangladesh', 'how-to-build-budget-gaming-pc-bangladesh',
 'Step-by-step guide to building a capable 1080p gaming PC for under ৳80,000 using locally available components.',
 '<h2>Build a 1080p Gaming PC Under ৳80,000</h2><p>Building your own PC saves money and lets you customize every component. Here is a proven budget build available at WTS Tech:</p><h3>Recommended Parts</h3><ul><li><strong>CPU:</strong> Intel Core i5-13400F — ৳18,900</li><li><strong>Motherboard:</strong> Gigabyte B760M DS3H — ৳14,200</li><li><strong>RAM:</strong> Corsair 16GB DDR4 3200MHz — ৳5,200</li><li><strong>GPU:</strong> MSI RTX 4060 — ৳44,900</li><li><strong>Storage:</strong> Samsung 990 PRO 1TB — ৳12,800</li></ul><p>Use our online PC Builder tool to check compatibility and estimated wattage before ordering.</p>',
 'uploads/blog/budget-pc-build.jpg', 'PC Building', 'pc build,gaming,budget,bangladesh', 890, 'published', '2026-02-01 14:30:00', 'Budget Gaming PC Build Guide BD', 'Learn how to build a budget gaming PC in Bangladesh with our step-by-step component guide.'),

(3, 1, 'WiFi 6 vs WiFi 6E: Which Router Should You Buy?', 'wifi-6-vs-wifi-6e-router-buying-guide-bangladesh',
 'Confused between WiFi 6 and WiFi 6E routers? We break down the differences and recommend the best options for Bangladeshi homes.',
 '<h2>WiFi 6 vs WiFi 6E Explained</h2><p>WiFi 6 (802.11ax) brought OFDMA and MU-MIMO improvements for crowded networks. WiFi 6E adds a 6GHz band for less interference and higher throughput.</p><h3>Our Recommendation</h3><p>For most Bangladeshi homes and small offices, a quality WiFi 6 router like the TP-Link Archer AX73 at ৳12,500 provides excellent coverage and speed. WiFi 6E is worth considering if you have many 6GHz-capable devices.</p><p>Need help choosing? Contact WTS Tech support at 09678-300400.</p>',
 'uploads/blog/wifi-router-guide.jpg', 'Networking', 'wifi 6,router,networking,bangladesh', 560, 'published', '2026-03-10 09:00:00', 'WiFi 6 vs WiFi 6E Router Guide BD', 'WiFi 6 vs WiFi 6E router comparison and buying guide for Bangladesh homes and offices.');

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
-- SETTINGS (SEO, contact, general)
-- ============================================================
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('site_name',              'WTS Tech',                                                                 'general'),
('site_tagline',           'Leading Computer, Laptop & Gadget Shop in Bangladesh',                     'general'),
('site_description',       'WTS Tech is Bangladesh''s trusted online tech store for laptops, desktops, PC components, monitors, networking, CCTV, gaming gear and gadgets. Best price with genuine warranty.', 'general'),
('site_logo',              'uploads/settings/wts-tech-logo.png',                                       'general'),
('site_favicon',           'uploads/settings/favicon.ico',                                             'general'),
('currency',               'BDT',                                                                      'general'),
('currency_symbol',        '৳',                                                                        'general'),
('timezone',               'Asia/Dhaka',                                                               'general'),
('items_per_page',         '24',                                                                       'general'),
('free_shipping_threshold','5000',                                                                     'general'),
('default_shipping_cost',  '150',                                                                      'general'),
('meta_title',             'WTS Tech — Buy Laptop, PC & Gadget at Best Price in Bangladesh',           'seo'),
('meta_description',       'Shop laptops, gaming PCs, components, monitors, smartphones and accessories at WTS Tech. Genuine products, best price, nationwide delivery across Bangladesh.', 'seo'),
('meta_keywords',          'wts tech, laptop price bd, computer shop dhaka, gaming pc bangladesh, graphics card price, monitor price bd, smartphone bd', 'seo'),
('og_image',               'uploads/settings/wts-tech-og.jpg',                                         'seo'),
('google_analytics_id',    '',                                                                         'seo'),
('google_search_console',  '',                                                                         'seo'),
('robots_txt',             'User-agent: *\nAllow: /\nSitemap: https://wtstech.com.bd/sitemap.xml',     'seo'),
('contact_email',          'support@wtstech.com.bd',                                                     'contact'),
('contact_phone',          '09678-300400',                                                             'contact'),
('contact_whatsapp',       '+8801700000000',                                                           'contact'),
('contact_address',        'Level 5, Multiplan Center, Elephant Road, Dhaka-1205, Bangladesh',         'contact'),
('contact_map_embed',      'https://maps.google.com/?q=Multiplan+Center+Elephant+Road+Dhaka',          'contact'),
('business_hours',         'Sat-Thu: 10:00 AM - 8:00 PM | Fri: 2:30 PM - 8:00 PM',                    'contact'),
('facebook_url',           'https://facebook.com/wtstech',                                             'social'),
('youtube_url',            'https://youtube.com/@wtstech',                                             'social'),
('instagram_url',          'https://instagram.com/wtstech',                                            'social'),
('messenger_url',          'https://m.me/wtstech',                                                     'social'),
('footer_about',           'WTS Tech has been serving Bangladesh since 2015 with genuine computer products, expert advice and reliable after-sales support.', 'general'),
('tax_rate',               '0',                                                                        'general'),
('order_prefix',           'WTS',                                                                      'general'),
('low_stock_alert_email',  'admin@wtstech.com.bd',                                                     'general');

-- ============================================================
-- PRODUCT REVIEWS
-- ============================================================
INSERT INTO product_reviews (product_id, user_id, rating, title, review, is_verified, status, created_at) VALUES
(1,  2, 5, 'Excellent gaming performance', 'Running Cyberpunk 2077 at high settings with 80+ FPS. Build quality is solid and thermals are good. Delivery was fast to Chittagong.', 1, 'approved', '2026-02-10 15:30:00'),
(1,  3, 4, 'Great value for money', 'RTX 4060 at this price is hard to beat in Bangladesh. Only wish it had more SSD storage, but easy to upgrade.', 1, 'approved', '2026-02-18 11:20:00'),
(2,  4, 5, 'Best budget gaming laptop', 'Perfect for PUBG and Valorant at 144Hz. HP build feels premium and battery lasts 5-6 hours for normal use.', 1, 'approved', '2026-03-05 09:45:00'),
(5,  5, 5, 'MacBook Air M2 is amazing', 'Silent, fast, and battery lasts all day. WTS Tech gave genuine Apple product with proper warranty card.', 1, 'approved', '2026-01-22 16:00:00'),
(11, 2, 5, 'Solid mid-range CPU', 'Paired with RTX 4060, no bottleneck at all. Running cool with stock cooler. Genuine Intel box with warranty.', 1, 'approved', '2026-02-28 13:15:00'),
(15, 3, 5, 'RTX 4060 at best price', 'Got this at ৳44,900 during flash sale. Runs all AAA titles at 1080p ultra. WTS Tech packaging was excellent.', 1, 'approved', '2026-03-12 10:30:00'),
(15, 6, 4, 'Good card, loud fans under load', 'Performance is great for the price. Fans get audible during heavy gaming but temperatures stay under 75°C.', 1, 'approved', '2026-03-20 18:45:00'),
(18, 4, 5, 'Blazing fast SSD', 'Boot time under 10 seconds. Samsung genuine product. Best 1TB NVMe deal I found in BD.', 1, 'approved', '2026-02-15 14:20:00'),
(19, 5, 4, 'Great curved gaming monitor', 'Colors are vibrant and 144Hz is smooth. Stand is not height adjustable — used a monitor arm instead.', 1, 'approved', '2026-03-08 12:00:00'),
(22, 6, 5, 'Best WiFi 6 router for home', 'Full house coverage on 3 floors. Setup was easy with TP-Link app. Much better than my old router.', 1, 'approved', '2026-01-30 08:30:00'),
(25, 2, 4, 'Good budget CCTV camera', 'Picture quality is clear in daylight. Night vision works well up to 20 feet. Tapo app is user friendly.', 1, 'approved', '2026-02-25 17:10:00'),
(27, 3, 5, 'Best mouse I have used', 'Lightweight and sensor is incredibly accurate. Battery lasts weeks. Worth every taka.', 1, 'approved', '2026-03-15 20:00:00'),
(30, 4, 4, 'Solid mid-range phone', 'Camera is great, display is smooth at 120Hz. Samsung official warranty confirmed. Recommended!', 1, 'approved', '2026-03-01 11:45:00'),
(31, 5, 5, 'Genuine iPhone at fair price', 'Sealed box with valid Apple warranty. USB-C is a welcome change. WTS Tech is trustworthy.', 1, 'approved', '2026-02-08 15:30:00'),
(34, 6, 4, 'Reliable everyday combo', 'Works perfectly for office work. Keyboard has good key travel. Great value at ৳2,650.', 0, 'approved', '2026-03-18 09:00:00');

-- ============================================================
-- ADMIN PERMISSIONS
-- ============================================================
INSERT INTO permissions (role, permission) VALUES
('super_admin', 'manage_products'),
('super_admin', 'manage_orders'),
('super_admin', 'manage_users'),
('super_admin', 'manage_categories'),
('super_admin', 'manage_settings'),
('super_admin', 'manage_coupons'),
('super_admin', 'manage_blog'),
('super_admin', 'view_reports'),
('admin', 'manage_products'),
('admin', 'manage_orders'),
('admin', 'manage_categories'),
('manager', 'manage_orders'),
('manager', 'view_reports'),
('staff', 'manage_orders');

SET FOREIGN_KEY_CHECKS = 1;
