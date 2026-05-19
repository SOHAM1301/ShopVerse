<?php
// ============================================================
// Home Page
// ============================================================
require_once 'includes/functions.php';
$pageTitle = 'Home';
include 'includes/header.php';

// Get banners
$db = getDB();
$banners = $db->query("SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC")->fetch_all(MYSQLI_ASSOC);

// Get featured products
$featured = getProducts(['featured' => true, 'limit' => 8]);

// Get new arrivals
$newArrivals = getProducts(['limit' => 8]);

// Get categories
$categories = getCategories(true);
?>

<!-- Hero Section -->
<section class="hero-section">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php foreach ($banners as $i => $banner): ?>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach ($banners as $i => $banner): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <div class="hero-slide" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="container">
                        <div class="row align-items-center min-vh-60">
                            <div class="col-lg-6">
                                <span class="hero-badge"><?= getSetting('site_name') ?> Exclusive</span>
                                <h1 class="hero-title"><?= $banner['title'] ?></h1>
                                <p class="hero-subtitle"><?= $banner['subtitle'] ?></p>
                                <a href="<?= $banner['link'] ?: 'shop.php' ?>" class="btn btn-light btn-lg hero-btn">
                                    <?= $banner['btn_text'] ?: 'Shop Now' ?> <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Features Bar -->
<section class="features-bar">
    <div class="container">
        <div class="row g-3">
            <div class="col-lg-3 col-6">
                <div class="feature-card">
                    <i class="fas fa-truck-fast"></i>
                    <div><strong>Free Shipping</strong><br><small>Orders over $75</small></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="feature-card">
                    <i class="fas fa-shield-halved"></i>
                    <div><strong>Secure Payment</strong><br><small>100% Protected</small></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="feature-card">
                    <i class="fas fa-rotate-left"></i>
                    <div><strong>Easy Returns</strong><br><small>30 day returns</small></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="feature-card">
                    <i class="fas fa-headset"></i>
                    <div><strong>24/7 Support</strong><br><small>Dedicated Support</small></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Shop by Category</h2>
            <p>Browse our curated collection of categories</p>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
            <div class="col-lg-2 col-md-4 col-6">
                <a href="shop.php?category=<?= $cat['id'] ?>" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-<?= match($cat['slug']) {
                            'electronics' => 'laptop',
                            'clothing' => 'tshirt',
                            'home-living' => 'couch',
                            'sports-outdoors' => 'dumbbell',
                            'books' => 'book',
                            'beauty-health' => 'spa',
                            default => 'tag'
                        } ?>"></i>
                    </div>
                    <h6><?= $cat['name'] ?></h6>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <h2>Featured Products</h2>
            <p>Hand-picked products just for you</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $product): ?>
            <div class="col-lg-3 col-md-4 col-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="assets/images/<?= $product['image'] ?: 'placeholder.png' ?>" alt="<?= $product['name'] ?>" loading="lazy">
                        <div class="product-actions">
                            <button class="action-btn add-to-cart" data-id="<?= $product['id'] ?>" title="Add to Cart"><i class="fas fa-shopping-cart"></i></button>
                            <button class="action-btn add-to-wishlist" data-id="<?= $product['id'] ?>" title="Add to Wishlist"><i class="fas fa-heart"></i></button>
                            <a href="product.php?id=<?= $product['id'] ?>" class="action-btn" title="Quick View"><i class="fas fa-eye"></i></a>
                        </div>
                        <?php if ($product['compare_price'] > $product['price']): ?>
                        <span class="product-badge">-<?= round((1 - $product['price'] / $product['compare_price']) * 100) ?>%</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?= $product['category_name'] ?? 'General' ?></span>
                        <h6 class="product-title"><a href="product.php?id=<?= $product['id'] ?>"><?= $product['name'] ?></a></h6>
                        <div class="product-price">
                            <span class="current-price"><?= formatPrice($product['price']) ?></span>
                            <?php if ($product['compare_price']): ?>
                            <span class="old-price"><?= formatPrice($product['compare_price']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Promo Banner -->
<section class="promo-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span class="promo-badge">Limited Offer</span>
                <h2 class="promo-title">Summer Sale Up to 50% Off</h2>
                <p class="promo-text">Grab the hottest deals on electronics, fashion, and more. Hurry, offers end soon!</p>
                <div class="countdown" id="saleCountdown">
                    <div class="countdown-item"><span class="count-num" id="days">00</span><span>Days</span></div>
                    <div class="countdown-item"><span class="count-num" id="hours">00</span><span>Hours</span></div>
                    <div class="countdown-item"><span class="count-num" id="minutes">00</span><span>Mins</span></div>
                    <div class="countdown-item"><span class="count-num" id="seconds">00</span><span>Secs</span></div>
                </div>
                <a href="shop.php" class="btn btn-light btn-lg mt-3">Shop Sale <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="assets/images/promo-image.png" alt="Summer Sale" class="promo-image img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-header">
            <h2>New Arrivals</h2>
            <p>Check out our latest products</p>
        </div>
        <div class="row g-4">
            <?php foreach ($newArrivals as $product): ?>
            <div class="col-lg-3 col-md-4 col-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="assets/images/<?= $product['image'] ?: 'placeholder.png' ?>" alt="<?= $product['name'] ?>" loading="lazy">
                        <div class="product-actions">
                            <button class="action-btn add-to-cart" data-id="<?= $product['id'] ?>"><i class="fas fa-shopping-cart"></i></button>
                            <button class="action-btn add-to-wishlist" data-id="<?= $product['id'] ?>"><i class="fas fa-heart"></i></button>
                            <a href="product.php?id=<?= $product['id'] ?>" class="action-btn"><i class="fas fa-eye"></i></a>
                        </div>
                        <span class="product-badge new-badge">New</span>
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?= $product['category_name'] ?? 'General' ?></span>
                        <h6 class="product-title"><a href="product.php?id=<?= $product['id'] ?>"><?= $product['name'] ?></a></h6>
                        <div class="product-price">
                            <span class="current-price"><?= formatPrice($product['price']) ?></span>
                            <?php if ($product['compare_price']): ?>
                            <span class="old-price"><?= formatPrice($product['compare_price']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-wrapper">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h3 class="newsletter-title">Subscribe to Our Newsletter</h3>
                    <p class="newsletter-text">Get the latest updates on new products and upcoming sales</p>
                </div>
                <div class="col-lg-5">
                    <form id="newsletterForm" class="newsletter-form">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Enter your email" required>
                            <button class="btn btn-primary" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
