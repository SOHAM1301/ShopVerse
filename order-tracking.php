<?php
// ============================================================
// Order Tracking Page
// ============================================================
require_once 'includes/functions.php';
$pageTitle = 'Order Tracking';

$order = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['order'])) {
    $order_number = sanitize($_POST['order_number'] ?? $_GET['order'] ?? '');
    if ($order_number) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
        $stmt->bind_param("s", $order_number);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        if (!$order) {
            $_SESSION['error'] = 'Order not found. Please check your order number.';
        }
    }
}

include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Order Tracking</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Track Order</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <?= displayMessage() ?>
        <div class="tracking-wrapper">
            <div class="tracking-form-card">
                <i class="fas fa-search-location fa-3x mb-3" style="color: var(--primary-color);"></i>
                <h3>Track Your Order</h3>
                <p>Enter your order number to track the status</p>
                <form method="POST" action="" class="mt-4">
                    <div class="input-group input-group-lg">
                        <input type="text" name="order_number" class="form-control" placeholder="e.g., ORD-ABC123-20260315" value="<?= $_GET['order'] ?? '' ?>" required>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search me-2"></i>Track</button>
                    </div>
                </form>
            </div>

            <?php if ($order): ?>
            <div class="tracking-result mt-4">
                <div class="order-info-bar">
                    <div><strong>Order #<?= $order['order_number'] ?></strong></div>
                    <div class="order-status status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></div>
                </div>

                <div class="tracking-timeline mt-4">
                    <div class="timeline-item completed">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h6>Order Placed</h6>
                            <p><?= date('M d, Y \a\t h:i A', strtotime($order['created_at'])) ?></p>
                        </div>
                    </div>
                    <div class="timeline-item <?= in_array($order['order_status'], ['processing','shipped','delivered']) ? 'completed' : '' ?>">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h6>Processing</h6>
                            <p>Your order is being processed</p>
                        </div>
                    </div>
                    <div class="timeline-item <?= in_array($order['order_status'], ['shipped','delivered']) ? 'completed' : '' ?>">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h6>Shipped</h6>
                            <p>Your order has been shipped</p>
                        </div>
                    </div>
                    <div class="timeline-item <?= $order['order_status'] === 'delivered' ? 'completed' : '' ?>">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h6>Delivered</h6>
                            <p><?= $order['order_status'] === 'delivered' ? 'Delivered on ' . date('M d, Y', strtotime($order['updated_at'])) : 'Your order will be delivered soon' ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
