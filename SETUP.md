# ShopVerse E-Commerce Website - Setup Guide

## Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for .htaccess)

## Installation Steps

### 1. Database Setup
1. Open phpMyAdmin or your MySQL client
2. Run the `database.sql` file located in the project root to create the database and tables:
   ```
   mysql -u root -p < database.sql
   ```
   Or import `database.sql` via phpMyAdmin

### 2. Configure Database Connection
Edit `config/database.php` and update the database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Your MySQL username
define('DB_PASS', '');          // Your MySQL password
define('DB_NAME', 'ecommerce_db');
```

### 3. Directory Permissions
Ensure the following directories have write permissions:
- `assets/uploads/` - for product images and banners
- `assets/uploads/products/` - for product images

### 4. Access the Website
- **Frontend**: http://localhost/php.ai.project/
- **Admin Panel**: http://localhost/php.ai.project/admin/

### 5. Default Login Credentials

**Admin Panel:**
- Email: admin@shop.com
- Password: admin123

**Test User:**
- Email: john@example.com
- Password: user123

## Project Structure
```
php.ai.project/
├── admin/           # Admin Panel
│   ├── assets/      # Admin CSS/JS
│   ├── includes/    # Admin header/footer
│   ├── dashboard.php
│   ├── products.php
│   ├── categories.php
│   ├── orders.php
│   ├── users.php
│   ├── coupons.php
│   ├── settings.php
│   ├── banners.php
│   ├── messages.php
│   └── index.php    # Admin Login
├── ajax/            # AJAX Handlers
├── assets/
│   ├── css/         # Stylesheets
│   ├── js/          # JavaScript
│   ├── images/      # Images & SVGs
│   └── uploads/     # User uploads
├── config/          # Database config
├── includes/        # Core includes (header, footer, functions)
├── user/            # User-specific pages
├── index.php        # Home Page
├── shop.php         # Product Listing
├── product.php      # Product Details
├── cart.php         # Shopping Cart
├── checkout.php     # Checkout
├── login.php        # User Login
├── register.php     # User Registration
├── dashboard.php    # User Dashboard
├── orders.php       # User Orders
├── order-details.php
├── order-tracking.php
├── wishlist.php
├── categories.php
├── contact.php
├── about.php
├── logout.php
├── database.sql     # Database schema
└── .htaccess        # Apache config
```

## Features
- ✅ Modern responsive frontend (Bootstrap 5)
- ✅ Product listing with filters
- ✅ Shopping cart & checkout
- ✅ User authentication
- ✅ Wishlist functionality
- ✅ Coupon/discount system
- ✅ Admin dashboard with analytics
- ✅ Product & category management
- ✅ Order management
- ✅ User management
- ✅ Coupon management
- ✅ Banner management
- ✅ Contact messages
- ✅ Site settings
- ✅ Order tracking
- ✅ AJAX cart & wishlist
- ✅ SEO-friendly structure
- ✅ Dark/light modern UI
- ✅ Mobile optimized
