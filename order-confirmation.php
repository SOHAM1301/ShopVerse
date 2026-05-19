<?php
// ============================================================
// Order Confirmation Page
// ============================================================
require_once 'includes/functions.php';
$order_number = sanitize($_GET['order'] ?? '');
if (!$order_number) redirect('shop.php');

$pageTitle = 'Order Confirmed';
include 'includes/header.php';
?>

<section class="section-padding">
    <div class="container">
        <div class="confirmation-wrapper text-center">
            <div class="confirmation-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Order Confirmed!</h2>
            <p class="lead">Thank you for your purchase</p>
            <div class="order-number-display">
                <span>Order Number:</span>
                <strong><?= $order_number ?></strong>
            </div>
            <p class="text-muted mt-3">We'll send you a confirmation email with your order details shortly.</p>
            <div class="mt-4">
                <a href="order-details.php?order=<?= $order_number ?>" class="btn btn-primary me-2">View Order</a>
                <a href="shop.php" class="btn btn-outline-primary">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
