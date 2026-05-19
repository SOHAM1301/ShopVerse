<?php
// ============================================================
// Categories Page
// ============================================================
require_once 'includes/functions.php';
$pageTitle = 'Categories';
$categories = getCategories(true);
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Categories</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Categories</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($categories as $cat):
                $db = getDB();
                $stmt = $db->prepare("SELECT COUNT(*) as c FROM products WHERE category_id = ? AND is_active = 1");
                $stmt->bind_param("i", $cat['id']);
                $stmt->execute();
                $count = $stmt->get_result()->fetch_assoc()['c'];
            ?>
            <div class="col-lg-4 col-md-6">
                <a href="shop.php?category=<?= $cat['id'] ?>" class="category-card-lg">
                    <div class="cat-icon">
                        <i class="fas fa-<?= match($cat['slug']) {
                            'electronics' => 'laptop', 'clothing' => 'tshirt', 'home-living' => 'couch',
                            'sports-outdoors' => 'dumbbell', 'books' => 'book', 'beauty-health' => 'spa',
                            default => 'tag'
                        } ?>"></i>
                    </div>
                    <h4><?= $cat['name'] ?></h4>
                    <p><?= $cat['description'] ?></p>
                    <span class="cat-count"><?= $count ?> Products</span>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
