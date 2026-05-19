# ShopVerse E-Commerce Website

A fully functional e-commerce web application built with PHP, MySQL, Bootstrap 5, and JavaScript.

## Features

- User registration, login, and authentication
- Product catalog with category filtering, price range, and search
- Product details page with multiple images
- Shopping cart with AJAX add/remove/update
- Wishlist management
- Coupon code system
- Order placement and tracking
- Admin panel (products, categories, orders, users, coupons, banners, settings)
- Dark/Light theme toggle
- Responsive design (mobile-friendly)
- Live AJAX search

## Tech Stack

| Layer     | Technology                     |
|-----------|--------------------------------|
| Frontend  | HTML5, CSS3, JavaScript/jQuery |
| Framework | Bootstrap 5.3, Font Awesome 6  |
| Backend   | PHP 8.0+ with MySQLi           |
| Database  | MySQL 5.7+ / MariaDB           |
| Server    | Apache (XAMPP)                 |

## Installation

### 1. Install XAMPP
Download and install XAMPP from [apachefriends.org](https://www.apachefriends.org/).

### 2. Setup Project
```bash
# Copy project folder to XAMPP htdocs
C:\xampp\htdocs\php.ai.project\
```

### 3. Database Setup
1. Start Apache and MySQL from XAMPP Control Panel
2. Open http://localhost/phpmyadmin
3. Import `database.sql` from the project root
4. This creates `ecommerce_db` with all tables and sample data

### 4. Access the Application
| Site        | URL                                    |
|-------------|----------------------------------------|
| Frontend    | http://localhost/php.ai.project        |
| Admin Panel | http://localhost/php.ai.project/admin  |

### 5. Login Credentials
| Role  | Email              | Password |
|-------|--------------------|----------|
| Admin | admin@shop.com     | admin123 |
| Admin | admin2@shop.com    | admin123 |
| User  | john@example.com   | user123  |

## Database Structure (12 Tables)

| Table              | Purpose                      |
|--------------------|------------------------------|
| users              | Customer accounts            |
| admin_users        | Admin panel access           |
| categories         | Product categories           |
| products           | Product catalog              |
| product_images     | Multiple images per product  |
| cart               | Shopping cart items          |
| orders             | Order records                |
| order_items        | Individual line items        |
| wishlist           | Saved products               |
| coupons            | Discount codes               |
| banners            | Homepage hero banners        |
| settings           | Site configuration           |

## Directory Structure

```
/
├── config/database.php      # Database connection
├── includes/
│   ├── functions.php        # Core functions
│   ├── header.php           # Site header + nav
│   └── footer.php           # Site footer + scripts
├── admin/                   # Admin panel
│   ├── index.php            # Admin login
│   ├── dashboard.php        # Admin dashboard
│   ├── products.php         # Product CRUD
│   ├── categories.php       # Category management
│   ├── orders.php           # Order management
│   ├── users.php            # User management
│   ├── coupons.php          # Coupon management
│   ├── banners.php          # Banner management
│   ├── settings.php         # Site settings
│   └── messages.php         # Contact messages
├── assets/
│   ├── css/style.css        # Frontend styles
│   ├── js/main.js           # Frontend JavaScript
│   └── images/              # Product images
├── ajax/
│   ├── cart.php             # Cart AJAX handler
│   ├── wishlist.php         # Wishlist AJAX handler
│   └── search.php           # Live search AJAX
├── index.php                # Homepage
├── shop.php                 # Product listing
├── product.php              # Product details
├── cart.php                 # Shopping cart
├── checkout.php             # Checkout process
├── login.php                # User login
├── register.php             # User registration
├── orders.php               # Order history
├── order-tracking.php       # Order tracking
├── wishlist.php             # Wishlist page
├── categories.php           # Categories page
├── contact.php              # Contact form
├── about.php                # About page
├── dashboard.php            # User dashboard
└── database.sql             # Database schema + sample data
```

## Product Categories (70+ Products)

| Category        | Count | Color   |
|-----------------|-------|---------|
| Electronics     | 12    | Blue    |
| Clothing        | 12    | Pink    |
| Home & Living   | 12    | Amber   |
| Sports & Outdoor| 12    | Green   |
| Books           | 11    | Purple  |
| Beauty & Health | 11    | Rose    |

## Security

- Bcrypt password hashing
- Prepared SQL statements (prevents injection)
- XSS protection (htmlspecialchars)
- Session-based authentication
- Admin/user access separation
- Input sanitization and validation
