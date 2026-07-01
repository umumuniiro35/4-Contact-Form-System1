<?php
$pageTitle = "About Us - ContactFlow";
include 'includes/header.php';
include 'includes/navbar.php';
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <h1 class="fade-in">About <span style="color:var(--coral)">ContactFlow</span></h1>
      <p class="fade-in">Learn about our story, mission, and the team behind the platform</p>
      <div class="breadcrumb fade-in">
        <a href="index.php">Home</a> <span> / </span> <span>About</span>
      </div>
    </div>
  </section>

  <!-- About Story -->
  <section class="about-story">
    <div class="container">
      <div class="about-grid">
        <div class="about-image fade-in-left">
          <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&q=80" alt="Our Team">
        </div>
        <div class="about-text fade-in-right">
          <span class="section-tag">Our Story</span>
          <h2>Empowering Businesses with <span>Smart Communication</span></h2>
          <p>Founded in 2020, ContactFlow emerged from a simple observation: businesses were drowning in scattered communications. Emails, contact forms, social media messages, and support tickets were managed in silos, leading to missed opportunities and frustrated customers.</p>
          <p>Our team of passionate engineers and customer experience experts set out to build a unified platform that would transform how businesses manage their communications. Today, ContactFlow serves over 1,200 businesses across 45 countries, processing more than 50,000 messages monthly.</p>
          <div class="about-stats">
            <div class="about-stat"><span class="num" data-target="5">0</span><span class="lbl">Years Experience</span></div>
            <div class="about-stat"><span class="num" data-target="1200">0</span><span class="lbl">Active Clients</span></div>
            <div class="about-stat"><span class="num" data-target="45">0</span><span class="lbl">Countries</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="mission-vision">
    <div class="container">
      <div class="mv-grid">
        <div class="mv-card fade-in" style="transition-delay:0.1s">
          <div class="icon"><i class="fas fa-bullseye"></i></div>
          <h3>Our Mission</h3>
          <p>To empower businesses of all sizes with intelligent communication tools that streamline operations, enhance customer relationships, and drive growth. We believe every interaction matters and deserves to be managed with precision and care.</p>
        </div>
        <div class="mv-card fade-in" style="transition-delay:0.2s">
          <div class="icon"><i class="fas fa-eye"></i></div>
          <h3>Our Vision</h3>
          <p>To become the world's most trusted contact management platform, setting the standard for how businesses communicate with their customers. We envision a future where no inquiry goes unanswered and every customer feels heard.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section class="team-section">
    <div class="container">
      <div class="section-header fade-in">
        <span class="section-tag">Team</span>
        <h2>Meet Our <span>Leadership</span></h2>
        <p>The talented people behind ContactFlow's success.</p>
      </div>
      <div class="team-grid">
        <div class="team-card fade-in" style="transition-delay:0.1s">
          <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=200&q=80" alt="Alex Mitchell">
          <h4>Alex Mitchell</h4>
          <div class="role">CEO & Founder</div>
          <p>Visionary leader with 15+ years in customer experience and enterprise software.</p>
        </div>
        <div class="team-card fade-in" style="transition-delay:0.2s">
          <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=200&q=80" alt="Jessica Lee">
          <h4>Jessica Lee</h4>
          <div class="role">CTO</div>
          <p>Technical genius driving innovation in our platform architecture and security.</p>
        </div>
        <div class="team-card fade-in" style="transition-delay:0.3s">
          <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&q=80" alt="David Park">
          <h4>David Park</h4>
          <div class="role">COO</div>
          <p>Operations expert ensuring seamless delivery and customer satisfaction.</p>
        </div>
        <div class="team-card fade-in" style="transition-delay:0.4s">
          <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=200&q=80" alt="Rachel Green">
          <h4>Rachel Green</h4>
          <div class="role">Head of Design</div>
          <p>Award-winning designer creating intuitive and beautiful user experiences.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Timeline Section -->
  <section class="timeline-section">
    <div class="container">
      <div class="section-header fade-in">
        <span class="section-tag">Timeline</span>
        <h2>Our <span>Journey</span></h2>
        <p>Key milestones in ContactFlow's growth story.</p>
      </div>
      <div class="timeline fade-in">
        <div class="timeline-item">
          <div class="year">2020</div>
          <h3>The Beginning</h3>
          <p>ContactFlow was founded with a vision to simplify business communications. Our initial beta launched with 50 early adopters.</p>
        </div>
        <div class="timeline-item">
          <div class="year">2021</div>
          <h3>First Major Milestone</h3>
          <p>Reached 200 active clients and secured our first round of funding. Launched the analytics dashboard and team collaboration features.</p>
        </div>
        <div class="timeline-item">
          <div class="year">2022</div>
          <h3>Global Expansion</h3>
          <p>Expanded to 25 countries with 600+ clients. Introduced multi-language support and advanced automation capabilities.</p>
        </div>
        <div class="timeline-item">
          <div class="year">2023</div>
          <h3>Industry Recognition</h3>
          <p>Awarded "Best Contact Management Solution" at the Tech Innovation Awards. Crossed 1,000 active business clients.</p>
        </div>
        <div class="timeline-item">
          <div class="year">2024-2026</div>
          <h3>Continued Innovation</h3>
          <p>Launched AI-powered response suggestions, real-time collaboration, and integrated CRM capabilities. Now serving 1,200+ businesses globally.</p>
        </div>
      </div>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
