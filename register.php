<?php
// ============================================================
// register.php - Donor Registration Page
// ============================================================
// Displays a registration form for new blood donors.
// On form submission, validates input and inserts into database.
// Uses prepared statements for SQL injection prevention.
// ============================================================

// Initialize variables for messages
$successMsg = '';
$errorMsg   = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // Include database connection
  require_once 'db.php';

  // Sanitize and collect form data
  $name        = htmlspecialchars(trim($_POST['name']));
  $age         = intval($_POST['age']);
  $gender      = htmlspecialchars(trim($_POST['gender']));
  $blood_group = htmlspecialchars(trim($_POST['blood_group']));
  $phone       = htmlspecialchars(trim($_POST['phone']));
  $email       = htmlspecialchars(trim($_POST['email']));
  $location    = htmlspecialchars(trim($_POST['location']));

  // Server-side validation
  if (empty($name) || empty($gender) || empty($blood_group) || empty($phone) || empty($email) || empty($location)) {
    $errorMsg = 'All fields are required. Please fill in every field.';
  } elseif ($age < 18 || $age > 65) {
    $errorMsg = 'Age must be between 18 and 65 years.';
  } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errorMsg = 'Phone number must be exactly 10 digits.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errorMsg = 'Please enter a valid email address.';
  } else {
    // Prepare SQL statement (prevents SQL injection)
    $stmt = $conn->prepare("INSERT INTO donors (name, age, gender, blood_group, phone, email, location) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssss", $name, $age, $gender, $blood_group, $phone, $email, $location);

    // Execute the statement
    if ($stmt->execute()) {
      $successMsg = 'Thank you! You have been successfully registered as a blood donor.';
    } else {
      $errorMsg = 'Something went wrong. Please try again later.';
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Register as a blood donor on BloodConnect. Fill in your details and help save lives.">
  <title>Register as Donor | BloodConnect</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="style.css" rel="stylesheet">
</head>
<body>

  <!-- ==================== NAVBAR ==================== -->
  <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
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
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="register.php">Register Donor</a></li>
          <li class="nav-item"><a class="nav-link" href="search.php">Search Donor</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#contact-section">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ==================== PAGE HEADER ==================== -->
  <section class="page-header">
    <div class="container text-center">
      <h1>Register as <span class="text-gradient">Blood Donor</span></h1>
      <p class="mt-2">Fill in your details below to join our donor network and help save lives.</p>
    </div>
  </section>

  <!-- ==================== REGISTRATION FORM ==================== -->
  <section class="section-padding">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">

          <!-- Success / Error Messages from PHP -->
          <?php if (!empty($successMsg)): ?>
            <div class="alert-custom-success mb-4 animate-in">
              <i class="bi bi-check-circle-fill me-2"></i><?php echo $successMsg; ?>
            </div>
          <?php endif; ?>

          <?php if (!empty($errorMsg)): ?>
            <div class="alert-custom-error mb-4 animate-in">
              <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $errorMsg; ?>
            </div>
          <?php endif; ?>

          <!-- JavaScript Error Container -->
          <div id="form-errors" style="display:none;" class="mb-4"></div>

          <!-- Registration Form -->
          <div class="form-container animate-in">
            <h4 class="mb-4"><i class="bi bi-person-plus-fill me-2" style="color:var(--primary-light);"></i>Donor Registration Form</h4>

            <form action="register.php" method="POST" onsubmit="return validateRegistrationForm()" id="registrationForm" novalidate>

              <!-- Full Name -->
              <div class="mb-3">
                <label for="name" class="form-label">Full Name <span style="color:var(--primary);">*</span></label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
              </div>

              <!-- Age and Gender Row -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="age" class="form-label">Age <span style="color:var(--primary);">*</span></label>
                  <input type="number" class="form-control" id="age" name="age" placeholder="e.g. 25" min="18" max="65" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="gender" class="form-label">Gender <span style="color:var(--primary);">*</span></label>
                  <select class="form-select" id="gender" name="gender" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
              </div>

              <!-- Blood Group and Phone Row -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="blood_group" class="form-label">Blood Group <span style="color:var(--primary);">*</span></label>
                  <select class="form-select" id="blood_group" name="blood_group" required>
                    <option value="">-- Select Blood Group --</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="phone" class="form-label">Phone Number <span style="color:var(--primary);">*</span></label>
                  <input type="tel" class="form-control" id="phone" name="phone" placeholder="10-digit number" required>
                </div>
              </div>

              <!-- Email -->
              <div class="mb-3">
                <label for="email" class="form-label">Email Address <span style="color:var(--primary);">*</span></label>
                <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
              </div>

              <!-- Location -->
              <div class="mb-4">
                <label for="location" class="form-label">Location (City / Area) <span style="color:var(--primary);">*</span></label>
                <input type="text" class="form-control" id="location" name="location" placeholder="e.g. Mumbai, Andheri" required>
              </div>

              <!-- Submit Button -->
              <button type="submit" class="btn btn-primary-custom w-100" id="submit-btn">
                <span><i class="bi bi-check-circle-fill me-2"></i>Register as Donor</span>
              </button>

            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== FOOTER ==================== -->
  <footer class="footer-section">
    <div class="container">
      <div class="footer-bottom" style="margin-top:0; border-top:none;">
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
