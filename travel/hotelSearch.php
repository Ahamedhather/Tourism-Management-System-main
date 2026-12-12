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
  <title>Hotel Search | Tourism Management</title>

  <!-- Bootstrap 5 + Font Awesome 6 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500&family=Raleway:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background: linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)),
                  url('images/hotels/hotels_bg.jpg') center/cover no-repeat fixed;
      color: #fff;
      min-height: 100vh;
      overflow-x: hidden;
    }
    .query {
      font-family: 'Oswald', sans-serif;
      font-size: 2.3rem;
      text-align: center;
      color: #ffd700;
      margin-top: 130px;
    }
    .noOfHotels {
      text-align: center;
      color: #ccc;
      font-size: 1.1rem;
      margin-bottom: 50px;
    }

    /* Card layout */
    .hotel-card {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      overflow: hidden;
      margin-bottom: 40px;
      transition: 0.3s;
      box-shadow: 0 0 20px rgba(0,0,0,0.4);
    }
    .hotel-card:hover {
      transform: translateY(-5px);
      background: rgba(255,255,255,0.15);
    }
    .hotel-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-bottom: 1px solid rgba(255,255,255,0.15);
    }
    .hotel-info {
      padding: 20px;
    }
    .hotel-name {
      font-size: 1.4rem;
      font-family: 'Oswald', sans-serif;
      color: #ffd700;
      margin-bottom: 5px;
    }
    .stars i {
      color: #ffd700;
      margin-right: 2px;
    }
    .price {
      font-size: 1.2rem;
      color: #fff;
      font-weight: 600;
      margin-top: 10px;
    }
    .price small {
      color: #ccc;
      font-weight: normal;
    }
    .btn-details {
      background-color: #ffd700;
      color: #000;
      border: none;
      border-radius: 30px;
      font-weight: 600;
      padding: 8px 25px;
      transition: 0.3s;
      margin-top: 15px;
    }
    .btn-details:hover {
      background-color: #ffc107;
      transform: scale(1.05);
    }
    .noHotels {
      text-align: center;
      font-size: 1.3rem;
      color: #ccc;
      margin-top: 100px;
    }
    footer {
      background: rgba(0,0,0,0.8);
      color: #ccc;
      text-align: center;
      padding: 30px 0;
      margin-top: 80px;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <?php include("common/headerLoggedIn.php"); ?>

  <?php
    $city = $_GET["city"];
    $checkIn = $_GET["checkIn"];
    $checkOut = $_GET["checkOut"];
    $noOfRooms = $_GET["rooms"];

    if ($noOfRooms=="1") { $room1=$_GET["room1"]; }
    elseif ($noOfRooms=="2") { $room1=$_GET["room1"]; $room2=$_GET["room2"]; }
    elseif ($noOfRooms=="3") { $room1=$_GET["room1"]; $room2=$_GET["room2"]; $room3=$_GET["room3"]; }
    elseif ($noOfRooms=="4") { $room1=$_GET["room1"]; $room2=$_GET["room2"]; $room3=$_GET["room3"]; $room4=$_GET["room4"]; }

    $_SESSION["city"]=$city;
    $_SESSION["checkIn"]=$checkIn;
    $_SESSION["checkOut"]=$checkOut;
    $_SESSION["noOfRooms"]=$noOfRooms;

    $totalGuests = 0;
    for($i=1; $i<=$noOfRooms; $i++) {
      $_SESSION["room".$i] = ${"room".$i};
      $totalGuests += (int)${"room".$i};
    }
    $_SESSION["noOfGuests"] = $totalGuests;
  ?>

  <div class="container">
    <div class="query">Hotels in <?php echo htmlspecialchars($city); ?></div>

    <?php
      $conn = new mysqli("localhost", "root", "", "projectmeteor");
      if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

      $sql = "SELECT * FROM hotels WHERE city='$city'";
      $result = $conn->query($sql);
      $rowcount = mysqli_num_rows(mysqli_query($conn, $sql));

      if ($result->num_rows > 0) {
        echo "<div class='noOfHotels'>$rowcount hotels found</div>";
        echo "<div class='row'>";
        while ($row = $result->fetch_assoc()) {
    ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="hotel-card">
              <img src="<?php echo htmlspecialchars($row['mainImage']); ?>" alt="<?php echo htmlspecialchars($row['hotelName']); ?>">
              <div class="hotel-info text-center">
                <div class="hotel-name"><?php echo htmlspecialchars($row["hotelName"]); ?></div>
                <div class="stars">
                  <?php for($i=0; $i<$row["stars"]; $i++) echo '<i class="fa fa-star"></i>'; ?>
                </div>
                <div class="price">₹<?php echo $row["price"]; ?> <small>/ night</small></div>
                <a href="hotelDetails.php?hotelId=<?php echo $row["hotelID"]; ?>">
                  <button class="btn-details">View Details</button>
                </a>
              </div>
            </div>
          </div>
    <?php
        }
        echo "</div>";
      } else {
        echo "<div class='noHotels'><i class='fa-solid fa-circle-exclamation me-2'></i>No hotels found.</div>";
      }
      $conn->close();
    ?>
  </div>

  <footer>
    <p>© <?php echo date('Y'); ?> Tourism Management | All rights reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
