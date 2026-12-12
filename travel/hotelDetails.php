<?php
session_start();
if(!isset($_SESSION["username"])) {
  header("Location: blocked.php");
  $_SESSION['url'] = $_SERVER['REQUEST_URI'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Details | Tourism Management</title>

  <!-- Bootstrap 5 & Font Awesome 6 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500&family=Raleway:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background: linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)),
                  url('images/hotel_bg.jpg') center/cover no-repeat fixed;
      color: #fff;
      min-height: 100vh;
    }

    .hotel-container {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0,0,0,0.4);
      padding: 40px;
      margin-top: 120px;
      margin-bottom: 80px;
    }

    .hotel-image img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      border-radius: 15px;
    }

    .hotel-name {
      font-family: 'Oswald', sans-serif;
      font-size: 2rem;
      color: #ffd700;
      margin-top: 10px;
    }

    .location {
      font-size: 1.1rem;
      color: #ccc;
    }

    .rating-box {
      background: rgba(255,255,255,0.15);
      border-radius: 12px;
      padding: 15px;
      text-align: center;
      margin-top: 20px;
    }

    .rating-number {
      font-size: 2rem;
      font-weight: bold;
      color: #ffd700;
    }

    .rating-text {
      color: #fff;
      font-size: 1rem;
    }

    .stars i {
      color: #ffd700;
      margin-right: 3px;
      font-size: 1.1rem;
    }

    .amenities {
      margin-top: 25px;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .amenities i {
      background: rgba(255,255,255,0.1);
      padding: 15px;
      border-radius: 10px;
      font-size: 1.3rem;
      color: #ffd700;
      transition: 0.3s;
    }

    .amenities i:hover {
      transform: scale(1.15);
      background: rgba(255,255,255,0.2);
    }

    .check-times {
      margin-top: 25px;
      text-align: center;
      display: flex;
      justify-content: space-around;
      color: #fff;
    }

    .time-box {
      background: rgba(255,255,255,0.1);
      border-radius: 10px;
      padding: 10px 20px;
    }

    .time-label {
      color: #ffd700;
      font-weight: 600;
    }

    .price {
      font-size: 1.8rem;
      color: #fff;
      font-weight: bold;
      margin-top: 25px;
    }

    .price-note {
      font-size: 0.9rem;
      color: #ccc;
    }

    .book-btn {
      background-color: #ffd700;
      color: #000;
      font-weight: 600;
      border: none;
      border-radius: 30px;
      padding: 12px 35px;
      margin-top: 25px;
      transition: 0.3s;
    }

    .book-btn:hover {
      background-color: #ffc107;
      transform: scale(1.05);
    }

    .hotel-desc {
      margin-top: 40px;
      font-size: 1rem;
      line-height: 1.7;
      color: #ddd;
    }
  </style>
</head>

<body>
  <?php include("common/headerLoggedIn.php"); ?>

  <?php
    $hotelID = $_GET["hotelId"];
    $conn = new mysqli("localhost", "root", "", "projectmeteor");
    if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
    $sql = "SELECT * FROM hotels WHERE hotelID='$hotelID'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
  ?>

  <div class="container hotel-container">
    <div class="row g-4 align-items-start">

      <!-- Left Image -->
      <div class="col-md-7 hotel-image">
        <img src="<?php echo $row["mainImage"]; ?>" alt="<?php echo htmlspecialchars($row["hotelName"]); ?>">
      </div>

      <!-- Right Details -->
      <div class="col-md-5">
        <div class="hotel-name text-center"><?php echo $row["hotelName"]; ?></div>
        <div class="location text-center mb-3">
          <i class="fa-solid fa-location-dot me-1 text-warning"></i>
          <?php echo $row["locality"].', '.$row["city"]; ?>
        </div>

        <div class="rating-box">
          <div class="rating-number"><?php echo $row["rating"]; ?></div>
          <div class="rating-text">
            <?php
              $rating = $row["rating"];
              if($rating >= 4) echo "Excellent";
              elseif($rating >= 3) echo "Average";
              else echo "Below Average";
            ?>
          </div>
          <div class="stars mt-2">
            <?php for($i=0; $i<$row["stars"]; $i++) echo '<i class="fa fa-star"></i>'; ?>
          </div>
        </div>

        <!-- Amenities -->
        <div class="amenities mt-3">
          <?php if($row["wifi"]=="Yes") echo '<i class="fa-solid fa-wifi" title="Wi-Fi"></i>'; ?>
          <?php if($row["swimmingPool"]=="Yes") echo '<i class="fa-solid fa-person-swimming" title="Swimming Pool"></i>'; ?>
          <?php if($row["parking"]=="Yes") echo '<i class="fa-solid fa-car" title="Parking"></i>'; ?>
          <?php if($row["restaurant"]=="Yes") echo '<i class="fa-solid fa-utensils" title="Restaurant"></i>'; ?>
          <?php if($row["laundry"]=="Yes") echo '<i class="fa-solid fa-shirt" title="Laundry"></i>'; ?>
          <?php if($row["cafe"]=="Yes") echo '<i class="fa-solid fa-mug-hot" title="Cafe"></i>'; ?>
        </div>

        <!-- Check-in/out -->
        <div class="check-times mt-4">
          <div class="time-box">
            <div class="time-label">Check-In</div>
            <div><?php echo $row["checkIn"]; ?></div>
          </div>
          <div class="time-box">
            <div class="time-label">Check-Out</div>
            <div><?php echo $row["checkOut"]; ?></div>
          </div>
        </div>

        <div class="text-center">
          <div class="price">₹<?php echo $row["price"]; ?></div>
          <div class="price-note">per room per night</div>

          <form action="booking.php" method="POST">
            <input type="hidden" name="modeHidden" value="hotel">
            <input type="hidden" name="hotelIDHidden" value="<?php echo $hotelID; ?>">
            <button type="submit" class="book-btn">Book Now <i class="fa-solid fa-arrow-right ms-2"></i></button>
          </form>
        </div>
      </div>
    </div>

    <!-- Description -->
    <div class="hotel-desc mt-5">
      <h4 class="text-warning mb-3">About the Hotel</h4>
      <?php echo $row["hotelDesc"]; ?>
    </div>
  </div>

  <?php include("common/footer.php"); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
