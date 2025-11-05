<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>HillSagar • Beaches in India</title>
  <meta name="description" content="Explore India's best beaches — golden sands, palm trees, and clear waters. Photos, quick facts, and travel inspiration." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="main.css" />
  <style>
    /* Hero video background */
    .page-hero {
      position: relative;
      height: 90vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      border-radius: var(--border-radius);
      overflow: hidden;
      margin: 0.2rem 0 3rem;
    }
    .page-hero video {
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }
    .page-hero .hero-content {
      max-width: 800px;
      padding: 2rem;
       
      border-radius: var(--border-radius);
    }
    .filters {
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
      gap: 1rem;
      margin: 0 0 2rem;
    }
    .filter-card {
      background: var(--card-bg);
      border: var(--border);
      border-radius: var(--border-radius);
      padding: 1rem;
      box-shadow: var(--shadow);
      backdrop-filter: var(--backdrop);
    }
    .filter-card label {
      font-weight: 700;
      margin-bottom: .5rem;
      display: block;
      color: var(--primary-color);
    }
    .filter-card input, .filter-card select {
      width: 100%;
      padding: .8rem;
      border-radius: 12px;
      border: 1px solid rgba(0,0,0,.08);
      background: transparent;
    }
    .destination-grid.compact .destination-card { height: 430px; }
    .chip { display: inline-flex; align-items: center; gap:.4rem; padding:.35rem .7rem; border-radius:999px; background: var(--gray-light); font-size:.85rem }
    .chip i { opacity:.7 }
    .back-to-top { position:fixed;font-size: xx-large; right:18px; bottom:18px; border:none; border-radius:999px; padding:.9rem 1rem; background:var(--accent-color); color:var(--secondary-color); box-shadow:var(--shadow); cursor:pointer; display:none; }
    .back-to-top:hover { transform:translateY(-2px) }
    .badge { position:absolute; top:10px; left:10px; background:rgba(0,0,0,.55); color:#fff; padding:.35rem .6rem; border-radius:999px; font-size:.8rem }
    .card-image { position:relative }

    /* Book Now Button */
    .card-actions {
      margin-top: 15px;
      text-align: center;
    }

    .book-now-btn {
      background: linear-gradient(45deg, var(--primary-color), #21867a);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 25px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(42, 157, 143, 0.3);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .book-now-btn:hover {
      background: linear-gradient(45deg, #21867a, var(--primary-color));
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(42, 157, 143, 0.4);
    }

    .book-now-btn:active {
      transform: translateY(0);
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="main-header">
    <div class="navbar container">
      <div class="slogan">
        <div class="hill.sagar"><p style="font-size: xx-large; color: black; text-decoration: underline overline;"><strong>Hill Sagar</strong></p></div>
        Where Mountains Meet the Sea
      </div>
      <nav class="nav-links" aria-label="Main navigation">
        <ul>
          <li><a href="hills.php">Hill Stations</a></li>
          <li><a href="beaches.php" class="active">Beaches</a></li>
          <li><a href="#featured">Destinations</a></li>
          <li><a href="#faq">FAQ</a></li>
          <li><a href="contact.php">Contact</a></li>
          <li><a href="main.php">Home</a></li>
        </ul>
      </nav>
      <button class="theme-toggle" id="themeToggle"><i class="fas fa-moon"></i> <span>Dark Mode</span></button>
    </div>
  </header> 

  <!-- Hero -->
 <section class="page-hero" aria-label="Hill stations hero">
  <!-- Background video -->
  <video autoplay muted loop playsinline class="hero-video">
    <source src="images/backgrounds .mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- Overlay content -->
  <div class="hero-content">
    <h1>India's Enchanting Hill Stations</h1>
    <p>Curated picks across the Himalayas, Western & Eastern Ghats, the Deccan, and the North-East. Filter by state or season and start planning your next escape.</p>
    <p class="subtle" style="margin-top:8px">
      <span class="chip"><i class="fa-solid fa-snowflake"></i> Best for Oct–Jun (most North)</span>
      <span class="chip"><i class="fa-solid fa-cloud-sun"></i> Sep–May (South/West)</span>
    </p>
  </div>
</section>

  <!-- Main Content -->
  <main>
    <section class="container" id="list">
      <div class="section-header">
        <h2>Top Beach Destinations</h2>
        <p>Search by name and filter by state. Each card shows quick highlights and rating.</p>
      </div>

      <!-- Filters -->
      <div class="filters">
        <div class="filter-card">
          <label for="search">Search place</label>
          <input type="search" id="search" placeholder="e.g., Goa, Kovalam, Gokarna…" />
        </div>
        <div class="filter-card">
          <label for="state">State/UT</label>
          <select id="state">
            <option value="">All</option>
            <option>Goa</option>
            <option>Kerala</option>
            <option>Tamil Nadu</option>
            <option>Karnataka</option>
            <option>Maharashtra</option>
            <option>Andaman & Nicobar</option>
            <option>Odisha</option>
            <option>Gujarat</option>
            <option>West Bengal</option>
            <option>Andhra Pradesh</option>
          </select>
        </div>
      </div>

      <!-- Grid -->
      <div class="destination-grid compact" id="cards"></div>
      <p id="resultsCount" class="subtle"></p>
    </section>

    <!-- FAQ -->
    <section id="faq">
      <div class="container">
        <div class="section-header">
          <h2>Beach FAQ</h2>
          <p>Quick answers to common beach travel questions.</p>
        </div>
        <div class="destination-grid">
          <article class="testimonial">
            <h3><i class="fa-solid fa-cloud-sun"></i> Best time to visit?</h3>
            <p>Goa & West Coast — Nov to Feb (cool, sunny). East Coast — Oct to Mar. Andamans — Dec to Apr. Avoid monsoons (Jun–Sep).</p>
          </article>
          <article class="testimonial">
            <h3><i class="fa-solid fa-road"></i> How do I get around?</h3>
            <p>Most beaches connect via airports (Goa, Kochi, Chennai, Port Blair). Scooters & cabs are common near tourist hubs.</p>
          </article>
          <article class="testimonial">
            <h3><i class="fa-solid fa-camera"></i> Photography tips?</h3>
            <p>Sunrise & sunset for golden reflections. Carry ND filters for waves and waterproof pouches for gadgets.</p>
          </article>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer id="contact">
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <h3>About HillSagar</h3>
          <p>Discover India's most beautiful hill stations with curated tips and season-wise suggestions.</p>
          <div class="social-links">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
          </div>
        </div>
        <div class="footer-column">
          <h3>Quick Links</h3>
          <p><a href="hills.php">Home • Hills</a></p>
          <p><a href="beaches.php">Home • Beaches</a></p>
          <p><a href="#faq">FAQ</a></p>
        </div>
        <div class="footer-column">
          <h3>Contact</h3>
          <p><i class="fas fa-envelope"></i> info@hillsagar.com</p>
          <p><i class="fas fa-phone"></i> +91 9876543210</p>
          <p><i class="fas fa-map-marker-alt"></i> Mumbai, India</p>
        </div>
      </div>
      <div class="footer-nav">
        <a href="aboutus.php">About Us</a>
        <a href="blog.php">Travel Blog</a>
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Service</a>
      </div>
      <div class="copyright">
        <p>&copy; 2025 HillSagar. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <button class="back-to-top" id="toTop"><i class="fa-solid fa-arrow-up"></i></button>

  <script>
    // Theme toggle
    const themeToggle = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('hs-theme');
    if(savedTheme === 'dark'){ document.body.classList.add('dark-theme'); }
    themeToggle.addEventListener('click',()=>{
      const isDark = document.body.classList.toggle('dark-theme');
      localStorage.setItem('hs-theme', isDark ? 'dark' : 'light');
    });

    // Beaches dataset
    const BEACHES = [
      {name:'Baga Beach', state:'Goa', rating:4.7, img:'images/Baga.jpeg', blurb:'Lively beach with nightlife, clubs, and water sports.'},
      {name:'Palolem Beach', state:'Goa', rating:4.8, img:'images/Palolem_Beach.jpg', blurb:'Scenic crescent-shaped beach with calm waters.'},
      {name:'Varkala Beach', state:'Kerala', rating:4.7, img:'images/Varkala_Beach.jpg', blurb:'Cliffside beach with mineral springs and cafes.'},
      {name:'Kovalam Beach', state:'Kerala', rating:4.6, img:'images/KOVALAM.jpg', blurb:'Famous lighthouse beach with palm-lined shores.'},
      {name:'Marina Beach', state:'Tamil Nadu', rating:4.5, img:'images/marina.jpg', blurb:'World's second longest urban beach in Chennai.'},
      {name:'Mahabalipuram Beach', state:'Tamil Nadu', rating:4.4, img:'images/Mahabalipuram.jpg', blurb:'Historic temples meet golden sands.'},
      {name:'Gokarna Beach', state:'Karnataka', rating:4.6, img:'images/Gokarna.jpg', blurb:'Pristine beaches with backpacker vibes.'},
      {name:'Om Beach', state:'Karnataka', rating:4.5, img:'images/om.jpg', blurb:'Unique Om-shaped shoreline, popular for yoga.'},
      {name:'Alibaug Beach', state:'Maharashtra', rating:4.3, img:'images/Alibaug.jpg', blurb:'Weekend escape near Mumbai with forts and sands.'},
      {name:'Ganpatipule Beach', state:'Maharashtra', rating:4.6, img:'images/Ganpatipule.jpeg', blurb:'Clean Konkan coast with a famous Ganesh temple.'},
      {name:'Radhanagar Beach', state:'Andaman & Nicobar', rating:4.9, img:'images/radhanagar.jpg', blurb:'Asia's best beach with white sands and turquoise waters.'},
      {name:'Elephant Beach', state:'Andaman & Nicobar', rating:4.7, img:'images/ElephantBeach.jpg', blurb:'Snorkeling paradise with coral reefs.'},
      {name:'Puri Beach', state:'Odisha', rating:4.4, img:'images/Puri.jpg', blurb:'Spiritual and cultural hotspot on the east coast.'},
      {name:'Mandarmani Beach', state:'West Bengal', rating:4.2, img:'images/Mandarmani.jpg', blurb:'Longest drive-in beach on the east coast.'},
      {name:'Digha Beach', state:'West Bengal', rating:4.3, img:'images/Digha.jpg', blurb:'Popular family-friendly beach with calm waves.'},
      {name:'Rushikonda Beach', state:'Andhra Pradesh', rating:4.5, img:'images/Rushikonda.jpg', blurb:'Golden sands near Visakhapatnam with water sports.'},
      {name:'Diu Beach', state:'Gujarat', rating:4.4, img:'images/Diu.jpg', blurb:'Calm, less crowded beach with Portuguese history.'},
      {name:'Tarkarli Beach', state:'Maharashtra', rating:4.6, img:'images/Tarkarli.jpg', blurb:'Clear waters and coral reefs, great for diving.'},
    ];

    const grid = document.getElementById('cards');
    const search = document.getElementById('search');
    const stateSel = document.getElementById('state');
    const results = document.getElementById('resultsCount');

    function render(){
      const q = (search.value||'').toLowerCase();
      const st = stateSel.value;
      let list = BEACHES.filter(b => (!q || b.name.toLowerCase().includes(q)) && (!st || b.state===st));
      grid.innerHTML = list.map(b => `
        <article class="destination-card">
          <div class="card-image">
            <span class="badge">${b.state}</span>
            <img loading="lazy" src="${b.img}" alt="${b.name} beach in ${b.state}" />
          </div>
          <div class="card-content">
            <h3>${b.name}</h3>
            <p>${b.blurb}</p>
            <div class="card-meta"><span class="rating">★ ${b.rating.toFixed(1)}</span></div>
            <div class="card-actions">
              <button class="book-now-btn" onclick="bookPackage('${b.name}', '${b.state}')">
                <i class="fas fa-calendar-plus"></i> Book Now
              </button>
            </div>
          </div>
        </article>
      `).join('');
      results.textContent = `${list.length} beach${list.length===1?'':'es'} shown`;
    }

    [search, stateSel].forEach(el => el.addEventListener('input', render));
    render();

    const toTop = document.getElementById('toTop');
    window.addEventListener('scroll', ()=>{ toTop.style.display = window.scrollY > 600 ? 'block':'none'; });
    toTop.addEventListener('click',()=>window.scrollTo({top:0,behavior:'smooth'}));

    // Book Package Function
    function bookPackage(destination, state) {
      // Check if user is logged in
      const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
      
      if (!isLoggedIn) {
        // Redirect to login page
        alert('Please login to book packages!');
        window.location.href = 'login.php';
        return;
      }
      
      // Store booking details in localStorage for the booking form
      localStorage.setItem('selected_destination', destination);
      localStorage.setItem('selected_state', state);
      localStorage.setItem('package_type', 'beach');
      
      // Redirect to booking page
      window.location.href = 'book_package.php';
    }
  </script>
</body>
</html>
