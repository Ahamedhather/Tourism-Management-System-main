<?php
session_start();
if(!isset($_SESSION["username"])) {
  header("Location: blockedBooking.php");
  $_SESSION['url'] = $_SERVER['REQUEST_URI'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Hotels | Tourism Management</title>

  <!-- Bootstrap 5 + Font Awesome 6 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500&family=Raleway:wght@400;500&display=swap" rel="stylesheet">

  <!-- Datepicker -->
  <link href="css/bootstrap-datetimepicker.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                  url('images/hotels/hotels_bg.jpg') center/cover no-repeat fixed;
      color: #fff;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Header */
    .header {
      background: rgba(0,0,0,0.4);
      backdrop-filter: blur(8px);
      padding: 20px 0;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .menu ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: inline-flex;
      gap: 30px;
    }

    .menu li {
      display: inline-block;
      color: #fff;
      font-weight: 500;
      cursor: pointer;
      transition: 0.3s;
    }

    .menu li:hover, .menu .selected {
      color: #ffd700;
      transform: translateY(-2px);
    }

    /* Search Section */
    .search {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 40px;
      margin: 40px auto;
      max-width: 1100px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }

    .search label {
      font-weight: 600;
      color: #ffd700;
    }

    .inputDate, .form-control, .selectpicker {
      background: rgba(255,255,255,0.85);
      border: none;
      border-radius: 6px;
      padding: 10px;
      color: #000;
      font-weight: 500;
    }

    .button, .btn-search {
      background-color: #ffd700;
      color: #000;
      font-weight: 600;
      border: none;
      border-radius: 30px;
      padding: 12px 30px;
      transition: 0.3s;
    }

    .button:hover, .btn-search:hover {
      background-color: #ffc107;
      transform: scale(1.05);
    }

    /* Popular Cities */
    .popularHotels {
      padding: 60px 0;
      background: rgba(255,255,255,0.05);
    }

    .popularHotels .heading {
      font-family: 'Oswald', sans-serif;
      font-size: 2rem;
      color: #ffd700;
      text-align: center;
      margin-bottom: 40px;
    }

    .listItem {
      background: rgba(255,255,255,0.08);
      border-radius: 12px;
      overflow: hidden;
      transition: 0.3s;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      margin-bottom: 30px;
    }

    .listItem:hover {
      transform: translateY(-5px);
      background: rgba(255,255,255,0.15);
    }

    .imageContainer img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-bottom: 2px solid rgba(255,255,255,0.2);
    }

    .headings {
      font-size: 1.5rem;
      color: #ffd700;
      text-align: center;
      margin-top: 10px;
      font-family: 'Oswald', sans-serif;
    }

    .info {
      color: #ddd;
      font-size: 1rem;
      text-align: center;
      padding-bottom: 8px;
    }

    /* Footer */
    .footer {
      background: rgba(0,0,0,0.8);
      padding: 40px 0;
      color: #ccc;
      text-align: center;
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    .footerHeading {
      color: #ffd700;
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .footerText {
      margin-bottom: 5px;
    }

    .socialLinks div {
      margin-bottom: 6px;
      transition: 0.3s;
    }

    .socialLinks div:hover {
      color: #ffd700;
    }

    .copyright {
      margin-top: 15px;
      color: #aaa;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <div class="container-fluid">

    <!-- HEADER SECTION -->
    <div class="header text-center">
      <?php include("common/headerTransparentLoggedIn.php"); ?>
      <div class="menu mt-3">
        <ul>
          <li class="selected">Hotels</li>
          <a href="flights.php"><li>Flights</li></a>
          <a href="trains.php"><li>Trains</li></a>
        </ul>
      </div>
    </div>

    <!-- HOTEL SEARCH SECTION -->
    <div class="search" id="searchHotel">
      <div class="content">
        <form action="hotelSearch.php" method="GET" class="row g-4">
          <div class="col-md-3">
            <label for="city">City</label>
            <select id="city" class="form-control" name="city" required>
              <option value="" disabled selected>Select City</option>
              <option>New Delhi</option>
              <option>Mumbai</option>
              <option>Kolkata</option>
              <option>Bangalore</option>
              <option>Chennai</option>
              <option>Pune</option>
              <option>Kerala</option>
              <option>Guwahati</option>
              <option>Manali</option>
              <option>Shillong</option>
            </select>
          </div>

          <div class="col-md-3">
            <label for="datetime5">Check-in</label>
            <input type="date" id="datetime5" class="form-control" name="checkIn" required>
          </div>

          <div class="col-md-3">
            <label for="datetime6">Check-out</label>
            <input type="date" id="datetime6" class="form-control" name="checkOut" required>
          </div>

          <div class="col-md-3">
            <label for="rooms">No. of Rooms</label>
            <select id="rooms" class="form-control" name="rooms" required>
              <option value="" disabled selected>Select Rooms</option>
              <option>1</option><option>2</option><option>3</option><option>4</option>
            </select>
          </div>

          <div class="col-md-12 text-center mt-3">
            <button type="submit" class="btn-search">Search Hotels <i class="fa-solid fa-magnifying-glass ms-2"></i></button>
          </div>
        </form>
      </div>
    </div>

    <!-- POPULAR CITIES -->
    <section class="popularHotels">
      <div class="heading">Popular Cities</div>
      <div class="container">
        <div class="row g-4">
          <div class="col-md-4">
            <div class="listItem">
              <div class="imageContainer"><img src="images/hotels/cities/NewDelhi/piccadily.jpg" alt="New Delhi"></div>
              <div class="headings">New Delhi</div>
              <div class="info">3-star hotels from ₹2000</div>
              <div class="info">5-star hotels from ₹6500</div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="listItem">
              <div class="imageContainer"><img src="images/hotels/cities/Mumbai/JWMarriott.jpg" alt="Mumbai"></div>
              <div class="headings">Mumbai</div>
              <div class="info">3-star hotels from ₹3900</div>
              <div class="info">5-star hotels from ₹9700</div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="listItem">
              <div class="imageContainer"><img src="images/hotels/cities/Kolkata/HyattRegency.jpg" alt="Kolkata"></div>
              <div class="headings">Kolkata</div>
              <div class="info">3-star hotels from ₹3000</div>
              <div class="info">5-star hotels from ₹7750</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <div class="footer">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <div class="footerHeading">Contact Us</div>
            <div class="footerText">CUSAT, Cochin, Kerala, India</div>
            <div class="footerText">E-mail: queries@tourism_management.com</div>
          </div>

          <div class="col-md-4"></div>

          <div class="col-md-4">
            <div class="footerHeading">Social Links</div>
            <div class="socialLinks">
              <div><i class="fa-brands fa-facebook-f me-2"></i> facebook.com/tourism_management</div>
              <div><i class="fa-brands fa-google-plus-g me-2"></i> plus.google.com/tourism_management</div>
              <div><i class="fa-brands fa-twitter me-2"></i> twitter.com/tourism_management</div>
              <div><i class="fa-brands fa-linkedin-in me-2"></i> linkedin.com/tourism_management</div>
            </div>
          </div>

          <div class="col-12 mt-4">
            <div class="copyright">© 2025 Tourism Management. All Rights Reserved.</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
