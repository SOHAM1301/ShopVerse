<?php
// ============================================================
// Cart Page
// ============================================================
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to view your cart.';
    redirect('login.php');
}

$pageTitle = 'Shopping Cart';

// Handle remove from cart
if (isset($_GET['remove']) && $_GET['remove']) {
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $_GET['remove'], $_SESSION['user_id']);
    $stmt->execute();
    redirect('cart.php');
}

// Handle clear cart
if (isset($_GET['clear'])) {
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    redirect('cart.php');
}

// Handle coupon application
$discount = 0;
$couponCode = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_coupon'])) {
    $code = sanitize($_POST['coupon_code']);
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expiry_date IS NULL OR expiry_date >= CURDATE())");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $coupon = $stmt->get_result()->fetch_assoc();

    if ($coupon) {
        $subtotal = getCartSubtotal();
        if ($subtotal >= $coupon['min_order_amount']) {
            if ($coupon['max_uses'] === null || $coupon['used_count'] < $coupon['max_uses']) {
                if ($coupon['type'] === 'percentage') {
                    $discount = $subtotal * ($coupon['value'] / 100);
                } else {
                    $discount = min($coupon['value'], $subtotal);
                }
                $couponCode = $code;
                $_SESSION['coupon_code'] = $code;
                $_SESSION['coupon_discount'] = $discount;
                $_SESSION['success'] = 'Coupon applied successfully!';
            } else {
                $_SESSION['error'] = 'Coupon usage limit reached.';
            }
        } else {
            $_SESSION['error'] = 'Minimum order amount of ' . formatPrice($coupon['min_order_amount']) . ' required.';
        }
    } else {
        $_SESSION['error'] = 'Invalid or expired coupon code.';
    }
}

// Use session coupon if set
if (empty($couponCode) && isset($_SESSION['coupon_code'])) {
    $couponCode = $_SESSION['coupon_code'];
    $discount = $_SESSION['coupon_discount'];
}

$cartItems = getCartItems();
$subtotal = getCartSubtotal();
$shipping = getSetting('shipping_fee') ?: 5.99;
$freeShippingMin = getSetting('free_shipping_min') ?: 75;
$shipping = $subtotal >= $freeShippingMin ? 0 : $shipping;
$tax = $subtotal * (getSetting('tax_rate') ?: 8) / 100;
$total = $subtotal + $shipping + $tax - $discount;

include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Shopping Cart</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Cart</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <?= displayMessage() ?>

        <?php if (empty($cartItems)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h3>Your cart is empty</h3>
            <p class="text-muted">Looks like you have not added any items yet.</p>
            <a href="shop.php" class="btn btn-primary btn-lg">Continue Shopping</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cart-table">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td>
                                        <div class="cart-product">
                                            <img src="assets/images/<?= $item['image'] ?: 'placeholder.png' ?>" alt="<?= $item['name'] ?>">
                                            <div>
                                                <h6><a href="product.php?id=<?= $item['product_id'] ?>"><?= $item['name'] ?></a></h6>
                                                <?php if ($item['compare_price']): ?>
                                                <small class="text-muted"><del><?= formatPrice($item['compare_price']) ?></del></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= formatPrice($item['price']) ?></td>
                                    <td>
                                        <div class="quantity-selector-sm">
                                            <button class="qty-btn update-cart" data-id="<?= $item['id'] ?>" data-action="decrease">-</button>
                                            <input type="text" value="<?= $item['quantity'] ?>" readonly>
                                            <button class="qty-btn update-cart" data-id="<?= $item['id'] ?>" data-action="increase">+</button>
                                        </div>
                                    </td>
                                    <td><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                                    <td><a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="cart-actions">
                        <a href="shop.php" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i>Continue Shopping</a>
                        <a href="cart.php?clear=1" class="btn btn-outline-danger" onclick="return confirm('Clear all items?')"><i class="fas fa-trash me-2"></i>Clear Cart</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cart-summary">
                    <h5>Cart Summary</h5>
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span><?= formatPrice($subtotal) ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                    <div class="summary-item text-success">
                        <span>Discount (<?= $couponCode ?>)</span>
                        <span>-<?= formatPrice($discount) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="summary-item">
                        <span>Shipping</span>
                        <span><?= $shipping > 0 ? formatPrice($shipping) : '<span class="text-success">Free</span>' ?></span>
                    </div>
                    <div class="summary-item">
                        <span>Tax</span>
                        <span><?= formatPrice($tax) ?></span>
                    </div>
                    <hr>
                    <div class="summary-item total">
                        <span>Total</span>
                        <span><?= formatPrice($total) ?></span>
                    </div>

                    <!-- Coupon -->
                    <form method="POST" action="" class="mt-3">
                        <div class="input-group mb-3">
                            <input type="text" name="coupon_code" class="form-control" placeholder="Coupon code" value="<?= $couponCode ?>">
                            <button type="submit" name="apply_coupon" class="btn btn-primary">Apply</button>
                        </div>
                    </form>

                    <a href="checkout.php" class="btn btn-primary btn-lg w-100 mt-2">Proceed to Checkout</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
