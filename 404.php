<?php
$pageTitle = "404 - Page Not Found - ContactFlow";
include 'includes/header.php';
include 'includes/navbar.php';
?>

  <section class="error-page">
    <div class="error-content fade-in">
      <div class="error-illustration">
        <i class="fas fa-map-signs"></i>
      </div>
      <h1>404</h1>
      <p style="font-size:1.3rem;font-weight:600;color:var(--text-primary);margin-bottom:8px">Oops! Page Not Found</p>
      <p>The page you are looking for might have been moved, deleted, or never existed.</p>
      <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;margin-top:30px">
        <a href="index.php" class="btn btn-primary ripple"><i class="fas fa-home"></i> Back to Home</a>
        <a href="contact.php" class="btn btn-secondary ripple"><i class="fas fa-envelope"></i> Contact Support</a>
      </div>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
