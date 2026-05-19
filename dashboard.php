<?php
// ============================================================
// User Dashboard
// ============================================================
require_once 'includes/functions.php';
if (!isLoggedIn()) { $_SESSION['error'] = 'Please login first.'; redirect('login.php'); }

$pageTitle = 'My Dashboard';
$db = getDB();

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$orders = getUserOrders($_SESSION['user_id']);

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $zip = sanitize($_POST['zip']);

    $stmt = $db->prepare("UPDATE users SET name=?, phone=?, address=?, city=?, state=?, zip=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $phone, $address, $city, $state, $zip, $_SESSION['user_id']);
    $stmt->execute();
    $_SESSION['user_name'] = $name;
    $_SESSION['success'] = 'Profile updated successfully!';
    redirect('dashboard.php');
}

include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>My Dashboard</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <?= displayMessage() ?>
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="dashboard-sidebar">
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user-circle fa-3x"></i>
                        </div>
                        <h5><?= $user['name'] ?></h5>
                        <p class="text-muted"><?= $user['email'] ?></p>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-box"></i> My Orders</a></li>
                        <li class="nav-item"><a class="nav-link" href="wishlist.php"><i class="fas fa-heart"></i> Wishlist</a></li>
                        <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-9">
                <!-- Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-box"></i></div>
                            <div class="stat-info">
                                <h3><?= count($orders) ?></h3>
                                <p>Total Orders</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-heart"></i></div>
                            <div class="stat-info">
                                <h3><?php
                                    $stmt = $db->prepare("SELECT COUNT(*) as c FROM wishlist WHERE user_id=?");
                                    $stmt->bind_param("i", $_SESSION['user_id']);
                                    $stmt->execute();
                                    echo $stmt->get_result()->fetch_assoc()['c'];
                                ?></h3>
                                <p>Wishlist Items</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-clock"></i></div>
                            <div class="stat-info">
                                <h3><?php
                                    $stmt = $db->prepare("SELECT COUNT(*) as c FROM orders WHERE user_id=? AND order_status='pending'");
                                    $stmt->bind_param("i", $_SESSION['user_id']);
                                    $stmt->execute();
                                    echo $stmt->get_result()->fetch_assoc()['c'];
                                ?></h3>
                                <p>Pending Orders</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Form -->
                <div class="dashboard-card">
                    <h5>Profile Information</h5>
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email (read-only)</label>
                                <input type="email" class="form-control" value="<?= $user['email'] ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control" value="<?= $user['phone'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ZIP Code</label>
                                <input type="text" name="zip" class="form-control" value="<?= $user['zip'] ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2"><?= $user['address'] ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="<?= $user['city'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" value="<?= $user['state'] ?>">
                            </div>
                            <div class="col-12">
                                <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
