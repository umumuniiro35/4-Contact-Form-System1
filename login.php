<?php
ob_start();

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

$pageTitle = "Login - ContactFlow";
$standalone = true;
include 'includes/header.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('pages/dashboard.php');
}

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['_csrf_token']) && validateCsrfToken($_POST['_csrf_token'])) {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            if ($username === '' || $password === '') {
                $loginError = 'Please enter both username and password.';
            } else {
                $loginResult = loginUser($username, $password, $remember);
                if ($loginResult['success']) {
                    if ($isAjax) {
                        ob_clean();
                        header('Content-Type: application/json');
                        echo json_encode(['success' => true, 'redirect' => 'pages/dashboard.php']);
                        exit;
                    }
                    redirect('pages/dashboard.php');
                } else {
                    $loginError = $loginResult['message'] ?? 'Invalid username or password. Please try again.';
                }
            }
        } else {
            $loginError = 'Invalid form submission. Please try again.';
        }
    } catch (Throwable $e) {
        error_log('Login error: ' . $e->getMessage());
        if ($isAjax) {
            ob_clean();
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Login failed. Please try again.']);
            exit;
        }
        throw $e;
    }
}

if ($isAjax && $loginError !== '') {
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $loginError]);
    exit;
}
?>

  <section class="login-page">
    <div class="login-card">
      <div class="login-header">
        <div class="login-logo"><i class="fas fa-address-card"></i> Contact<span>Flow</span></div>
        <p>Sign in to your account</p>
      </div>

      <div class="login-error<?= $loginError !== '' ? ' show' : '' ?>">
        <i class="fas fa-exclamation-circle"></i> <span><?= sanitize($loginError) ?></span>
      </div>

      <?php if (isset($_SESSION['success'])): ?>
      <div style="background:linear-gradient(135deg,#a8e6cf,#7dcea0);color:#1a3a2a;padding:12px 16px;border-radius:var(--border-radius-sm);font-size:0.9rem;margin-bottom:15px;display:block">
        <i class="fas fa-check-circle"></i> <?= sanitize($_SESSION['success']); unset($_SESSION['success']); ?>
      </div>
      <?php endif; ?>

      <form class="login-form" method="post" action="login.php" id="loginForm">
        <?= csrfField() ?>
        <div class="form-group">
          <label>Username</label>
          <div class="input-with-icon">
            <i class="fas fa-user"></i>
            <input type="text" class="form-control" name="username" placeholder="Enter your username" value="<?= sanitize($_POST['username'] ?? '') ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-with-icon">
            <i class="fas fa-lock"></i>
            <input type="password" class="form-control" name="password" id="loginPassword" placeholder="Enter your password" required>
            <button type="button" class="password-toggle fas fa-eye" aria-label="Toggle password visibility" onclick="togglePassword()"></button>
          </div>
        </div>
        <div class="login-options">
          <label><input type="checkbox" name="remember" checked> Remember Me</label>
        </div>
        <button type="submit" class="login-btn ripple"><i class="fas fa-sign-in-alt"></i> Sign In</button>
      </form>

      <div class="login-footer">
        <p>Don't have an account? <a href="register.php">Create Account</a></p>
        <p style="margin-top:8px"><a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a></p>
      </div>
    </div>
  </section>

  <script>
  function togglePassword() {
    const input = document.getElementById('loginPassword');
    const toggle = document.querySelector('.password-toggle');
    const type = input.type === 'password' ? 'text' : 'password';
    input.type = type;
    toggle.classList.toggle('fa-eye');
    toggle.classList.toggle('fa-eye-slash');
  }
  </script>

  <script src="assets/js/script.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
