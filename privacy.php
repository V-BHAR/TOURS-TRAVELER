<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy - HillSagar</title>
  <meta name="description" content="Read HillSagar's privacy policy to understand how we handle your personal information.">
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
        <li><a href="#featured">Destinations</a></li>
        <li><a href="#testimonials">Testimonials</a></li>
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

  <!-- Privacy Policy -->
  <main>
    <section class="container" style="padding: 3rem 1rem;">
      <h1>Privacy Policy</h1>
      <p>At <strong>HillSagar</strong>, we value your privacy and are committed to protecting your personal information. This Privacy Policy outlines how we collect, use, and safeguard your data when you use our website.</p>

      <h2>1. Information We Collect</h2>
      <p>We may collect the following types of information:</p>
      <ul>
        <li>Personal details (name, email, phone number) when you contact us.</li>
        <li>Non-personal data such as browser type, device information, and website usage statistics.</li>
      </ul>

      <h2>2. How We Use Your Information</h2>
      <p>Your information is used to:</p>
      <ul>
        <li>Respond to your inquiries and provide customer support.</li>
        <li>Improve our website and user experience.</li>
        <li>Send occasional updates, newsletters, or promotional offers (if subscribed).</li>
      </ul>

      <h2>3. Data Protection</h2>
      <p>We use appropriate technical and organizational measures to protect your personal data against unauthorized access, alteration, or disclosure.</p>

      <h2>4. Sharing of Information</h2>
      <p>We do not sell or rent your personal data. However, we may share your information with trusted third-party services that help us operate our website (e.g., analytics, hosting providers).</p>

      <h2>5. Cookies</h2>
      <p>Our website may use cookies to enhance user experience. You can disable cookies in your browser settings, but some features of the website may not work properly.</p>

      <h2>6. Your Rights</h2>
      <p>You have the right to:</p>
      <ul>
        <li>Request access to your personal data.</li>
        <li>Request corrections or updates to your information.</li>
        <li>Opt out of receiving promotional communications at any time.</li>
      </ul>

      <h2>7. Changes to This Policy</h2>
      <p>We may update this Privacy Policy from time to time. The latest version will always be available on this page.</p>

      <h2>8. Contact Us</h2>
      <p>If you have any questions about this Privacy Policy, please contact us at:</p>
      <p><i class="fas fa-envelope"></i> info@hillsagar.com</p>
      <p><i class="fas fa-phone"></i> +91 9876543210</p>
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
        <a href="contact.php">Contact</a>
        <a href="privacy.php" class="active">Privacy Policy</a>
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
