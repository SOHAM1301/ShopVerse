<?php
// ============================================================
// Product Details Page
// ============================================================
require_once 'includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$product = getProduct($id);

if (!$product) {
    $_SESSION['error'] = 'Product not found.';
    redirect('shop.php');
}

$images = getProductImages($id);
$relatedProducts = getRelatedProducts($product['category_id'], $id);
$pageTitle = $product['name'];

include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="shop.php">Shop</a></li>
                <li class="breadcrumb-item"><a href="shop.php?category=<?= $product['category_id'] ?>"><?= $product['category_name'] ?></a></li>
                <li class="breadcrumb-item active"><?= $product['name'] ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="product-details-wrapper">
            <div class="row g-5">
                <!-- Product Images -->
                <div class="col-lg-6">
                    <div class="product-gallery">
                        <div class="main-image">
                            <img src="assets/images/<?= $images[0]['image_path'] ?? 'placeholder.png' ?>" alt="<?= $product['name'] ?>" id="mainProductImage">
                        </div>
                        <?php if (count($images) > 1): ?>
                        <div class="thumbnails">
                            <?php foreach ($images as $img): ?>
                            <div class="thumb-item <?= $img['is_primary'] ? 'active' : '' ?>" onclick="changeImage(this, 'assets/images/<?= $img['image_path'] ?>')">
                                <img src="assets/images/<?= $img['image_path'] ?>" alt="Thumbnail">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <div class="product-detail-info">
                        <span class="product-category"><?= $product['category_name'] ?></span>
                        <h1 class="product-title"><?= $product['name'] ?></h1>

                        <!-- Rating -->
                        <div class="product-rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5 - 128 reviews)</span>
                        </div>

                        <!-- Price -->
                        <div class="product-price-lg mb-3">
                            <span class="current-price"><?= formatPrice($product['price']) ?></span>
                            <?php if ($product['compare_price']): ?>
                            <span class="old-price"><?= formatPrice($product['compare_price']) ?></span>
                            <span class="discount-badge">Save <?= formatPrice($product['compare_price'] - $product['price']) ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Short Description -->
                        <p class="product-desc"><?= $product['short_description'] ?: $product['description'] ?></p>

                        <!-- Stock Status -->
                        <div class="stock-status mb-3">
                            <?php if ($product['stock_quantity'] > 0): ?>
                            <span class="in-stock"><i class="fas fa-check-circle"></i> In Stock (<?= $product['stock_quantity'] ?> units)</span>
                            <?php else: ?>
                            <span class="out-of-stock"><i class="fas fa-times-circle"></i> Out of Stock</span>
                            <?php endif; ?>
                        </div>

                        <!-- Quantity & Add to Cart -->
                        <?php if ($product['stock_quantity'] > 0): ?>
                        <div class="product-actions-lg">
                            <div class="quantity-selector">
                                <button class="qty-btn" onclick="updateQuantity(-1)">-</button>
                                <input type="number" id="quantity" value="1" min="1" max="<?= $product['stock_quantity'] ?>">
                                <button class="qty-btn" onclick="updateQuantity(1)">+</button>
                            </div>
                            <button class="btn btn-primary btn-lg flex-grow-1 add-to-cart" data-id="<?= $product['id'] ?>">
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </button>
                            <button class="btn btn-outline-danger btn-lg add-to-wishlist" data-id="<?= $product['id'] ?>">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                        <?php endif; ?>

                        <!-- Product Meta -->
                        <div class="product-meta mt-4">
                            <div class="meta-item">
                                <span>SKU:</span> <?= $product['sku'] ?: 'N/A' ?>
                            </div>
                            <div class="meta-item">
                                <span>Category:</span> <?= $product['category_name'] ?>
                            </div>
                            <div class="meta-item">
                                <span>Share:</span>
                                <a href="#" class="share-link"><i class="fab fa-facebook"></i></a>
                                <a href="#" class="share-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="share-link"><i class="fab fa-pinterest"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Tabs -->
            <div class="product-tabs mt-5">
                <ul class="nav nav-tabs" id="productTabs">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#description">Description</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">Reviews (128)</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#shipping-info">Shipping Info</button></li>
                </ul>
                <div class="tab-content p-4">
                    <div class="tab-pane fade show active" id="description">
                        <p><?= nl2br($product['description']) ?></p>
                    </div>
                    <div class="tab-pane fade" id="reviews">
                        <p>Customer reviews will appear here.</p>
                    </div>
                    <div class="tab-pane fade" id="shipping-info">
                        <h6>Shipping Policy</h6>
                        <ul>
                            <li>Free shipping on orders over $75</li>
                            <li>Standard delivery: 5-7 business days</li>
                            <li>Express delivery: 2-3 business days</li>
                            <li>International shipping available</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($relatedProducts)): ?>
            <div class="related-products mt-5">
                <h3 class="mb-4">Related Products</h3>
                <div class="row g-4">
                    <?php foreach ($relatedProducts as $rp): ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="assets/images/<?= $rp['image'] ?: 'placeholder.png' ?>" alt="<?= $rp['name'] ?>">
                                <div class="product-actions">
                                    <button class="action-btn add-to-cart" data-id="<?= $rp['id'] ?>"><i class="fas fa-shopping-cart"></i></button>
                                    <a href="product.php?id=<?= $rp['id'] ?>" class="action-btn"><i class="fas fa-eye"></i></a>
                                </div>
                            </div>
                            <div class="product-info">
                                <h6 class="product-title"><a href="product.php?id=<?= $rp['id'] ?>"><?= $rp['name'] ?></a></h6>
                                <div class="product-price">
                                    <span class="current-price"><?= formatPrice($rp['price']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
function changeImage(el, src) {
    document.getElementById('mainProductImage').src = src;
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}
function updateQuantity(change) {
    const input = document.getElementById('quantity');
    let val = parseInt(input.value) + change;
    if (val < 1) val = 1;
    if (val > <?= $product['stock_quantity'] ?>) val = <?= $product['stock_quantity'] ?>;
    input.value = val;
}
</script>

<?php include 'includes/footer.php'; ?>
