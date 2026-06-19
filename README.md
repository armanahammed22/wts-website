<<<<<<< HEAD
# WTS Tech eCommerce

A full-stack eCommerce platform inspired by Star Tech Bangladesh's design structure and user experience. Built with PHP 8+ MVC architecture, optimized for cPanel shared hosting.

## Tech Stack

- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend:** PHP 8+ (Custom MVC)
- **Database:** MySQL 8.0+
- **Hosting:** cPanel compatible (no Node.js required)

## Features

### Storefront
- Star Tech-inspired UI with sticky header, mega menu, orange accent theme
- Dark/light mode toggle
- Hero slider, flash sale, featured categories & products
- Category-wise product sections (Laptop, Desktop, Components, CCTV, etc.)
- Product detail with image gallery, zoom, variations, specs, reviews, Q&A
- AJAX live search with suggestions
- Advanced filtering (brand, price, stock, rating)
- Cart, wishlist, compare products
- PC Builder tool
- Guest checkout support

### Customer Panel
- Register/login with email verification
- Password reset
- Order history & tracking
- Wishlist & addresses
- Support tickets
- Profile settings

### Admin Panel
- Dashboard with KPI cards
- Product, category, brand management
- Order management with status updates
- Customer management
- Coupon & slider management
- Blog & support ticket management
- SEO settings & sitemap generation

### Payments
- Cash on Delivery
- SSLCommerz (Card/Mobile Banking)
- bKash, Nagad, Rocket
- Manual bank transfer

### Security
- CSRF protection on all forms
- PDO prepared statements (SQL injection protection)
- Password hashing (bcrypt)
- Security headers via .htaccess
- Session security (httponly, samesite)

## Installation (cPanel)

### 1. Upload Files
Upload all project files to your hosting. Set document root to the `public/` folder, or use the root `.htaccess` redirect.

### 2. Create Database
In cPanel → MySQL Databases:
- Create database: `wts_ecommerce`
- Create user and assign to database

### 3. Import Database
```bash
mysql -u username -p wts_ecommerce < database/schema.sql
mysql -u username -p wts_ecommerce < database/seed.sql
```

Or use phpMyAdmin to import both SQL files.

### 4. Configure Environment
Copy `.env.example` to `.env` and update:
```
APP_URL=https://yourdomain.com
DB_HOST=localhost
DB_DATABASE=wts_ecommerce
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### 5. Set Permissions
```bash
chmod 755 storage/cache
chmod 755 public/uploads
```

### 6. Default Login
- **Admin:** admin@wtstech.com.bd / Admin@123
- **Customer:** (see seed.sql for sample accounts)

## Project Structure

```
├── app/
│   ├── Controllers/     # Route handlers
│   ├── Core/            # Framework (Router, DB, Auth, Cart)
│   ├── Models/          # Database models
│   ├── Views/           # PHP templates
│   ├── Helpers/         # Utility functions
│   └── Middleware/       # Auth, Admin guards
├── config/              # App, database, payment config
├── database/            # Schema & seed data
├── public/              # Web root (document root)
│   ├── assets/          # CSS, JS, images
│   ├── uploads/         # Product images
│   └── index.php        # Front controller
├── routes/              # Route definitions
└── storage/cache/       # File-based cache
```

## SEO

- Clean URLs via `.htaccess` rewrite rules
- Auto-generated sitemap at `/sitemap.xml`
- Meta title/description per product & category
- Semantic HTML structure

## Payment Gateway Setup

Configure in `.env`:
```
SSL_STORE_ID=your_store_id
SSL_STORE_PASSWORD=your_password
SSL_SANDBOX=true

BKASH_USERNAME=your_username
BKASH_PASSWORD=your_password
BKASH_APP_KEY=your_app_key
BKASH_APP_SECRET=your_app_secret
```

## License

Proprietary - WTS Tech Ltd.
=======

>>>>>>> 958fd0a9369b1157cd46dc1060e1320ba8cd5942
