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
  <title>Terms of Service - HillSagar</title>
  <meta name="description" content="Read HillSagar's Terms of Service to understand the rules and guidelines for using our website.">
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

  <!-- Terms of Service -->
  <main>
    <section class="container" style="padding: 3rem 1rem;">
      <h1>Terms of Service</h1>
      <p>Welcome to <strong>HillSagar</strong>. By using our website, you agree to comply with the following Terms of Service. Please read them carefully.</p>

      <h2>1. Acceptance of Terms</h2>
      <p>By accessing and using HillSagar, you acknowledge that you have read, understood, and agreed to be bound by these Terms of Service.</p>

      <h2>2. Use of Website</h2>
      <p>You agree to use our website only for lawful purposes. You must not use it in any way that may cause damage, impair availability, or interfere with other users' access.</p>

      <h2>3. Intellectual Property</h2>
      <p>All content on this website, including text, images, logos, and designs, are the intellectual property of HillSagar and may not be copied, reproduced, or distributed without prior permission.</p>

      <h2>4. User-Generated Content</h2>
      <p>If you submit reviews, comments, or other content, you grant HillSagar a non-exclusive, royalty-free license to use, modify, and display such content.</p>

      <h2>5. Third-Party Links</h2>
      <p>Our website may contain links to third-party websites. We are not responsible for the content, privacy policies, or practices of those websites.</p>

      <h2>6. Limitation of Liability</h2>
      <p>HillSagar is not liable for any damages arising from the use of this website, including but not limited to errors, interruptions, or loss of data.</p>

      <h2>7. Modifications to Terms</h2>
      <p>We reserve the right to update these Terms of Service at any time. Any changes will be posted on this page with an updated effective date.</p>

      <h2>8. Governing Law</h2>
      <p>These Terms of Service are governed by the laws of India. Any disputes shall be subject to the jurisdiction of courts in Mumbai, India.</p>

      <h2>9. Contact Us</h2>
      <p>If you have any questions about these Terms, please contact us:</p>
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
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php" class="active">Terms of Service</a>
      </div>

      <div class="copyright">
        <p>&copy; 2023 HillSagar. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="main.js"></script>
</body>
</html>
