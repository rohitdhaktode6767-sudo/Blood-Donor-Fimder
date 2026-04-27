<?php
// ============================================================
// search.php - Search Donors Page
// ============================================================
// Allows users to search for blood donors by blood group
// and/or location. Displays results as styled cards.
// Uses prepared statements for security.
// ============================================================

// Initialize variables
$donors      = [];
$searched    = false;
$searchBlood = '';
$searchLoc   = '';

// Process search form submission
if ($_SERVER['REQUEST_METHOD'] === 'GET' && (isset($_GET['blood_group']) || isset($_GET['location']))) {

  // Include database connection
  require_once 'db.php';

  $searchBlood = isset($_GET['blood_group']) ? trim($_GET['blood_group']) : '';
  $searchLoc   = isset($_GET['location'])    ? trim($_GET['location'])    : '';
  $searched    = true;

  // Build dynamic query based on provided filters
  $sql    = "SELECT * FROM donors WHERE 1=1";
  $types  = '';
  $params = [];

  if (!empty($searchBlood)) {
    $sql   .= " AND blood_group = ?";
    $types .= 's';
    $params[] = $searchBlood;
  }

  if (!empty($searchLoc)) {
    $sql   .= " AND location LIKE ?";
    $types .= 's';
    $params[] = '%' . $searchLoc . '%';
  }

  $sql .= " ORDER BY name ASC";

  // Prepare and execute the statement
  $stmt = $conn->prepare($sql);

  if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
  }

  $stmt->execute();
  $result = $stmt->get_result();

  // Fetch all matching donors
  while ($row = $result->fetch_assoc()) {
    $donors[] = $row;
  }

  $stmt->close();
  $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Search for blood donors by blood group and location on BloodConnect.">
  <title>Search Donors | BloodConnect</title>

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
          <li class="nav-item"><a class="nav-link" href="register.php">Register Donor</a></li>
          <li class="nav-item"><a class="nav-link active" href="search.php">Search Donor</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#contact-section">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ==================== PAGE HEADER ==================== -->
  <section class="page-header">
    <div class="container text-center">
      <h1>Find a <span class="text-gradient">Blood Donor</span></h1>
      <p class="mt-2">Search by blood group and location to find donors near you.</p>
    </div>
  </section>

  <!-- ==================== SEARCH FORM ==================== -->
  <section class="section-padding">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">

          <!-- JavaScript Error Container -->
          <div id="search-errors" style="display:none;" class="mb-4"></div>

          <!-- Search Form -->
          <div class="form-container mb-5 animate-in">
            <h4 class="mb-4"><i class="bi bi-search-heart me-2" style="color:var(--primary-light);"></i>Search Donors</h4>

            <form action="search.php" method="GET" onsubmit="return validateSearchForm()" id="searchForm">
              <div class="row">
                <!-- Blood Group Filter -->
                <div class="col-md-5 mb-3">
                  <label for="search_blood" class="form-label">Blood Group</label>
                  <select class="form-select" id="search_blood" name="blood_group">
                    <option value="">-- Any Blood Group --</option>
                    <option value="A+"  <?php if($searchBlood==='A+')  echo 'selected'; ?>>A+</option>
                    <option value="A-"  <?php if($searchBlood==='A-')  echo 'selected'; ?>>A-</option>
                    <option value="B+"  <?php if($searchBlood==='B+')  echo 'selected'; ?>>B+</option>
                    <option value="B-"  <?php if($searchBlood==='B-')  echo 'selected'; ?>>B-</option>
                    <option value="AB+" <?php if($searchBlood==='AB+') echo 'selected'; ?>>AB+</option>
                    <option value="AB-" <?php if($searchBlood==='AB-') echo 'selected'; ?>>AB-</option>
                    <option value="O+"  <?php if($searchBlood==='O+')  echo 'selected'; ?>>O+</option>
                    <option value="O-"  <?php if($searchBlood==='O-')  echo 'selected'; ?>>O-</option>
                  </select>
                </div>
                <!-- Location Filter -->
                <div class="col-md-5 mb-3">
                  <label for="search_location" class="form-label">Location</label>
                  <input type="text" class="form-control" id="search_location" name="location"
                         placeholder="Enter city or area"
                         value="<?php echo htmlspecialchars($searchLoc); ?>">
                </div>
                <!-- Search Button -->
                <div class="col-md-2 mb-3 d-flex align-items-end">
                  <button type="submit" class="btn btn-primary-custom w-100" id="search-btn">
                    <span><i class="bi bi-search"></i></span>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <!-- ==================== SEARCH RESULTS ==================== -->
          <?php if ($searched): ?>
            <div class="mb-4">
              <h5 class="mb-1">
                <i class="bi bi-people-fill me-2" style="color:var(--primary-light);"></i>
                Search Results
                <span style="color:var(--text-muted);font-size:0.85rem;font-weight:400;">
                  (<?php echo count($donors); ?> donor<?php echo count($donors) !== 1 ? 's' : ''; ?> found)
                </span>
              </h5>
            </div>

            <?php if (count($donors) > 0): ?>
              <div class="row g-4">
                <?php foreach ($donors as $index => $donor): ?>
                  <div class="col-md-6 animate-in" style="animation-delay:<?php echo $index * 0.1; ?>s;">
                    <div class="donor-card">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                          <div class="donor-name"><?php echo htmlspecialchars($donor['name']); ?></div>
                          <div class="donor-detail">
                            <i class="bi bi-person-fill"></i>
                            <?php echo htmlspecialchars($donor['gender']); ?>, <?php echo $donor['age']; ?> years
                          </div>
                        </div>
                        <div class="blood-badge" style="width:45px;height:45px;font-size:0.8rem;">
                          <?php echo htmlspecialchars($donor['blood_group']); ?>
                        </div>
                      </div>
                      <div class="donor-detail">
                        <i class="bi bi-geo-alt-fill"></i>
                        <?php echo htmlspecialchars($donor['location']); ?>
                      </div>
                      <div class="donor-detail">
                        <i class="bi bi-telephone-fill"></i>
                        <?php echo htmlspecialchars($donor['phone']); ?>
                      </div>
                      <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-contact"
                          onclick="showContactModal(
                            '<?php echo addslashes($donor['name']); ?>',
                            '<?php echo addslashes($donor['phone']); ?>',
                            '<?php echo addslashes($donor['email']); ?>',
                            '<?php echo addslashes($donor['blood_group']); ?>'
                          )">
                          <i class="bi bi-person-lines-fill me-1"></i>Contact Donor
                        </button>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <!-- No results found -->
              <div class="no-results animate-in">
                <i class="bi bi-emoji-frown d-block"></i>
                <h5 class="mt-3">No Donors Found</h5>
                <p>Try changing your search criteria or check back later.</p>
                <a href="search.php" class="btn btn-outline-custom mt-3">
                  <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Search
                </a>
              </div>
            <?php endif; ?>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================== CONTACT MODAL ==================== -->
  <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contactModalLabel">
            <i class="bi bi-person-lines-fill me-2" style="color:var(--primary-light);"></i>Contact Donor
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="text-center mb-3">
            <div class="blood-badge mx-auto mb-2" id="modal-donor-blood">A+</div>
            <h5 id="modal-donor-name" class="mt-2">Donor Name</h5>
          </div>
          <div class="d-flex flex-column gap-3">
            <div class="d-flex align-items-center gap-3 p-3" style="background:var(--surface);border-radius:var(--radius-sm);">
              <i class="bi bi-telephone-fill" style="font-size:1.2rem;color:var(--primary-light);"></i>
              <div>
                <small style="color:var(--text-muted);">Phone</small><br>
                <a id="modal-donor-phone" href="#" style="color:var(--text-primary);font-weight:600;">-</a>
              </div>
            </div>
            <div class="d-flex align-items-center gap-3 p-3" style="background:var(--surface);border-radius:var(--radius-sm);">
              <i class="bi bi-envelope-fill" style="font-size:1.2rem;color:var(--primary-light);"></i>
              <div>
                <small style="color:var(--text-muted);">Email</small><br>
                <a id="modal-donor-email" href="#" style="color:var(--text-primary);font-weight:600;">-</a>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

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
