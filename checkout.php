<?php
// ============================================================
// Checkout Page
// ============================================================
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to checkout.';
    redirect('login.php');
}

$pageTitle = 'Checkout';
$cartItems = getCartItems();

if (empty($cartItems)) {
    redirect('cart.php');
}

$db = getDB();

// Get user info
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$subtotal = getCartSubtotal();
$shipping = getSetting('shipping_fee') ?: 5.99;
$freeShippingMin = getSetting('free_shipping_min') ?: 75;
$shipping = $subtotal >= $freeShippingMin ? 0 : $shipping;
$tax = $subtotal * (getSetting('tax_rate') ?: 8) / 100;
$discount = $_SESSION['coupon_discount'] ?? 0;
$couponCode = $_SESSION['coupon_code'] ?? '';
$total = $subtotal + $shipping + $tax - $discount;

// Place Order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $zip = sanitize($_POST['zip']);
    $payment_method = sanitize($_POST['payment_method']);
    $notes = sanitize($_POST['notes'] ?? '');

    $order_number = generateOrderNumber();

    $stmt = $db->prepare("
        INSERT INTO orders (order_number, user_id, subtotal, shipping, discount, coupon_code, tax, total, payment_method, payment_status, order_status,
            shipping_name, shipping_email, shipping_phone, shipping_address, shipping_city, shipping_state, shipping_zip, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sidddssdsssssssss",
        $order_number, $_SESSION['user_id'], $subtotal, $shipping, $discount, $couponCode, $tax, $total,
        $payment_method, $name, $email, $phone, $address, $city, $state, $zip, $notes
    );

    if ($stmt->execute()) {
        $order_id = $db->insert_id;

        // Insert order items
        foreach ($cartItems as $item) {
            $item_subtotal = $item['price'] * $item['quantity'];
            $stmt2 = $db->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, subtotal)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $img = getProductImage($item['product_id']);
            $stmt2->bind_param("iissdii", $order_id, $item['product_id'], $item['name'], $img, $item['price'], $item['quantity'], $item_subtotal);
            $stmt2->execute();

            // Update stock
            $db->query("UPDATE products SET stock_quantity = stock_quantity - {$item['quantity']} WHERE id = {$item['product_id']}");
        }

        // Clear cart
        $db->query("DELETE FROM cart WHERE user_id = {$_SESSION['user_id']}");

        // Update coupon usage
        if ($couponCode) {
            $db->query("UPDATE coupons SET used_count = used_count + 1 WHERE code = '$couponCode'");
            unset($_SESSION['coupon_code'], $_SESSION['coupon_discount']);
        }

        $_SESSION['success'] = 'Order placed successfully! Your order number is: ' . $order_number;
        redirect('order-confirmation.php?order=' . $order_number);
    } else {
        $_SESSION['error'] = 'Failed to place order. Please try again.';
    }
}

include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Checkout</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="cart.php">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <?= displayMessage() ?>
        <form method="POST" action="" id="checkoutForm">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="checkout-form">
                        <h4>Shipping Information</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" class="form-control" value="<?= $user['phone'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ZIP Code *</label>
                                <input type="text" name="zip" class="form-control" value="<?= $user['zip'] ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address *</label>
                                <textarea name="address" class="form-control" rows="2" required><?= $user['address'] ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" value="<?= $user['city'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">State *</label>
                                <input type="text" name="state" class="form-control" value="<?= $user['state'] ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Order Notes (Optional)</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Special instructions for delivery"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="checkout-form mt-4">
                        <h4>Payment Method</h4>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="cod" checked>
                                <div class="payment-card">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <div>
                                        <strong>Cash on Delivery</strong>
                                        <small>Pay when you receive</small>
                                    </div>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="razorpay">
                                <div class="payment-card">
                                    <i class="fas fa-credit-card"></i>
                                    <div>
                                        <strong>Razorpay</strong>
                                        <small>Credit/Debit Card, UPI, Net Banking</small>
                                    </div>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="stripe">
                                <div class="payment-card">
                                    <i class="fab fa-stripe"></i>
                                    <div>
                                        <strong>Stripe</strong>
                                        <small>Credit/Debit Card</small>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="order-summary">
                        <h5>Your Order</h5>
                        <?php foreach ($cartItems as $item): ?>
                        <div class="order-item">
                            <img src="assets/images/<?= $item['image'] ?: 'placeholder.png' ?>" alt="<?= $item['name'] ?>">
                            <div>
                                <h6><?= $item['name'] ?></h6>
                                <small>Qty: <?= $item['quantity'] ?> x <?= formatPrice($item['price']) ?></small>
                            </div>
                            <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span><span><?= formatPrice($subtotal) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span><span><?= $shipping > 0 ? formatPrice($shipping) : 'Free' ?></span>
                        </div>
                        <?php if ($discount > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Discount (<?= $couponCode ?>)</span><span>-<?= formatPrice($discount) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax</span><span><?= formatPrice($tax) ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total</span><span><?= formatPrice($total) ?></span>
                        </div>
                        <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100 mt-3">
                            <i class="fas fa-lock me-2"></i>Place Order
                        </button>
                        <p class="text-muted small text-center mt-2">
                            <i class="fas fa-shield-alt me-1"></i>Your information is secure
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
