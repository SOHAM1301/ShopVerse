<?php
// ============================================================
// About Us Page
// ============================================================
require_once 'includes/functions.php';
$pageTitle = 'About Us';
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>About Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">About</li>
            </ol>
        </nav>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <img src="assets/images/about-us.svg" alt="About Us" class="img-fluid">
            </div>
            <div class="col-lg-6">
                <span class="section-subtitle">Who We Are</span>
                <h2>Your Trusted <span class="highlight">Shopping Destination</span></h2>
                <p><?= getSetting('site_name') ?> is a premier online marketplace offering a curated selection of high-quality products across multiple categories. We are committed to providing an exceptional shopping experience with the best prices, fast shipping, and outstanding customer service.</p>
                <p>Founded with a vision to make quality products accessible to everyone, we partner with trusted brands and manufacturers to bring you the latest trends and timeless essentials.</p>

                <div class="row g-3 mt-4">
                    <div class="col-sm-4">
                        <div class="about-stat">
                            <h3>10K+</h3>
                            <p>Happy Customers</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="about-stat">
                            <h3>500+</h3>
                            <p>Products</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="about-stat">
                            <h3>50+</h3>
                            <p>Brand Partners</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="values-section mt-5">
            <h2 class="text-center mb-5">Why Choose Us</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="value-card">
                        <i class="fas fa-medal"></i>
                        <h5>Quality Products</h5>
                        <p>We carefully select every product to ensure the highest quality standards.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-card">
                        <i class="fas fa-truck-fast"></i>
                        <h5>Fast Delivery</h5>
                        <p>Free shipping on orders over $75 with express delivery options available.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-card">
                        <i class="fas fa-headset"></i>
                        <h5>24/7 Support</h5>
                        <p>Our dedicated support team is always ready to help you.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
