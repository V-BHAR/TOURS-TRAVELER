<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $message_text = sanitize($_POST['message'] ?? '');
    
    if ($name && $email && $message_text) {
        // Here you would typically save to database or send email
        $message = 'Thank you for your message! We will get back to you soon.';
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us - HillSagar</title>
  <meta name="description" content="Get in touch with HillSagar for travel queries, support, and partnerships.">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="main.css">
</head>
<body>
  <!-- Header -->
  <header class="main-header">
  <div class="navbar container">
    
    <!-- Left: Slogan -->
    
    <div class="slogan">
    <div class="hill.sagar"><p style="font-size: xx-large ;color:  black; text-decoration: underline overline;"><strong>Hill Sagar</strong></p></div>
      Where Mountains Meet the Sea
    </div>

    <!-- Center: Navigation -->
    <nav class="nav-links" aria-label="Main navigation">
      <ul>
        <li><a href="hills.php">Hill Stations</a></li>
        <li><a href="beaches.php">Beaches</a></li>
        <li><a href="main.php#featured">Destinations</a></li>
        <li><a href="main.php#testimonials">Testimonials</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="main.php">Home</a></li>
      </ul>
    </nav>

    <!-- Right: Dark Mode -->
    <button class="theme-toggle" id="themeToggle">
      <i class="fas fa-moon"></i> <span>Dark Mode</span>
    </button>

  </div>
</header>

  <!-- Contact Section -->
  <main>
    <section id="contact" aria-label="Contact section">
      <div class="container">
        <div class="section-header">
          <h2>Contact Us</h2>
          <p>We'd love to hear from you! Whether you have questions, feedback, or collaboration ideas, feel free to reach out.</p>
        </div>

        <?php if ($message): ?>
          <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $message; ?>
          </div>
        <?php endif; ?>

        <?php if ($error): ?>
          <div class="alert alert-error" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $error; ?>
          </div>
        <?php endif; ?>

        <div class="destination-grid">
          <!-- Contact Form -->
          <div class="destination-card">
            <div class="card-content">
              <h3>Send us a Message</h3>
              <form action="contact.php" method="post" class="contact-form">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                
                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                
                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Write your message here..." rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                
                <button type="submit">Send Message</button>
              </form>
            </div>
          </div>

          <!-- Contact Info -->
          <div class="destination-card">
            <div class="card-content">
              <h3>Reach Us At</h3>
              <p><i class="fas fa-envelope"></i> info@hillsagar.com</p>
              <p><i class="fas fa-phone"></i> +91 9876543210</p>
              <p><i class="fas fa-map-marker-alt"></i> Mumbai, India</p>

              <h3>Follow Us</h3>
              <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <h3>About HillSagar</h3>
          <p>Discover India's most beautiful hill stations and pristine beaches with our expertly curated travel guides and recommendations.</p>
        </div>
        <div class="footer-column">
          <h3>Quick Links</h3>
          <p><a href="main.php#hills">Hill Stations</a></p>
          <p><a href="main.php#beaches">Beaches</a></p>
          <p><a href="main.php#featured">Featured Destinations</a></p>
          <p><a href="main.php#testimonials">Testimonials</a></p>
        </div>
        <div class="footer-column">
          <h3>Contact Us</h3>
          <p><i class="fas fa-envelope"></i> info@hillsagar.com</p>
          <p><i class="fas fa-phone"></i> +91 9876543210</p>
          <p><i class="fas fa-map-marker-alt"></i> Mumbai, India</p>
        </div>
      </div>

      <div class="footer-nav">
        <a href="aboutus.php">About Us</a>
        <a href="blog.php">Travel Blog</a>
        <a href="contact.php" class="active">Contact</a>
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Service</a>
      </div>

      <div class="copyright">
        <p>&copy; 2023 HillSagar. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="main.js"></script>
</body>
</html>