<?php
$pageTitle = "500 - Server Error - ContactFlow";
include 'includes/header.php';
include 'includes/navbar.php';
?>

  <section class="error-page">
    <div class="error-content fade-in">
      <div class="error-illustration">
        <i class="fas fa-exclamation-triangle"></i>
      </div>
      <h1>500</h1>
      <p style="font-size:1.3rem;font-weight:600;color:var(--text-primary);margin-bottom:8px">Server Error</p>
      <p>Something went wrong on our end. Our technical team has been notified and we are working on a fix.</p>
      <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;margin-top:30px">
        <a href="index.php" class="btn btn-primary ripple"><i class="fas fa-home"></i> Back to Home</a>
        <a href="contact.php" class="btn btn-secondary ripple"><i class="fas fa-envelope"></i> Contact Support</a>
      </div>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
