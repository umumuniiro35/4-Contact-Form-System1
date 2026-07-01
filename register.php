<?php
ob_start();

$pageTitle = "Register - ContactFlow";
include 'includes/header.php';

// Allow access even if logged in, so admin can register new users

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($fullname === '' || $username === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $result = registerUser($fullname, $username, $email, $password);
        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
            redirect('login.php');
        } else {
            $error = $result['message'];
        }
    }
}
?>

  <section class="login-page">
    <div class="login-card">
      <div class="login-header">
        <div class="login-logo"><i class="fas fa-address-card"></i> Contact<span>Flow</span></div>
        <p>Create your account</p>
      </div>

      <?php if ($error !== ''): ?>
      <div class="login-error show">
        <i class="fas fa-exclamation-circle"></i> <span><?= sanitize($error) ?></span>
      </div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
      <div style="background:linear-gradient(135deg,#a8e6cf,#7dcea0);color:#1a3a2a;padding:12px 16px;border-radius:var(--border-radius-sm);font-size:0.9rem;margin-bottom:15px;display:block">
        <i class="fas fa-check-circle"></i> <?= sanitize($success) ?>
      </div>
      <?php endif; ?>

      <form class="login-form" method="post" action="register.php">
        <?= csrfField() ?>
        <div class="form-group">
          <label>Full Name</label>
          <div class="input-with-icon">
            <i class="fas fa-user"></i>
            <input type="text" class="form-control" name="fullname" placeholder="Enter your full name" value="<?= sanitize($_POST['fullname'] ?? '') ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label>Username</label>
          <div class="input-with-icon">
            <i class="fas fa-at"></i>
            <input type="text" class="form-control" name="username" placeholder="Choose a username" value="<?= sanitize($_POST['username'] ?? '') ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label>Email</label>
          <div class="input-with-icon">
            <i class="fas fa-envelope"></i>
            <input type="email" class="form-control" name="email" placeholder="Enter your email" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Password</label>
            <div class="input-with-icon">
              <i class="fas fa-lock"></i>
              <input type="password" class="form-control" name="password" placeholder="Min 6 characters" required>
            </div>
          </div>
          <div class="form-group">
            <label>Confirm Password</label>
            <div class="input-with-icon">
              <i class="fas fa-lock"></i>
              <input type="password" class="form-control" name="confirm_password" placeholder="Confirm your password" required>
            </div>
          </div>
        </div>
        <button type="submit" class="login-btn ripple"><i class="fas fa-user-plus"></i> Create Account</button>
      </form>

      <div class="login-footer">
        <p>Already have an account? <a href="login.php">Sign In</a></p>
        <p style="margin-top:8px"><a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a></p>
      </div>
    </div>
  </section>

  <script src="assets/js/script.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
