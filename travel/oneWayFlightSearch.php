<?php 
session_start();
if(!isset($_SESSION["username"])) {
    header("Location:blocked.php");
    $_SESSION['url'] = $_SERVER['REQUEST_URI']; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Flight Search | Tourism Management</title>

  <!-- Bootstrap 5 & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500&family=Raleway:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background: linear-gradient(135deg, #0a0a0a, #1e1e1e);
      color: #fff;
      overflow-x: hidden;
    }

    header {
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(10px);
      padding: 1rem 0;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
    }

    .query {
      font-size: 1.5rem;
      text-align: center;
      color: #ffd700;
      font-weight: 600;
      margin: 3rem 0 1.5rem;
    }

    .noOfFlights {
      text-align: center;
      font-size: 1.1rem;
      margin-bottom: 1rem;
      color: #ccc;
    }

    .flight-card {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 1.5rem;
      margin: 1rem 0;
      transition: 0.3s;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }

    .flight-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 25px rgba(255,215,0,0.2);
    }

    .flight-header {
      background: rgba(255,255,255,0.1);
      border-radius: 10px;
      padding: 0.8rem;
      margin-bottom: 1rem;
      text-align: center;
      color: #ffd700;
      font-weight: 600;
      display: flex;
      justify-content: space-around;
    }

    .flight-info {
      text-align: center;
      padding: 0.5rem;
    }

    .operator-logo img {
      width: 60px;
      height: 60px;
      border-radius: 10px;
    }

    .values {
      font-size: 1.1rem;
      font-weight: 600;
      color: #fff;
    }

    .subtext {
      font-size: 0.9rem;
      color: #aaa;
    }

    .availabilityGreen {
      color: #00ff88;
      font-weight: bold;
    }

    .availabilityRed {
      color: #ff5555;
      font-weight: bold;
    }

    .availabilityBookingButton {
      background-color: #ffd700;
      color: #000;
      font-weight: 600;
      border: none;
      border-radius: 25px;
      padding: 8px 18px;
      transition: 0.3s;
    }

    .availabilityBookingButton:hover {
      background-color: #ffcd38;
      transform: scale(1.05);
    }

    footer {
      background: rgba(0,0,0,0.85);
      padding: 3rem 1rem;
      color: #ccc;
      margin-top: 4rem;
    }

    .footer-heading {
      color: #ffd700;
      font-family: 'Oswald', sans-serif;
      font-size: 1.3rem;
      margin-bottom: 1rem;
    }

    .copyright {
      border-top: 1px solid rgba(255,255,255,0.2);
      margin-top: 2rem;
      padding-top: 1rem;
      font-size: 0.9rem;
      color: #aaa;
      text-align: center;
    }

    a { color: inherit; text-decoration: none; }
  </style>
</head>
<body>

  <?php include("common/headerLoggedIn.php"); ?>

  <div class="container">
    <?php
      $type=$_POST["flightType"];
      $class=$_POST["flightClass"];
      $origin=$_POST["origin"];
      $destination=$_POST["destination"];
      $depart=$_POST["depart"];
      if($type=="Return Trip") $return=$_POST["return"];
      $adults=$_POST["adults"];
      $children=$_POST["children"];
      $noOfPassengers=(int)$adults+(int)$children;
      $className = ($class=="Economy Class") ? "Economy" : "Business";

      echo "<div class='query'>$type $className Flights from $origin to $destination</div>";

      $conn = new mysqli("localhost", "root", "", "projectmeteor");
      if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
      $sql = "SELECT * FROM flights WHERE origin='$origin' AND destination='$destination' AND class='$className' ORDER BY seats_available DESC";
      $result = $conn->query($sql);
      $rowcount = mysqli_num_rows(mysqli_query($conn,$sql));

      if ($result->num_rows > 0) {
          echo "<div class='noOfFlights'>$rowcount flights found.</div>";
      } else {
          echo "<div class='noOfFlights text-danger'>No flights found.</div>";
      }

      if ($result->num_rows > 0):
    ?>

    <div class="flight-header">
      <div>Operator</div>
      <div>Departs</div>
      <div>Arrives</div>
      <div>Fare</div>
      <div>Type</div>
      <div>Seats</div>
    </div>

    <?php while($row = $result->fetch_assoc()): ?>
    <div class="flight-card">
      <form action="booking.php" method="POST" class="row align-items-center">

        <!-- Operator -->
        <div class="col-md-2 text-center">
          <div class="operator-logo">
            <?php if($row["operator"]=="IndiGo"): ?>
              <img src="images/flights/operatorLogos/indigo.jpg" alt="IndiGo">
            <?php elseif($row["operator"]=="AirIndia"): ?>
              <img src="images/flights/operatorLogos/airindia.jpg" alt="Air India">
            <?php elseif($row["operator"]=="Vistara"): ?>
              <img src="images/flights/operatorLogos/vistara.jpg" alt="Vistara">
            <?php elseif($row["operator"]=="Jet Airways"): ?>
              <img src="images/flights/operatorLogos/jetairways.jpg" alt="Jet Airways">
            <?php elseif($row["operator"]=="Spicejet"): ?>
              <img src="images/flights/operatorLogos/spicejet.jpg" alt="SpiceJet">
            <?php elseif($row["operator"]=="GoAir"): ?>
              <img src="images/flights/operatorLogos/goair.jpg" alt="GoAir">
            <?php elseif($row["operator"]=="AirAsia"): ?>
              <img src="images/flights/operatorLogos/airasia.jpg" alt="AirAsia">
            <?php endif; ?>
          </div>
          <div class="values mt-2"><?php echo $row["operator"]; ?></div>
          <div class="subtext"><?php echo $row["flight_no"]; ?></div>
        </div>

        <!-- Departs -->
        <div class="col-md-2 text-center">
          <div class="values"><?php echo $row["departs"]; ?></div>
          <div class="subtext"><?php echo $row["origin"]; ?></div>
        </div>

        <!-- Arrives -->
        <div class="col-md-2 text-center">
          <div class="values"><?php echo $row["arrives"]; ?></div>
          <div class="subtext"><?php echo $row["destination"]; ?></div>
        </div>

        <!-- Fare -->
        <div class="col-md-2 text-center">
          <div class="values">₹<?php echo $row["fare"]; ?></div>
          <div class="subtext">incl. of GST</div>
        </div>

        <!-- Type -->
        <div class="col-md-2 text-center">
          <div class="values"><?php echo $row["refundable"]; ?></div>
          <div class="subtext"><?php echo $row["class"]; ?></div>
        </div>

        <!-- Seats -->
        <?php
          $flightNo = $row["flight_no"];
          $getSeatsAvailableSQL = "SELECT seats_available FROM flights WHERE flight_no='$flightNo'";
          $getSeatsAvailableQuery = $conn->query($getSeatsAvailableSQL);
          $SeatsAvailableGet = $getSeatsAvailableQuery ->fetch_array(MYSQLI_NUM);
          $seatsAvailable = $SeatsAvailableGet[0];
        ?>

        <div class="col-md-2 text-center">
          <?php if($seatsAvailable >= $noOfPassengers): ?>
            <div class="availabilityGreen"><?php echo $seatsAvailable; ?></div>
            <div><input type="submit" class="availabilityBookingButton mt-2" value="Book Now"></div>
          <?php else: ?>
            <div class="availabilityRed">Unavailable</div>
            <div class="subtext">Sold Out</div>
          <?php endif; ?>
        </div>

        <!-- Hidden Fields -->
        <input type="hidden" name="typeHidden" value="<?php echo $type; ?>">
        <input type="hidden" name="classHidden" value="<?php echo $class; ?>">
        <input type="hidden" name="originHidden" value="<?php echo $origin; ?>">
        <input type="hidden" name="destinationHidden" value="<?php echo $destination; ?>">
        <input type="hidden" name="departHidden" value="<?php echo $depart; ?>">
        <input type="hidden" name="returnHidden" value="<?php echo $return ?? ''; ?>">
        <input type="hidden" name="adultsHidden" value="<?php echo $adults; ?>">
        <input type="hidden" name="childrenHidden" value="<?php echo $children; ?>">
        <input type="hidden" name="flightNoOutboundHidden" value="<?php echo $row["flight_no"]; ?>">
        <input type="hidden" name="modeHidden" value="OneWayFlight">
      </form>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>

    <?php $conn->close(); ?>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container text-center text-md-start">
      <div class="row">
        <div class="col-md-4 mb-4">
          <h5 class="footer-heading">Contact Us</h5>
          <p>CUSAT, Cochin,<br>Kerala, India</p>
          <p>Email: <a href="mailto:queries@tourism_management.com" class="text-warning text-decoration-none">queries@tourism_management.com</a></p>
        </div>
        <div class="col-md-4 text-center mb-4">
          <h5 class="footer-heading">Tourism Management</h5>
          <p class="text-muted">Fly. Stay. Explore.</p>
        </div>
        <div class="col-md-4 mb-4 text-center text-md-start">
          <h5 class="footer-heading">Follow Us</h5>
          <div>
            <a href="#"><i class="fab fa-facebook-f text-warning me-3"></i></a>
            <a href="#"><i class="fab fa-twitter text-warning me-3"></i></a>
            <a href="#"><i class="fab fa-linkedin-in text-warning me-3"></i></a>
          </div>
        </div>
      </div>
      <div class="copyright">
        &copy; <?php echo date("Y"); ?> Tourism Management | Designed by <span class="text-warning">Alisha Anand</span>
      </div>
    </div>
  </footer>

</body>
</html>
