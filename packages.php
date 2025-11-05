<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

$res = $mysqli->query('SELECT id, title, description, price, duration, image FROM packages ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Packages - HillSagar</title>
    <meta name="description" content="Explore all our travel packages for hill stations and beaches across India.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="main.css">
</head>
<body>
<header class="main-header">
  <div class="navbar container">
    
    <!-- Left: Slogan -->
    <div class="slogan">
    <div class="hill.sagar"><p style="font-size: xx-large ;color: rgb(0, 0, 0); text-decoration: underline overline;"><strong>Hill Sagar</strong></p></div>
      Where Mountains Meet the Sea
    </div>

    <!-- Center: Navigation -->
    <nav class="nav-links" aria-label="Main navigation">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="packages.php">Packages</a></li>
        <li><a href="contact.php">Contact</a></li>
        <?php if (!isUserLoggedIn()): ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php else: ?>
            <li><a href="user_home.php">My Page</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </nav>

    <!-- Right: Dark Mode -->
    <button class="theme-toggle" id="themeToggle">
      <i class="fas fa-moon"></i> <span>Dark Mode</span>
    </button>

  </div>
</header>

<main>
    <section id="hero" aria-label="Hero section">
        <!-- Background Video -->
        <video autoplay muted loop playsinline class="hero-video">
        <source src="images/backgrounds .mp4" type="video/mp4">
        Your browser does not support the video tag.        
        </video>

        <!-- Hero Content -->
        <div class="hero-content">
        <h2>All Travel Packages</h2>
        <p>Discover our complete collection of curated travel experiences across India's most beautiful destinations.</p>
        </div>
    </section>

    <section id="packages" aria-label="All packages">
        <div class="container">
            <div class="section-header">
                <h2>Complete Package Collection</h2>
                <p>Choose from our extensive range of travel packages</p>
            </div>
            <div class="destination-grid">
                <?php while ($row = $res->fetch_assoc()): ?>
                    <article class="destination-card">
                        <div class="card-image">
                            <?php if (!empty($row['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>"/>
                            <?php else: ?>
                                <img src="images/shimla.jpg" alt="<?php echo htmlspecialchars($row['title']); ?>"/>
                            <?php endif; ?>
                        </div>
                        <div class="card-content">
                            <div>
                                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                <p><?php echo nl2br(htmlspecialchars(substr($row['description'],0,160))); ?>...</p>
                                <p><strong>Duration:</strong> <?php echo htmlspecialchars($row['duration']); ?></p>
                            </div>
                            <div class="card-meta">
                                <span class="rating">₹<?php echo htmlspecialchars($row['price']); ?></span>
                                <a href="<?php echo isUserLoggedIn() ? 'book_package.php?id='.(int)$row['id'] : 'login.php'; ?>" class="cta-button">Book Now</a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-column">
                <h3>About HillSagar</h3>
                <p>Discover India's most beautiful hill stations and pristine beaches with our expertly curated travel guides and recommendations.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <p><a href="index.php#hills" style="color: black;">Hill Stations</a></p>
                <p><a href="index.php#beaches" style="color: black;">Beaches</a></p>
                <p><a href="packages.php" style="color: black;">All Packages</a></p>
                <p><a href="contact.php" style="color: black;">Contact</a></p>
            </div>
            <div class="footer-column">
                <h3>Contact Us</h3>
                <p><i class="fas fa-envelope"></i> info@hillsagar.com</p>
                <p><i class="fas fa-phone"></i> +91 9876543210</p>
                <p><i class="fas fa-map-marker-alt"></i> Mumbai, India</p>
            </div>
        </div>
        
        <div class="footer-nav">
            <a href="aboutus.html">About Us</a>
            <a href="blog.html">Travel Blog</a>
            <a href="contact.html">Contact</a>
            <a href="privacy.html">Privacy Policy</a>
            <a href="terms.html">Terms of Service</a>
        </div>

        <div class="copyright">
            <p style="color: black;"><strong>&copy; 2023 HillSagar. All rights reserved.</strong></p>
        </div>
    </div>
</footer>

<script src="main.js">
</script>
</body>
</html>


