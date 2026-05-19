<?php
// ============================================================
// My Orders Page
// ============================================================
require_once 'includes/functions.php';
if (!isLoggedIn()) { $_SESSION['error'] = 'Please login first.'; redirect('login.php'); }

$pageTitle = 'My Orders';
$orders = getUserOrders($_SESSION['user_id']);
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>My Orders</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Orders</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <?= displayMessage() ?>
        <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h4>No orders yet</h4>
            <p class="text-muted">Start shopping to see your orders here.</p>
            <a href="shop.php" class="btn btn-primary">Start Shopping</a>
        </div>
        <?php else: ?>
        <div class="orders-list">
            <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <strong>Order #<?= $order['order_number'] ?></strong>
                        <span class="text-muted ms-2">Placed on <?= date('M d, Y', strtotime($order['created_at'])) ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="order-status status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span>
                        <a href="order-details.php?order=<?= $order['order_number'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
                <div class="order-body">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <span class="text-muted">Payment</span><br>
                            <?= ucfirst(str_replace('_', ' ', $order['payment_method'])) ?> (<?= ucfirst($order['payment_status']) ?>)
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted">Items</span><br>
                            <?php
                            $items = getOrderItems($order['id']);
                            echo count($items) . ' item(s)';
                            ?>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="text-muted">Total</span><br>
                            <strong><?= formatPrice($order['total']) ?></strong>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
