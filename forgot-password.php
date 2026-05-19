<?php
// ============================================================
// Forgot Password Page
// ============================================================
require_once 'includes/functions.php';
$pageTitle = 'Forgot Password';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    $email = sanitize($_POST['email']);
    if ($email) {
        $db = getDB();
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $token = generateToken();
            $stmt = $db->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
            $stmt->bind_param("ss", $email, $token);
            $stmt->execute();
        }
        $_SESSION['success'] = 'If the email exists, a reset link has been sent.';
        redirect('login.php');
    }
}

include 'includes/header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-wrapper">
            <div class="auth-card">
                <div class="auth-header">
                    <i class="fas fa-lock"></i>
                    <h2>Forgot Password</h2>
                    <p>Enter your email to receive a reset link</p>
                </div>
                <?= displayMessage() ?>
                <form method="POST" action="">
                    <div class="form-group mb-4">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                        </div>
                    </div>
                    <button type="submit" name="reset" class="btn btn-primary w-100 btn-lg">Send Reset Link</button>
                </form>
                <div class="auth-footer">
                    <p><a href="login.php">Back to Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
