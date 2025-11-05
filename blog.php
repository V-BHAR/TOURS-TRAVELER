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
  <title>Travel Blog - HillSagar</title>
  <meta name="description" content="Read our latest travel blogs, tips, and stories about India's most beautiful destinations.">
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

  <!-- Blog Section -->
  <main>
    <section id="blog" aria-label="Travel blog section">
      <div class="container">
        <div class="section-header">
          <h2>Travel Blog</h2>
          <p>Discover amazing travel stories, tips, and insights from our team of travel enthusiasts.</p>
        </div>

        <div class="destination-grid">
          <!-- Blog Post 1 -->
          <article class="destination-card">
            <div class="card-image">
              <img src="images/shimla.jpg" alt="Shimla Travel Guide">
            </div>
            <div class="card-content">
              <h3>Complete Guide to Shimla: Queen of the Hills</h3>
              <p>Discover the colonial charm, scenic beauty, and adventure activities that make Shimla one of India's most beloved hill stations.</p>
              <div class="card-meta">
                <span><i class="fas fa-calendar"></i> January 15, 2025</span>
                <span><i class="fas fa-user"></i> By Rohan Mehta</span>
              </div>
            </div>
          </article>

          <!-- Blog Post 2 -->
          <article class="destination-card">
            <div class="card-image">
              <img src="images/Baga.jpeg" alt="Goa Beach Guide">
            </div>
            <div class="card-content">
              <h3>Goa Beaches: A Complete Travel Guide</h3>
              <p>From the party beaches of Baga to the serene shores of Palolem, explore Goa's diverse coastline and find your perfect beach.</p>
              <div class="card-meta">
                <span><i class="fas fa-calendar"></i> January 10, 2025</span>
                <span><i class="fas fa-user"></i> By Aditi Sharma</span>
              </div>
            </div>
          </article>

          <!-- Blog Post 3 -->
          <article class="destination-card">
            <div class="card-image">
              <img src="images/munnar.jpeg" alt="Munnar Tea Gardens">
            </div>
            <div class="card-content">
              <h3>Munnar's Tea Gardens: A Photographer's Paradise</h3>
              <p>Capture the rolling hills, emerald tea plantations, and misty landscapes of Munnar with our photography tips and best spots guide.</p>
              <div class="card-meta">
                <span><i class="fas fa-calendar"></i> January 5, 2025</span>
                <span><i class="fas fa-user"></i> By Vikram Singh</span>
              </div>
            </div>
          </article>

          <!-- Blog Post 4 -->
          <article class="destination-card">
            <div class="card-image">
              <img src="images/radhanagar.jpg" alt="Andaman Islands">
            </div>
            <div class="card-content">
              <h3>Andaman Islands: Paradise on Earth</h3>
              <p>Explore the pristine beaches, crystal-clear waters, and rich marine life of the Andaman and Nicobar Islands.</p>
              <div class="card-meta">
                <span><i class="fas fa-calendar"></i> December 28, 2024</span>
                <span><i class="fas fa-user"></i> By Rohan Mehta</span>
              </div>
            </div>
          </article>

          <!-- Blog Post 5 -->
          <article class="destination-card">
            <div class="card-image">
              <img src="images/ooty.jpeg" alt="Ooty Hill Station">
            </div>
            <div class="card-content">
              <h3>Ooty: The Nilgiri Hills Experience</h3>
              <p>Take a journey through the Blue Mountains of Tamil Nadu, from the famous toy train to the beautiful botanical gardens.</p>
              <div class="card-meta">
                <span><i class="fas fa-calendar"></i> December 20, 2024</span>
                <span><i class="fas fa-user"></i> By Aditi Sharma</span>
              </div>
            </div>
          </article>

          <!-- Blog Post 6 -->
          <article class="destination-card">
            <div class="card-image">
              <img src="images/Coorg.jpg" alt="Coorg Coffee Plantations">
            </div>
            <div class="card-content">
              <h3>Coorg: Coffee Country Adventures</h3>
              <p>Discover the coffee plantations, waterfalls, and homestays that make Coorg a perfect weekend getaway destination.</p>
              <div class="card-meta">
                <span><i class="fas fa-calendar"></i> December 15, 2024</span>
                <span><i class="fas fa-user"></i> By Vikram Singh</span>
              </div>
            </div>
          </article>
        </div>

        <!-- Newsletter Signup -->
        <div class="destination-card" style="margin-top: 2rem;">
          <div class="card-content">
            <h3>Subscribe to Our Newsletter</h3>
            <p>Get the latest travel tips, destination guides, and exclusive offers delivered to your inbox.</p>
            <form class="newsletter-form" style="display: flex; gap: 10px; margin-top: 15px;">
              <input type="email" placeholder="Enter your email" style="flex: 1; padding: 10px; border-radius: 8px; border: 1px solid #ccc;">
              <button type="submit" style="padding: 10px 20px; background: var(--primary-color); color: white; border: none; border-radius: 8px; cursor: pointer;">Subscribe</button>
            </form>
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
        <a href="blog.php" class="active">Travel Blog</a>
        <a href="contact.php">Contact</a>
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
