<?php
$pageTitle = "Contact Us - ContactFlow";
include 'includes/header.php';
include 'includes/navbar.php';

$successMsg = '';
$errorMsg = '';

// Fetch categories from database
$categories = [];
try {
    $pdo = getConnection();
    $stmt = $pdo->query("SELECT category_name FROM categories ORDER BY category_name ASC");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    error_log('Failed to fetch categories: ' . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check for duplicate submission
    $formHash = md5(serialize($_POST));
    if (isset($_SESSION['_contact_form_hash']) && $_SESSION['_contact_form_hash'] === $formHash) {
        $errorMsg = 'You have already submitted this form.';
    } elseif (isset($_POST['_csrf_token']) && validateCsrfToken($_POST['_csrf_token'])) {
        $fullname  = trim($_POST['fullname'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $company   = trim($_POST['company'] ?? '');
        $subject   = trim($_POST['subject'] ?? '');
        $category  = trim($_POST['category'] ?? '');
        $message   = trim($_POST['message'] ?? '');
        $agree     = isset($_POST['agree']);

        $errors = [];

        if ($fullname === '' || strlen($fullname) < 2) {
            $errors[] = 'Please enter your full name (min 2 characters).';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($phone === '' || !preg_match('/^[\d\s\-\+\(\)]{7,20}$/', $phone)) {
            $errors[] = 'Please enter a valid phone number.';
        }
        if ($subject === '' || strlen($subject) < 3) {
            $errors[] = 'Please enter a subject (min 3 characters).';
        }
        if ($category === '') {
            $errors[] = 'Please select a category.';
        }
        if ($message === '' || strlen($message) < 10) {
            $errors[] = 'Please enter a message (min 10 characters).';
        }
        if (!$agree) {
            $errors[] = 'Please agree to the Terms & Conditions and Privacy Policy.';
        }

        if (empty($errors)) {
            try {
                $pdo = getConnection();
                $attachment = null;

                // Handle file upload
                if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $uploaded = uploadFile($_FILES['attachment']);
                    if ($uploaded !== false) {
                        $attachment = $uploaded;
                    }
                }

                $stmt = $pdo->prepare(
                    "INSERT INTO messages (fullname, email, phone, company, subject, category, message, attachment, status, created_at)
                     VALUES (:fullname, :email, :phone, :company, :subject, :category, :message, :attachment, 'New', NOW())"
                );
                $stmt->execute([
                    ':fullname'   => $fullname,
                    ':email'      => $email,
                    ':phone'      => $phone,
                    ':company'    => $company ?: null,
                    ':subject'    => $subject,
                    ':category'   => $category,
                    ':message'    => $message,
                    ':attachment' => $attachment,
                ]);

                // Log activity if admin is logged in
                if (isLoggedIn()) {
                    logActivity(getCurrentAdminId(), 'New Message', "New contact form message from $fullname ($email)");
                }

                // Set session flag to prevent duplicate
                $_SESSION['_contact_form_hash'] = $formHash;

                // PRG pattern - redirect to prevent resubmission
                $_SESSION['_contact_success'] = 'Thank you for contacting us! Your message has been sent successfully. We will get back to you within 24 hours.';
                header('Location: contact.php');
                exit;

            } catch (Exception $e) {
                error_log('Contact form insert error: ' . $e->getMessage());
                $errorMsg = 'An error occurred while submitting your message. Please try again later.';
            }
        } else {
            $errorMsg = implode(' ', $errors);
        }
    } else {
        $errorMsg = 'Invalid form submission. Please try again.';
    }
}

// Check for success message from redirect
if (isset($_SESSION['_contact_success'])) {
    $successMsg = $_SESSION['_contact_success'];
    unset($_SESSION['_contact_success']);
}
?>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <h1 class="fade-in">Get In <span style="color:var(--coral)">Touch</span></h1>
      <p class="fade-in">We would love to hear from you. Send us a message and we will respond within 24 hours.</p>
      <div class="breadcrumb fade-in">
        <a href="index.php">Home</a> <span> / </span> <span>Contact</span>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="contact-page">
    <div class="container">
      <div class="contact-grid">
        <div class="contact-form-wrap fade-in">
          <h3 style="font-size:1.4rem;margin-bottom:8px;color:var(--text-primary)">Send Us a Message</h3>
          <p style="color:var(--text-secondary);margin-bottom:25px;font-size:0.9rem">Fill out the form below and our team will get back to you shortly.</p>

<?php if ($successMsg !== ''): ?>
          <div class="toast success" style="display:flex;align-items:center;gap:10px;padding:14px 22px;border-radius:var(--border-radius-sm);font-size:0.9rem;font-weight:500;margin-bottom:20px;background:linear-gradient(135deg,#a8e6cf,#7dcea0);color:#1a3a2a;animation:slideIn 0.4s ease">
            <i class="fas fa-check-circle"></i> <?= sanitize($successMsg) ?>
          </div>
<?php endif; ?>

<?php if ($errorMsg !== ''): ?>
          <div class="toast error" style="display:flex;align-items:center;gap:10px;padding:14px 22px;border-radius:var(--border-radius-sm);font-size:0.9rem;font-weight:500;margin-bottom:20px;background:linear-gradient(135deg,#ffcdd2,#ef9a9a);color:#5a1a1a;animation:slideIn 0.4s ease">
            <i class="fas fa-exclamation-circle"></i> <?= sanitize($errorMsg) ?>
          </div>
<?php endif; ?>

          <form method="post" action="contact.php" enctype="multipart/form-data" id="contactForm">
            <?= csrfField() ?>
            <div class="form-row">
              <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" class="form-control" name="fullname" placeholder="Enter your full name" value="<?= sanitize($_POST['fullname'] ?? '') ?>" required>
              </div>
              <div class="form-group">
                <label>Email Address <span class="required">*</span></label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email address" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Phone Number <span class="required">*</span></label>
                <input type="tel" class="form-control" name="phone" placeholder="Enter your phone number" value="<?= sanitize($_POST['phone'] ?? '') ?>" required>
              </div>
              <div class="form-group">
                <label>Company Name</label>
                <input type="text" class="form-control" name="company" placeholder="Enter your company name" value="<?= sanitize($_POST['company'] ?? '') ?>">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Subject <span class="required">*</span></label>
                <input type="text" class="form-control" name="subject" placeholder="Enter message subject" value="<?= sanitize($_POST['subject'] ?? '') ?>" required>
              </div>
              <div class="form-group">
                <label>Category <span class="required">*</span></label>
                <select class="form-control" name="category" required>
                  <option value="">Select a category</option>
<?php foreach ($categories as $cat): ?>
                  <option value="<?= sanitize($cat['category_name']) ?>"<?= (isset($_POST['category']) && $_POST['category'] === $cat['category_name']) ? ' selected' : '' ?>><?= sanitize($cat['category_name']) ?></option>
<?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Message <span class="required">*</span></label>
              <textarea class="form-control" name="message" placeholder="Write your message here..." required><?= sanitize($_POST['message'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
              <label>Attachment (Optional)</label>
              <input type="file" class="form-control" name="attachment">
              <small style="color:var(--text-light);font-size:0.8rem">Allowed: JPG, PNG, WebP, GIF, PDF. Max size: 5MB.</small>
            </div>
            <div class="form-check">
              <input type="checkbox" name="agree" id="agree" value="1"<?= (isset($_POST['agree'])) ? ' checked' : '' ?>>
              <label for="agree">I agree to the Terms & Conditions and Privacy Policy. <span class="required">*</span></label>
            </div>
            <div class="form-buttons">
              <button type="submit" class="btn btn-primary ripple"><i class="fas fa-paper-plane"></i> Send Message</button>
              <button type="reset" class="btn btn-secondary ripple"><i class="fas fa-undo"></i> Reset Form</button>
            </div>
          </form>
        </div>
        <div class="contact-info fade-in-right">
          <div class="contact-info-card">
            <div class="ci-icon"><i class="fas fa-map-marker-alt"></i></div>
            <h3>Visit Us</h3>
            <p>123 Business Avenue, Suite 100<br>San Francisco, CA 94105<br>United States</p>
          </div>
          <div class="contact-info-card">
            <div class="ci-icon"><i class="fas fa-phone-alt"></i></div>
            <h3>Call Us</h3>
            <p>+1 (555) 123-4567<br>+1 (555) 987-6543</p>
          </div>
          <div class="contact-info-card">
            <div class="ci-icon"><i class="fas fa-envelope"></i></div>
            <h3>Email Us</h3>
            <p>hello@contactflow.com<br>support@contactflow.com</p>
          </div>
          <div class="contact-info-card">
            <div class="ci-icon"><i class="fas fa-clock"></i></div>
            <h3>Business Hours</h3>
            <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 2:00 PM<br>Sunday: Closed</p>
          </div>
          <div class="contact-map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.086585063888!2d-122.419415484681!3d37.774929279759!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085808c4f8b8b8b%3A0x8b8b8b8b8b8b8b8b!2sSan%20Francisco%2C%20CA!5e0!3m2!1sen!2sus!4v1" allowfullscreen="" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
