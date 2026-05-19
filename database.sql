-- ============================================================
-- E-Commerce Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ecommerce_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ecommerce_db`;

-- -----------------------------------------------------------
-- Users Table
-- -----------------------------------------------------------
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `is_verified` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `email_idx` (`email`),
  KEY `is_active_idx` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Categories Table
-- -----------------------------------------------------------
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `slug_idx` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Products Table
-- -----------------------------------------------------------
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `compare_price` decimal(10,2) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `sku` varchar(50) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(500) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `slug_idx` (`slug`),
  KEY `category_id_idx` (`category_id`),
  KEY `is_featured_idx` (`is_featured`),
  KEY `is_active_idx` (`is_active`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Product Images Table (multiple images per product)
-- -----------------------------------------------------------
CREATE TABLE `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id_idx` (`product_id`),
  CONSTRAINT `fk_pi_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Cart Table
-- -----------------------------------------------------------
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id_idx` (`user_id`),
  KEY `product_id_idx` (`product_id`),
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Orders Table
-- -----------------------------------------------------------
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) NOT NULL UNIQUE,
  `user_id` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping` decimal(10,2) DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `coupon_code` varchar(50) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` enum('pending','completed','failed','refunded') DEFAULT 'pending',
  `order_status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_name` varchar(100) DEFAULT NULL,
  `shipping_email` varchar(100) DEFAULT NULL,
  `shipping_phone` varchar(20) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `shipping_city` varchar(100) DEFAULT NULL,
  `shipping_state` varchar(100) DEFAULT NULL,
  `shipping_zip` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `invoice_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_number_idx` (`order_number`),
  KEY `user_id_idx` (`user_id`),
  KEY `order_status_idx` (`order_status`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Order Items Table
-- -----------------------------------------------------------
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id_idx` (`order_id`),
  CONSTRAINT `fk_oi_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Wishlist Table
-- -----------------------------------------------------------
CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_product_unique` (`user_id`,`product_id`),
  KEY `product_id_idx` (`product_id`),
  CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Coupons Table
-- -----------------------------------------------------------
CREATE TABLE `coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL UNIQUE,
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) DEFAULT 0.00,
  `max_uses` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `expiry_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `code_idx` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Reviews Table
-- -----------------------------------------------------------
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL CHECK (`rating` >= 1 AND `rating` <= 5),
  `comment` text DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id_idx` (`product_id`),
  KEY `user_id_idx` (`user_id`),
  CONSTRAINT `fk_review_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Banners Table
-- -----------------------------------------------------------
CREATE TABLE `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `subtitle` varchar(500) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `btn_text` varchar(50) DEFAULT 'Shop Now',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Site Settings Table
-- -----------------------------------------------------------
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key_name` varchar(100) NOT NULL UNIQUE,
  `value` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `key_name_idx` (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Admin Users Table
-- -----------------------------------------------------------
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin') DEFAULT 'admin',
  `avatar` varchar(255) DEFAULT 'default-admin.png',
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `email_idx` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Password Resets Table
-- -----------------------------------------------------------
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `email_idx` (`email`),
  KEY `token_idx` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------
-- Contact Messages Table
-- -----------------------------------------------------------
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Insert default admin user (password: admin123)
INSERT INTO `admin_users` (`name`, `email`, `password`, `role`) VALUES
('Super Admin', 'admin@shop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- Insert sample categories
INSERT INTO `categories` (`name`, `slug`, `description`, `is_active`) VALUES
('Electronics', 'electronics', 'Latest gadgets and electronic devices', 1),
('Clothing', 'clothing', 'Trendy fashion and apparel', 1),
('Home & Living', 'home-living', 'Beautiful home decor and essentials', 1),
('Sports & Outdoors', 'sports-outdoors', 'Sports equipment and outdoor gear', 1),
('Books', 'books', 'Books across all genres', 1),
('Beauty & Health', 'beauty-health', 'Beauty products and health essentials', 1);

-- Insert sample products
INSERT INTO `products` (`name`, `slug`, `description`, `short_description`, `price`, `compare_price`, `category_id`, `stock_quantity`, `sku`, `is_featured`, `is_active`) VALUES
('Wireless Bluetooth Headphones', 'wireless-bluetooth-headphones', 'Premium wireless headphones with active noise cancellation, 30-hour battery life, and crystal-clear sound quality. Features comfortable over-ear design with memory foam cushions.', 'Premium noise-cancelling wireless headphones with 30hr battery', 129.99, 159.99, 1, 50, 'ELEC-001', 1, 1),
('Smart Watch Pro', 'smart-watch-pro', 'Advanced smartwatch with health monitoring, GPS tracking, heart rate sensor, and 7-day battery life. Water resistant to 50 meters.', 'Advanced smartwatch with health monitoring and GPS', 249.99, 299.99, 1, 30, 'ELEC-002', 1, 1),
('Classic Denim Jacket', 'classic-denim-jacket', 'Timeless denim jacket crafted from premium cotton denim. Features a regular fit with button closure, chest pockets, and adjustable waist tabs.', 'Timeless premium denim jacket with regular fit', 89.99, 119.99, 2, 100, 'CLTH-001', 1, 1),
('Running Shoes Ultra', 'running-shoes-ultra', 'Professional running shoes with responsive cushioning, breathable mesh upper, and durable rubber outsole. Designed for maximum performance.', 'Professional running shoes with responsive cushioning', 149.99, 189.99, 2, 75, 'CLTH-002', 1, 1),
('Minimalist Desk Lamp', 'minimalist-desk-lamp', 'Elegant LED desk lamp with adjustable brightness and color temperature. Touch controls and USB charging port included.', 'Elegant LED desk lamp with adjustable brightness', 49.99, 69.99, 3, 120, 'HOME-001', 0, 1),
('Ceramic Plant Pot Set', 'ceramic-plant-pot-set', 'Set of 3 handcrafted ceramic plant pots with minimalist design. Perfect for succulents and small indoor plants.', 'Set of 3 handcrafted ceramic plant pots', 34.99, 44.99, 3, 200, 'HOME-002', 0, 1),
('Yoga Mat Premium', 'yoga-mat-premium', 'Extra thick premium yoga mat with non-slip surface. Includes carrying strap and alignment lines.', 'Extra thick premium yoga mat with non-slip surface', 39.99, 54.99, 4, 150, 'SPRT-001', 1, 1),
('Resistance Bands Set', 'resistance-bands-set', 'Complete set of 5 resistance bands with different tension levels. Includes door anchor, handles, and carrying bag.', 'Complete set of 5 resistance bands', 24.99, 34.99, 4, 180, 'SPRT-002', 0, 1),
('The Art of Coding', 'the-art-of-coding', 'A comprehensive guide to modern software development practices, design patterns, and clean code principles.', 'A comprehensive guide to modern software development', 29.99, 39.99, 5, 300, 'BOOK-001', 1, 1),
('Organic Face Serum', 'organic-face-serum', 'Natural organic face serum with vitamin C and hyaluronic acid. For radiant and hydrated skin.', 'Natural organic face serum with vitamin C', 19.99, 29.99, 6, 90, 'BEAU-001', 1, 1);

-- Insert product images
INSERT INTO `product_images` (`product_id`, `image_path`, `is_primary`, `sort_order`) VALUES
(1, 'uploads/products/headphones-1.jpg', 1, 1),
(1, 'uploads/products/headphones-2.jpg', 0, 2),
(2, 'uploads/products/watch-1.jpg', 1, 1),
(2, 'uploads/products/watch-2.jpg', 0, 2),
(3, 'uploads/products/jacket-1.jpg', 1, 1),
(3, 'uploads/products/jacket-2.jpg', 0, 2),
(4, 'uploads/products/shoes-1.jpg', 1, 1),
(4, 'uploads/products/shoes-2.jpg', 0, 2),
(5, 'uploads/products/lamp-1.jpg', 1, 1),
(6, 'uploads/products/pot-1.jpg', 1, 1),
(7, 'uploads/products/yoga-1.jpg', 1, 1),
(8, 'uploads/products/bands-1.jpg', 1, 1),
(9, 'uploads/products/book-1.jpg', 1, 1),
(10, 'uploads/products/serum-1.jpg', 1, 1);

-- Insert sample coupons
INSERT INTO `coupons` (`code`, `type`, `value`, `min_order_amount`, `max_uses`, `expiry_date`, `is_active`) VALUES
('WELCOME10', 'percentage', 10.00, 50.00, 100, '2026-12-31', 1),
('SAVE20', 'fixed', 20.00, 100.00, 50, '2026-12-31', 1),
('FREESHIP', 'fixed', 0.00, 75.00, 200, '2026-12-31', 1);

-- Insert site settings
INSERT INTO `settings` (`key_name`, `value`) VALUES
('site_name', 'ShopVerse'),
('site_tagline', 'Your Premium Shopping Destination'),
('site_email', 'support@shopverse.com'),
('site_phone', '+1 (555) 123-4567'),
('site_address', '123 Commerce Street, New York, NY 10001'),
('currency', 'USD'),
('currency_symbol', '$'),
('shipping_fee', '5.99'),
('free_shipping_min', '75.00'),
('tax_rate', '8.00'),
('facebook_url', 'https://facebook.com/shopverse'),
('twitter_url', 'https://twitter.com/shopverse'),
('instagram_url', 'https://instagram.com/shopverse'),
('youtube_url', 'https://youtube.com/@shopverse'),
('logo', 'logo.png'),
('favicon', 'favicon.ico'),
('footer_text', '© 2026 ShopVerse. All rights reserved.');

-- Insert sample banners
INSERT INTO `banners` (`title`, `subtitle`, `image`, `link`, `btn_text`, `sort_order`, `is_active`) VALUES
('Summer Sale 2026', 'Get up to 50% off on trending products. Limited time offer!', 'uploads/banner-1.jpg', 'shop.php', 'Shop Now', 1, 1),
('New Arrivals', 'Discover the latest collection of premium products', 'uploads/banner-2.jpg', 'shop.php?sort=newest', 'Explore', 2, 1);

-- Insert sample user (password: user123)
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `address`, `city`, `state`, `zip`, `is_verified`, `is_active`) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 555-123-4567', '456 Oak Avenue', 'New York', 'NY', '10001', 1, 1);
