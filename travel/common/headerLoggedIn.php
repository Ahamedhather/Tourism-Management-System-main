<!-- HEADER SECTION START -->
<header class="main-header py-3 shadow-sm fixed-top">
  <div class="container d-flex flex-wrap align-items-center justify-content-between">
    
    <!-- Logo -->
    <a href="index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-decoration-none text-light">
      <i class="fa-solid fa-earth-americas me-2 fs-3 text-warning"></i>
      <span class="fs-4 fw-bold text-warning">Tourism</span>
    </a>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a href="index.php" class="nav-link px-3">Home</a></li>
          <li class="nav-item"><a href="aboutUs.php" class="nav-link px-3">About Us</a></li>
          <li class="nav-item"><a href="userDashboardProfile.php" class="nav-link px-3">Dashboard</a></li>
          <li class="nav-item"><a href="logout.php" class="nav-link px-3">Logout</a></li>
          <li class="nav-item"><a href="contactUs.php" class="nav-link px-3">Contact Us</a></li>
        </ul>
      </div>
    </nav>

  </div>
</header>

<!-- HEADER STYLES -->
<style>
  .main-header {
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(8px);
    z-index: 1000;
  }

  .navbar-nav .nav-link {
    color: #fff;
    font-weight: 500;
    position: relative;
    transition: color 0.3s;
  }

  .navbar-nav .nav-link:hover {
    color: #ffd700;
  }

  .navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 0;
    left: 50%;
    background-color: #ffd700;
    transition: all 0.3s ease-in-out;
    transform: translateX(-50%);
  }

  .navbar-nav .nav-link:hover::after {
    width: 60%;
  }
</style>

<!-- Bootstrap JS (if not already included) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
