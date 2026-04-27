<?php
// ============================================================
// index.php - Homepage of Blood Donor Finder Website
// ============================================================
// Displays the hero section, features, blood donation awareness,
// and a call-to-action to register or search donors.
// ============================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Blood Donor Finder - Quickly find blood donors in your area during emergencies. Register as a donor or search for available donors by blood group and location.">
  <title>Blood Donor Finder | Save Lives, Donate Blood</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="style.css" rel="stylesheet">
</head>
<body>

  <!-- ==================== NAVBAR ==================== -->
  <nav class="navbar navbar-expand-lg navbar-custom fixed-top" id="main-navbar">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <span class="brand-icon"><i class="bi bi-droplet-fill"></i></span>
        BloodConnect
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Register Donor</a></li>
          <li class="nav-item"><a class="nav-link" href="search.php">Search Donor</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact-section">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ==================== HERO SECTION ==================== -->
  <section class="hero-section" id="hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7">
          <div class="hero-content">
            <h1 class="animate-in">
              Every Drop<br>
              <span class="text-gradient">Saves a Life</span>
            </h1>
            <p class="lead animate-in animate-delay-1">
              Find blood donors instantly in your area during emergencies. Register as a donor
              and become a hero — your single donation can save up to three lives.
            </p>
            <div class="d-flex gap-3 flex-wrap animate-in animate-delay-2">
              <a href="register.php" class="btn btn-primary-custom">
                <span><i class="bi bi-person-plus-fill me-2"></i>Register as Donor</span>
              </a>
              <a href="search.php" class="btn btn-outline-custom">
                <i class="bi bi-search me-2"></i>Find a Donor
              </a>
            </div>
            <div class="hero-stats animate-in animate-delay-3">
              <div class="hero-stat">
                <h3>8+</h3>
                <p>Blood Groups</p>
              </div>
              <div class="hero-stat">
                <h3>24/7</h3>
                <p>Available</p>
              </div>
              <div class="hero-stat">
                <h3>Fast</h3>
                <p>Search Results</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5 d-none d-lg-flex justify-content-center align-items-center">
          <!-- Decorative blood drop illustration using CSS -->
          <div style="position:relative;">
            <div style="width:220px;height:280px;background:linear-gradient(180deg,var(--primary),var(--primary-dark));
              border-radius:50% 50% 50% 50% / 60% 60% 40% 40%;
              box-shadow:0 0 80px rgba(198,40,40,0.4), inset 0 -20px 40px rgba(0,0,0,0.2);
              display:flex;align-items:center;justify-content:center;
              animation:float 6s ease-in-out infinite;">
              <i class="bi bi-heart-pulse-fill" style="font-size:5rem;color:rgba(255,255,255,0.9);"></i>
            </div>
            <!-- Floating mini badges -->
            <div class="blood-badge" style="position:absolute;top:10px;right:-30px;animation:float 4s ease-in-out infinite;">A+</div>
            <div class="blood-badge" style="position:absolute;bottom:30px;left:-40px;animation:float 5s ease-in-out infinite;animation-delay:-2s;">O-</div>
            <div class="blood-badge" style="position:absolute;top:50%;right:-50px;animation:float 4.5s ease-in-out infinite;animation-delay:-1s;">B+</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== FEATURES SECTION ==================== -->
  <section class="section-padding" id="features">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">Three simple steps to save a life</p>
      </div>
      <div class="row g-4">
        <!-- Feature 1 -->
        <div class="col-md-4 animate-on-scroll">
          <div class="info-card text-center">
            <div class="card-icon mx-auto"><i class="bi bi-person-plus-fill"></i></div>
            <h5>Register as Donor</h5>
            <p>Fill in your details including blood group, location, and contact info to join our donor network.</p>
          </div>
        </div>
        <!-- Feature 2 -->
        <div class="col-md-4 animate-on-scroll">
          <div class="info-card text-center">
            <div class="card-icon mx-auto"><i class="bi bi-search-heart"></i></div>
            <h5>Search Donors</h5>
            <p>Search by blood group and location to find matching donors near you in seconds.</p>
          </div>
        </div>
        <!-- Feature 3 -->
        <div class="col-md-4 animate-on-scroll">
          <div class="info-card text-center">
            <div class="card-icon mx-auto"><i class="bi bi-telephone-fill"></i></div>
            <h5>Contact & Connect</h5>
            <p>Reach out to donors directly via phone or email to arrange the blood donation.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== BLOOD GROUP SECTION ==================== -->
  <section class="section-padding" style="background:rgba(198,40,40,0.03);">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">All Blood Groups Covered</h2>
        <p class="section-subtitle">We support donors and requests for every blood type</p>
      </div>
      <div class="d-flex flex-wrap justify-content-center gap-4">
        <?php
        // List of all 8 major blood groups
        $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        foreach ($groups as $g) {
          echo '<div class="blood-badge animate-on-scroll" style="width:70px;height:70px;font-size:1.1rem;">' . $g . '</div>';
        }
        ?>
      </div>
    </div>
  </section>

  <!-- ==================== AWARENESS SECTION ==================== -->
  <section class="awareness-section section-padding" id="about">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-5 mb-4 mb-lg-0">
          <h2 class="section-title">Why Donate<br><span class="text-gradient">Blood?</span></h2>
          <p class="text-secondary mt-3">
            Blood donation is one of the most significant contributions a person can make to society.
            Every two seconds, someone needs blood. Your donation matters more than you think.
          </p>
        </div>
        <div class="col-lg-7">
          <div class="fact-item animate-on-scroll">
            <div class="fact-icon"><i class="bi bi-heart-fill"></i></div>
            <div class="fact-text">
              <h6>Save Up To 3 Lives</h6>
              <p>A single blood donation can save up to three lives as blood is separated into components.</p>
            </div>
          </div>
          <div class="fact-item animate-on-scroll">
            <div class="fact-icon"><i class="bi bi-clock-fill"></i></div>
            <div class="fact-text">
              <h6>Every 2 Seconds</h6>
              <p>Someone in the world needs blood every two seconds. Your donation helps meet this constant demand.</p>
            </div>
          </div>
          <div class="fact-item animate-on-scroll">
            <div class="fact-icon"><i class="bi bi-shield-check"></i></div>
            <div class="fact-text">
              <h6>Safe & Quick Process</h6>
              <p>Blood donation is a safe process that takes only about 10-15 minutes. Your body replenishes the blood within 24-48 hours.</p>
            </div>
          </div>
          <div class="fact-item animate-on-scroll">
            <div class="fact-icon"><i class="bi bi-emoji-smile-fill"></i></div>
            <div class="fact-text">
              <h6>Health Benefits</h6>
              <p>Regular blood donation reduces the risk of heart disease and helps maintain healthy iron levels in the body.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== CTA SECTION ==================== -->
  <section class="section-padding">
    <div class="container">
      <div class="cta-section animate-on-scroll">
        <h2>Ready to Make a Difference?</h2>
        <p class="mt-3 mb-4">Join our community of blood donors and help save lives every day.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
          <a href="register.php" class="btn btn-cta-white">
            <i class="bi bi-person-plus-fill me-2"></i>Register Now
          </a>
          <a href="search.php" class="btn btn-outline-custom" style="border-color:rgba(255,255,255,0.3);color:#fff;">
            <i class="bi bi-search me-2"></i>Search Donors
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== FOOTER ==================== -->
  <footer class="footer-section" id="contact-section">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <h5><i class="bi bi-droplet-fill me-2" style="color:var(--primary-light);"></i>BloodConnect</h5>
          <p>A platform dedicated to connecting blood donors with those in need. Together, we can save lives.</p>
        </div>
        <div class="col-lg-4">
          <h5>Quick Links</h5>
          <ul class="footer-links">
            <li><a href="index.php"><i class="bi bi-chevron-right me-1"></i>Home</a></li>
            <li><a href="register.php"><i class="bi bi-chevron-right me-1"></i>Register as Donor</a></li>
            <li><a href="search.php"><i class="bi bi-chevron-right me-1"></i>Search Donors</a></li>
            <li><a href="#about"><i class="bi bi-chevron-right me-1"></i>About</a></li>
          </ul>
        </div>
        <div class="col-lg-4">
          <h5>Contact Us</h5>
          <p><i class="bi bi-envelope me-2"></i>support@bloodconnect.com</p>
          <p><i class="bi bi-telephone me-2"></i>+91-1234567890</p>
          <p><i class="bi bi-geo-alt me-2"></i>India</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> BloodConnect. All rights reserved. | Made with <i class="bi bi-heart-fill" style="color:var(--primary);"></i></p>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom JS -->
  <script src="script.js"></script>
</body>
</html>
