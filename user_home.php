<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
requireUserLogin();

$name = $_SESSION['user_name'] ?? 'User';
$photo = $_SESSION['user_photo'] ?? null;
$packages = $mysqli->query("SELECT id, title, price, duration, image FROM packages ORDER BY id DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HillSagar - Welcome <?php echo htmlspecialchars($name); ?></title>
    <meta name="description" content="Welcome to your personalized travel experience with HillSagar. Discover and book amazing travel packages.">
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
        <li><a href="user_dashboard.php">Dashboard</a></li>
        <li><a href="packages.php">All Packages</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>

    <!-- Right: User Profile -->
    <div class="user-profile">
        <?php if ($photo): ?>
            <img src="uploads/<?php echo htmlspecialchars($photo); ?>" alt="Profile" style="width:40px;height:40px;border-radius:50%;object-fit:cover;margin-right:10px;"/>
        <?php endif; ?>
        <span style="color: #000; font-weight: bold;">Welcome, <?php echo htmlspecialchars($name); ?>!</span>
    </div>

  </div>
</header>

<main>
       <main>
        <section id="hero" aria-label="Hero section">
            <!-- Background Video -->
            <video autoplay muted loop playsinline class="hero-video">
            <source src="images/backgrounds .mp4" type="video/mp4">
            Your browser does not support the video tag.        
            </video>

            <!-- Hero Content -->
            <div class="hero-content">
            <h2>Welcome Back, <?php echo htmlspecialchars($name); ?>!</h2>
            <p>Ready for your next adventure? Explore our curated travel packages and book your perfect getaway.</p>
            <a href="#packages" class="cta-button">View Packages</a>
            </div>
        </section>
        
        <!-- Available Packages Section -->
        <section id="packages" aria-label="Available packages">
            <div class="container">
                <div class="section-header">
                    <h2>Available Travel Packages</h2>
                    <p>Choose from our handpicked selection of amazing destinations</p>
                </div>
                <div class="destination-grid">
                    <?php while($row = $packages->fetch_assoc()): ?>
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
                                    <p>Duration: <?php echo htmlspecialchars($row['duration']); ?></p>
                                </div>
                                <div class="card-meta">
                                    <span class="rating">₹<?php echo htmlspecialchars($row['price']); ?></span>
                                    <a href="book_package.php?id=<?php echo (int)$row['id']; ?>" class="cta-button">Book Now</a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>

        <section id="hills" aria-labelledby="hills-heading" >
            <div class="container">
                <div class="section-header">
                    <h2 id="hills-heading">India's Enchanting Hill Stations</h2>
                    <p>Escape the heat and explore the cool climes of India's most beautiful mountain retreats.</p>
                </div>
                
                <div class="destination-grid">
                    <article class="destination-card">
                        <div class="card-image slideshow">
                            <img src="images/shimla.jpg" alt="Shimla hill station">
                        </div>

                        <div class="card-content">
                            <div>
                            <h3>Shimla, Himachal Pradesh</h3>
                            <p>The queen of hill stations with colonial charm and panoramic views of the Himalayas.</p>
                            </div>
                            <div class="card-meta">
                            <span class="rating">★ 4.8</span>
                            <span>Best: Oct-Jun</span>
                            </div>
                        </div>
                    </article>

                    
                    <article class="destination-card">
                        <div class="card-image">
                            <img src="images/darjeeling.jpg" alt="Darjeeling tea gardens">
                        </div>
                        <div class="card-content">
                            <div>
                                <h3>Darjeeling, West Bengal</h3>
                                <p>Famous for its tea gardens and stunning views of Kanchenjunga peak.</p>
                            </div>
                            <div class="card-meta">
                                <span class="rating">★ 4.7</span>
                                <span>Best: Feb-Mar, Sep-Dec</span>
                            </div>
                        </div>
                    </article>
                    
                    <article class="destination-card">
                        <div class="card-image">
                            <img src="images/munnar.jpeg" alt="Munnar tea plantations">
                        </div>
                        <div class="card-content">
                            <div>
                                <h3>Munnar, Kerala</h3>
                                <p>Rolling tea plantations and misty mountains in God's Own Country.</p>
                            </div>
                            <div class="card-meta">
                                <span class="rating">★ 4.6</span>
                                <span>Best: Sep-May</span>
                            </div>
                        </div>
                    </article>
                    
                    <article class="destination-card">
                        <div class="card-image">
                            <img src="images/manali.jpeg" alt="Manali mountains">
                        </div>
                        <div class="card-content">
                            <div>
                                <h3>Manali, Himachal Pradesh</h3>
                                <p>Adventure capital with snow-capped peaks and lush valleys.</p>
                            </div>
                            <div class="card-meta">
                                <span class="rating">★ 4.5</span>
                                <span>Best: Oct-Jun</span>
                            </div>
                        </div>
                    </article>
                </div>
                
                <a href="hills.html" class="see-more">View All Hill Stations <i class="fas fa-arrow-right"></i></a>
            </div>
        </section>

        <section id="beaches" aria-labelledby="beaches-heading" >
            <div class="container">
                <div class="section-header">
                    <h2 id="beaches-heading">India's Pristine Beaches</h2>
                    <p>From party beaches to secluded coves, find your perfect coastal escape.</p>
                </div>
                
                <div class="destination-grid">
                    <article class="destination-card">
                        <div class="card-image">
                            <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Palolem beach, Goa">
                        </div>
                        <div class="card-content">
                            <div>
                                <h3>Palolem, Goa</h3>
                                <p>Crescent-shaped beach with calm waters and charming beach huts.</p>
                            </div>
                            <div class="card-meta">
                                <span class="rating">★ 4.7</span>
                                <span>Best: Oct-Mar</span>
                            </div>
                        </div>
                    </article>
                    
                    <article class="destination-card">
                        <div class="card-image">
                            <img src="images/RADHANAGAR" alt="Radhanagar beach, Andaman">
                        </div>
                        <div class="card-content">
                            <div>
                                <h3>Radhanagar, Andaman</h3>
                                <p>Voted among Asia's best beaches with powdery white sand.</p>
                            </div>
                            <div class="card-meta">
                                <span class="rating">★ 4.9</span>
                                <span>Best: Oct-May</span>
                            </div>
                        </div>
                    </article>
                    
                    <article class="destination-card">
                        <div class="card-image">
                            <img src="images/KOVALAM.jpg" alt="Kovalam beach, Kerala">
                        </div>
                        <div class="card-content">
                            <div>
                                <h3>Kovalam, Kerala</h3>
                                <p>Three beautiful crescent beaches with lighthouse views.</p>
                            </div>
                            <div class="card-meta">
                                <span class="rating">★ 4.5</span>
                                <span>Best: Sep-May</span>
                            </div>
                        </div>
                    </article>
                    
                    <article class="destination-card">
                        <div class="card-image">
                            <img src="images/varkala" alt="Varkala beach, Kerala">
                        </div>
                        <div class="card-content">
                            <div>
                                <h3>Varkala, Kerala</h3>
                                <p>Cliff-lined beach with mineral springs and stunning sunsets.</p>
                            </div>
                            <div class="card-meta">
                                <span class="rating">★ 4.6</span>
                                <span>Best: Aug-Mar</span>
                            </div>
                        </div>
                    </article>
                </div>
                
                <a href="beaches.html" class="see-more">View All Beaches <i class="fas fa-arrow-right"></i></a>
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
                    <p><a href="#hills" style="color: black;">Hill Stations</a></p>
                    <p><a href="#beaches" style="color: black;">Beaches</a></p>
                    <p><a href="#packages" style="color: black;">Travel Packages</a></p>
                    <p><a href="user_dashboard.php" style="color: black;">My Dashboard</a></p>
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


