<!-- ====== HEADER SECTION START ====== -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<header class="header bg-dark text-white fixed-top shadow-sm">
  <div class="container-fluid px-4">
    <div class="row align-items-center">

      <!-- Logo / Brand -->
      <div class="col-md-4 d-flex align-items-center">
        <h3 class="m-0 fw-bold">
          <a href="index.php" class="text-white text-decoration-none">
            <i class="fa-solid fa-globe me-2 text-warning"></i>Tourism Management
          </a>
        </h3>
      </div>

      <!-- Navigation Menu -->
      <div class="col-md-8">
        <nav class="navbar navbar-expand-md navbar-dark p-0">
          <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse justify-content-end" id="mainMenu">
            <ul class="navbar-nav">
              <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
              <li class="nav-item"><a class="nav-link px-3" href="aboutUs.php">About Us</a></li>
              <li class="nav-item"><a class="nav-link px-3" href="userDashboardProfile.php">Dashboard</a></li>
              <li class="nav-item"><a class="nav-link px-3" href="contactUs.php">Contact Us</a></li>
              <li class="nav-item"><a class="nav-link px-3 text-danger fw-semibold" href="logout.php">Logout</a></li>
            </ul>
          </div>
        </nav>
      </div>

    </div>
  </div>
</header>

<style>
  /* ===== Header Style ===== */
  .header {
    transition: background 0.4s ease, padding 0.3s ease;
    backdrop-filter: blur(6px);
  }

  .header.scrolled {
    background: rgba(13, 110, 253, 0.9) !important;
    padding: 8px 0;
  }

  .navbar-brand {
    font-weight: 600;
    color: #fff !important;
    font-size: 1.5rem;
  }

  .nav-link {
    font-weight: 500;
    color: #f8f9fa !important;
    transition: color 0.3s ease;
  }

  .nav-link:hover {
    color: #ffd700 !important;
  }

  .navbar-toggler {
    border: none;
  }

  .navbar-toggler:focus {
    box-shadow: none;
  }

  /* Small screen fix */
  @media (max-width: 768px) {
    header {
      background: rgba(0, 0, 0, 0.9);
    }
    .nav-link {
      padding: 10px 0;
    }
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Change header color when scrolling
  window.addEventListener("scroll", () => {
    const header = document.querySelector(".header");
    header.classList.toggle("scrolled", window.scrollY > 50);
  });
</script>
<!-- ====== HEADER SECTION END ====== -->
