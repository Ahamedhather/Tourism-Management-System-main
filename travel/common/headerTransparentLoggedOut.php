<!-- ====== HEADER SECTION START ====== -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<header class="header fixed-top shadow-sm">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">

      <!-- Logo -->
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <i class="fa-solid fa-globe text-warning fs-3 me-2"></i>
        <span class="fw-bold fs-4 text-white">Tourism Management</span>
      </a>

      <!-- Mobile Toggle -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu -->
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav text-center">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="aboutUs.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="contactUs.php">Contact Us</a></li>
        </ul>
      </div>

    </div>
  </nav>
</header>

<style>
  /* ===== Header Style ===== */
  .header {
    transition: background 0.4s ease, padding 0.3s ease;
    backdrop-filter: blur(8px);
  }

  .navbar-brand span {
    font-family: 'Oswald', sans-serif;
    letter-spacing: 0.5px;
  }

  .nav-link {
    color: #f8f9fa !important;
    font-weight: 500;
    margin: 0 10px;
    transition: color 0.3s ease, transform 0.3s ease;
  }

  .nav-link:hover {
    color: #ffd700 !important;
    transform: translateY(-2px);
  }

  /* Scroll effect */
  .header.scrolled {
    background: rgba(13, 110, 253, 0.95) !important;
  }

  /* Mobile menu */
  @media (max-width: 991px) {
    .navbar-nav .nav-link {
      margin: 10px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Change header background on scroll
  window.addEventListener("scroll", () => {
    const header = document.querySelector(".header");
    header.classList.toggle("scrolled", window.scrollY > 50);
  });
</script>
<!-- ====== HEADER SECTION END ====== -->
