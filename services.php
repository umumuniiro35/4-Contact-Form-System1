<?php
$pageTitle = "Services - ContactFlow";
include 'includes/header.php';
include 'includes/navbar.php';
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <h1 class="fade-in">Our <span style="color:var(--coral)">Services</span></h1>
      <p class="fade-in">Comprehensive contact management solutions tailored to your business needs</p>
      <div class="breadcrumb fade-in">
        <a href="index.php">Home</a> <span> / </span> <span>Services</span>
      </div>
    </div>
  </section>

  <!-- Services Grid -->
  <section class="services-page">
    <div class="container">
      <div class="section-header fade-in">
        <span class="section-tag">What We Offer</span>
        <h2>Complete Contact <span>Management Solutions</span></h2>
        <p>From customer support to business inquiries, we provide end-to-end solutions for all your communication needs.</p>
      </div>
      <div class="services-grid">
        <div class="service-card fade-in" style="transition-delay:0.1s">
          <div class="card-img">
            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&q=80" alt="Customer Support">
          </div>
          <div class="card-body">
            <div class="card-icon"><i class="fas fa-headset"></i></div>
            <h3>Customer Support</h3>
            <p>Dedicated customer support management with ticket tracking, priority routing, and SLA monitoring to ensure every customer gets the help they need.</p>
            <a href="contact.php" class="btn btn-primary btn-sm ripple">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>

        <div class="service-card fade-in" style="transition-delay:0.2s">
          <div class="card-img">
            <img src="https://images.unsplash.com/photo-1534536281715-e28d76689b4d?w=400&q=80" alt="Technical Support">
          </div>
          <div class="card-body">
            <div class="card-icon"><i class="fas fa-laptop-code"></i></div>
            <h3>Technical Support</h3>
            <p>Expert technical support management with issue tracking, knowledge base integration, and escalation workflows for complex technical problems.</p>
            <a href="contact.php" class="btn btn-primary btn-sm ripple">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>

        <div class="service-card fade-in" style="transition-delay:0.3s">
          <div class="card-img">
            <img src="https://images.unsplash.com/photo-1557804506-669a67965ba0?w=400&q=80" alt="Business Inquiry">
          </div>
          <div class="card-body">
            <div class="card-icon"><i class="fas fa-briefcase"></i></div>
            <h3>Business Inquiry</h3>
            <p>Professional business inquiry management for partnerships, collaborations, sales leads, and vendor communications with CRM integration.</p>
            <a href="contact.php" class="btn btn-primary btn-sm ripple">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>

        <div class="service-card fade-in" style="transition-delay:0.4s">
          <div class="card-img">
            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=400&q=80" alt="General Inquiry">
          </div>
          <div class="card-body">
            <div class="card-icon"><i class="fas fa-question-circle"></i></div>
            <h3>General Inquiry</h3>
            <p>Efficient handling of all general inquiries with automated responses, smart categorization, and seamless routing to the right department.</p>
            <a href="contact.php" class="btn btn-primary btn-sm ripple">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>

        <div class="service-card fade-in" style="transition-delay:0.5s">
          <div class="card-img">
            <img src="https://images.unsplash.com/photo-1573497620053-e3e3b2c3e0e0?w=400&q=80" alt="Complaint">
          </div>
          <div class="card-body">
            <div class="card-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <h3>Complaint Management</h3>
            <p>Structured complaint handling with priority escalation, resolution tracking, and satisfaction follow-ups to maintain customer trust.</p>
            <a href="contact.php" class="btn btn-primary btn-sm ripple">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>

        <div class="service-card fade-in" style="transition-delay:0.6s">
          <div class="card-img">
            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=400&q=80" alt="Feedback">
          </div>
          <div class="card-body">
            <div class="card-icon"><i class="fas fa-star"></i></div>
            <h3>Feedback Collection</h3>
            <p>Comprehensive feedback management with surveys, sentiment analysis, and actionable insights to continuously improve your services.</p>
            <a href="contact.php" class="btn btn-primary btn-sm ripple">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
