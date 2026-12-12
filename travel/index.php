<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home | Tourism Management</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome 6 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400&family=Raleway:wght@300;500&display=swap" rel="stylesheet">

  <!-- AOS Animation -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background-color: #f9f9f9;
    }
    /* Header */
    .header {
      background: rgba(0,0,0,0.6);
      padding: 10px 0;
      position: absolute;
      width: 100%;
      z-index: 10;
    }

    /* Carousel */
    .carousel-item img {
      height: 90vh;
      object-fit: cover;
      filter: brightness(80%);
    }

    /* Booking Section */
    .booking-section {
      text-align: center;
      padding: 80px 0;
      background: white;
    }
    .booking-card {
      transition: all 0.4s ease;
      border-radius: 12px;
      background: #fff;
      padding: 30px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .booking-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .booking-card i {
      font-size: 48px;
      color: #007bff;
      margin-bottom: 15px;
    }

    /* Popular Destinations */
    .destination {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.4s;
    }
    .destination:hover {
      transform: scale(1.05);
    }
    .destination img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    /* Footer */
    footer {
      background-color: #222;
      color: #fff;
      padding: 40px 0;
    }
    footer a {
      color: #ccc;
      text-decoration: none;
    }
    footer a:hover {
      color: #fff;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <header class="header">
    <div class="container">
      <?php
        if(!isset($_SESSION["username"])) {
          include("common/headerTransparentLoggedOut.php");
        } else {
          include("common/headerTransparentLoggedIn.php");
        }
      ?>
    </div>
  </header>

  <!-- Carousel -->
  <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="images/carousel/image1.jpg" class="d-block w-90" alt="...">
      </div>
      <div class="carousel-item">
        <img src="images/carousel/image2.jpg" class="d-block w-90" alt="...">
      </div>
      <div class="carousel-item">
        <img src="images/carousel/image3.jpg" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Booking Options -->
  <section class="booking-section">
    <div class="container">
      <h2 class="mb-5" data-aos="fade-up">What would you like to book today?</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in">
          <a href="hotels.php" class="text-decoration-none text-dark">
            <div class="booking-card">
              <i class="fa-solid fa-hotel"></i>
              <h4>Hotels</h4>
            </div>
          </a>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
          <a href="flights.php" class="text-decoration-none text-dark">
            <div class="booking-card">
              <i class="fa-solid fa-plane-departure"></i>
              <h4>Flights</h4>
            </div>
          </a>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <a href="trains.php" class="text-decoration-none text-dark">
            <div class="booking-card">
              <i class="fa-solid fa-train"></i>
              <h4>Trains</h4>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Popular Destinations -->
  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-5" data-aos="fade-up">Popular Destinations</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="fade-right">
          <div class="destination">
            <img src="images/popularDestinations/imageAndaman.jpg" alt="Andaman">
            <div class="p-3 text-center">Andaman and Nicobar</div>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up">
          <div class="destination">
            <img src="images/popularDestinations/imageJaisalmer.jpg" alt="Rajasthan">
            <div class="p-3 text-center">Rajasthan</div>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-left">
          <div class="destination">
            <img src="images/popularDestinations/imageKashmir.jpg" alt="Kashmir">
            <div class="p-3 text-center">Jammu and Kashmir</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-4">
          <h5>Contact Us</h5>
          <p>CUSAT, Cochin<br>Kerala, India</p>
          <p>Email: <a href="mailto:queries@tourism_management.com">queries@tourism_management.com</a></p>
        </div>
        <div class="col-md-4 mb-4">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="hotels.php">Hotels</a></li>
            <li><a href="flights.php">Flights</a></li>
            <li><a href="trains.php">Trains</a></li>
          </ul>
        </div>
        <div class="col-md-4 mb-4">
          <h5>Follow Us</h5>
          <p>
            <a href="#"><i class="fab fa-facebook-f me-2"></i></a>
            <a href="#"><i class="fab fa-twitter me-2"></i></a>
            <a href="#"><i class="fab fa-linkedin me-2"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </p>
        </div>
      </div>
      <div class="text-center mt-4">
        <small>&copy; 2025 Tourism Management. All Rights Reserved.</small>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
  </script>

</body>
</html>
