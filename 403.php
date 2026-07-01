<?php
$pageTitle = "403 - Access Denied - ContactFlow";
include 'includes/header.php';
include 'includes/navbar.php';
?>

  <section class="error-page">
    <div class="error-content fade-in">
      <div class="error-illustration">
        <i class="fas fa-lock"></i>
      </div>
      <h1>403</h1>
      <p style="font-size:1.3rem;font-weight:600;color:var(--text-primary);margin-bottom:8px">Access Denied</p>
      <p>You do not have permission to access this page. Please check your credentials or contact the administrator.</p>
      <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;margin-top:30px">
        <a href="index.php" class="btn btn-primary ripple"><i class="fas fa-home"></i> Back to Home</a>
        <a href="login.php" class="btn btn-secondary ripple"><i class="fas fa-sign-in-alt"></i> Sign In</a>
      </div>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
