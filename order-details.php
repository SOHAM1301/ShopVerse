<?php
// ============================================================
// Order Details Page
// ============================================================
require_once 'includes/functions.php';
if (!isLoggedIn()) { $_SESSION['error'] = 'Please login first.'; redirect('login.php'); }

$order_number = sanitize($_GET['order'] ?? '');
$db = getDB();
$stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ? AND user_id = ?");
$stmt->bind_param("si", $order_number, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) { $_SESSION['error'] = 'Order not found.'; redirect('orders.php'); }

$items = getOrderItems($order['id']);
$pageTitle = 'Order #' . $order_number;
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Order #<?= $order_number ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="orders.php">Orders</a></li>
                <li class="breadcrumb-item active">#<?= $order_number ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <?= displayMessage() ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="dashboard-card">
                    <h5>Order Items</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="assets/images/<?= $item['product_image'] ?: 'placeholder.png' ?>" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                                            <span><?= $item['product_name'] ?></span>
                                        </div>
                                    </td>
                                    <td><?= formatPrice($item['price']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td><?= formatPrice($item['subtotal']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="dashboard-card">
                    <h5>Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><span><?= formatPrice($order['subtotal']) ?></span></div>
                    <div class="d-flex justify-content-between mb-2"><span>Shipping</span><span><?= formatPrice($order['shipping']) ?></span></div>
                    <?php if ($order['discount'] > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success"><span>Discount</span><span>-<?= formatPrice($order['discount']) ?></span></div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mb-2"><span>Tax</span><span><?= formatPrice($order['tax']) ?></span></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold"><span>Total</span><span><?= formatPrice($order['total']) ?></span></div>
                    <hr>
                    <p class="mb-1"><strong>Payment:</strong> <?= ucfirst(str_replace('_', ' ', $order['payment_method'])) ?></p>
                    <p class="mb-1"><strong>Status:</strong> <span class="order-status status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span></p>
                    <p class="mb-1"><strong>Shipping to:</strong></p>
                    <p class="text-muted small"><?= $order['shipping_address'] ?><br><?= $order['shipping_city'] ?>, <?= $order['shipping_state'] ?> <?= $order['shipping_zip'] ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
