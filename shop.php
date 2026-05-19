<?php
// ============================================================
// Shop / Product Listing Page
// ============================================================
require_once 'includes/functions.php';
$pageTitle = 'Shop';

$filters = [
    'category' => $_GET['category'] ?? null,
    'search' => $_GET['search'] ?? null,
    'sort' => $_GET['sort'] ?? 'newest',
    'min_price' => $_GET['min_price'] ?? null,
    'max_price' => $_GET['max_price'] ?? null,
];

$products = getProducts($filters);
$categories = getCategories(true);

include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Shop</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Shop</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <div class="filter-section">
                        <h5 class="filter-title">Categories</h5>
                        <div class="filter-options">
                            <a href="shop.php" class="filter-link <?= !$filters['category'] ? 'active' : '' ?>">All Categories</a>
                            <?php foreach ($categories as $cat): ?>
                            <a href="shop.php?category=<?= $cat['id'] ?>&sort=<?= $filters['sort'] ?>" class="filter-link <?= $filters['category'] == $cat['id'] ? 'active' : '' ?>">
                                <?= $cat['name'] ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="filter-section">
                        <h5 class="filter-title">Price Range</h5>
                        <div class="price-range">
                            <div class="d-flex gap-2">
                                <input type="number" class="form-control form-control-sm" placeholder="Min" id="priceMin" value="<?= $filters['min_price'] ?>">
                                <input type="number" class="form-control form-control-sm" placeholder="Max" id="priceMax" value="<?= $filters['max_price'] ?>">
                            </div>
                            <button class="btn btn-primary btn-sm w-100 mt-2" id="priceFilterBtn">Filter</button>
                        </div>
                    </div>
                    <div class="filter-section">
                        <h5 class="filter-title">Sort By</h5>
                        <select class="form-select" id="sortSelect" onchange="window.location.href='shop.php?sort='+this.value<?= $filters['category'] ? '+&category='.$filters['category'] : '' ?>">
                            <option value="newest" <?= $filters['sort'] == 'newest' ? 'selected' : '' ?>>Newest First</option>
                            <option value="price-low" <?= $filters['sort'] == 'price-low' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price-high" <?= $filters['sort'] == 'price-high' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="name" <?= $filters['sort'] == 'name' ? 'selected' : '' ?>>Name: A-Z</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <?php if (isset($filters['search'])): ?>
                <div class="search-info mb-4">
                    <h5>Search results for: "<?= sanitize($filters['search']) ?>"</h5>
                    <p class="text-muted"><?= count($products) ?> product(s) found</p>
                </div>
                <?php endif; ?>

                <?php if (empty($products)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h4>No Products Found</h4>
                    <p class="text-muted">Try adjusting your search or filter criteria</p>
                    <a href="shop.php" class="btn btn-primary">Clear Filters</a>
                </div>
                <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                    <div class="col-lg-4 col-md-6 col-6">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="assets/images/<?= $product['image'] ?: 'placeholder.png' ?>" alt="<?= $product['name'] ?>" loading="lazy">
                                <div class="product-actions">
                                    <button class="action-btn add-to-cart" data-id="<?= $product['id'] ?>"><i class="fas fa-shopping-cart"></i></button>
                                    <button class="action-btn add-to-wishlist" data-id="<?= $product['id'] ?>"><i class="fas fa-heart"></i></button>
                                    <a href="product.php?id=<?= $product['id'] ?>" class="action-btn"><i class="fas fa-eye"></i></a>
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('priceFilterBtn')?.addEventListener('click', function() {
    const min = document.getElementById('priceMin').value;
    const max = document.getElementById('priceMax').value;
    let url = 'shop.php';
    const params = [];
    if (min) params.push('min_price=' + min);
    if (max) params.push('max_price=' + max);
    <?php if ($filters['category']): ?>params.push('category=<?= $filters['category'] ?>');<?php endif; ?>
    <?php if ($filters['sort']): ?>params.push('sort=<?= $filters['sort'] ?>');<?php endif; ?>
    if (params.length) url += '?' + params.join('&');
    window.location.href = url;
});
</script>

<?php include 'includes/footer.php'; ?>
