<?php
// ============================================================
// Wishlist Page
// ============================================================
require_once 'includes/functions.php';
if (!isLoggedIn()) { $_SESSION['error'] = 'Please login first.'; redirect('login.php'); }

$pageTitle = 'My Wishlist';
$db = getDB();

// Remove from wishlist
if (isset($_GET['remove'])) {
    $stmt = $db->prepare("DELETE FROM wishlist WHERE product_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $_GET['remove'], $_SESSION['user_id']);
    $stmt->execute();
    redirect('wishlist.php');
}

$stmt = $db->prepare("
    SELECT w.*, p.name, p.price, p.compare_price, p.slug, p.stock_quantity,
           (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$wishlistItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>My Wishlist</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Wishlist</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <?= displayMessage() ?>
        <?php if (empty($wishlistItems)): ?>
        <div class="text-center py-5">
            <i class="fas fa-heart fa-4x text-muted mb-3"></i>
            <h4>Your wishlist is empty</h4>
            <p class="text-muted">Save your favorite items here.</p>
            <a href="shop.php" class="btn btn-primary">Browse Products</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($wishlistItems as $item): ?>
            <div class="col-lg-3 col-md-4 col-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="assets/images/<?= $item['image'] ?: 'placeholder.png' ?>" alt="<?= $item['name'] ?>">
                        <div class="product-actions">
                            <button class="action-btn add-to-cart" data-id="<?= $item['product_id'] ?>"><i class="fas fa-shopping-cart"></i></button>
                            <a href="wishlist.php?remove=<?= $item['product_id'] ?>" class="action-btn"><i class="fas fa-trash"></i></a>
                        </div>
                    </div>
                    <div class="product-info">
                        <h6 class="product-title"><a href="product.php?id=<?= $item['product_id'] ?>"><?= $item['name'] ?></a></h6>
                        <div class="product-price">
                            <span class="current-price"><?= formatPrice($item['price']) ?></span>
                            <?php if ($item['compare_price']): ?>
                            <span class="old-price"><?= formatPrice($item['compare_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">Added <?= timeAgo($item['created_at']) ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
