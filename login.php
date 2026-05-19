<?php
// ============================================================
// Login Page
// ============================================================
require_once 'includes/functions.php';

if (isLoggedIn()) redirect('dashboard.php');

$pageTitle = 'Login';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['success'] = 'Welcome back, ' . $user['name'] . '!';
            redirect(isset($_GET['redirect']) ? $_GET['redirect'] : 'dashboard.php');
        } else {
            $_SESSION['error'] = 'Invalid email or password.';
        }
    }
}

include 'includes/header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-wrapper">
            <div class="auth-card">
                <div class="auth-header">
                    <i class="fas fa-store-alt"></i>
                    <h2>Welcome Back</h2>
                    <p>Sign in to your account</p>
                </div>
                <?= displayMessage() ?>
                <form method="POST" action="">
                    <div class="form-group mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <label class="form-check-label">
                            <input type="checkbox" class="form-check-input"> Remember Me
                        </label>
                        <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100 btn-lg">Sign In</button>
                </form>
                <div class="auth-footer">
                    <p>Don't have an account? <a href="register.php">Create one</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
