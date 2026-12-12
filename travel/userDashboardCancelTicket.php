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
  <title>Cancel Ticket | Tourism Management</title>

  <!-- Bootstrap 5 + Font Awesome 6 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500&family=Raleway:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                  url('images/userDashboard/userDashboard_bg.jpg') center/cover no-repeat fixed;
      color: #fff;
      min-height: 100vh;
    }

    .dashboard-wrapper {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      border-radius: 16px;
      padding: 40px 25px;
      margin-top: 120px;
      box-shadow: 0 0 25px rgba(0,0,0,0.4);
    }

    .heading {
      font-family: 'Oswald', sans-serif;
      font-size: 2rem;
      color: #ffd700;
      text-align: center;
      margin-bottom: 30px;
    }

    /* Sidebar */
    .sidebar {
      background: rgba(255,255,255,0.1);
      border-radius: 12px;
      padding: 20px;
      height: 100%;
    }

    .sidebar a {
      color: #fff;
      display: block;
      padding: 10px 15px;
      margin-bottom: 8px;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
      font-weight: 500;
    }

    .sidebar a:hover,
    .sidebar .active {
      background: #0d6efd;
      color: #fff;
      transform: translateX(5px);
    }

    /* Select box */
    select {
      background: rgba(255,255,255,0.9);
      border: none;
      border-radius: 6px;
      padding: 8px 10px;
      width: 100%;
      color: #000;
      font-weight: 500;
    }

    /* Table */
    .table-container {
      background: rgba(255,255,255,0.12);
      border-radius: 12px;
      padding: 20px;
      overflow-x: auto;
    }

    .table {
      color: #fff;
      text-align: center;
    }

    .table thead {
      background-color: rgba(255, 215, 0, 0.1);
      color: #ffd700;
    }

    .table td, .table th {
      vertical-align: middle;
    }

    .fa-remove, .fa-xmark {
      color: #ff4d4d;
      cursor: pointer;
      transition: 0.3s;
    }

    .fa-remove:hover, .fa-xmark:hover {
      color: #ff0000;
      transform: scale(1.2);
    }

    .noBooking {
      text-align: center;
      font-size: 1.1rem;
      padding: 30px;
      color: #ccc;
    }

    footer {
      text-align: center;
      color: rgba(255,255,255,0.8);
      margin-top: 40px;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projectmeteor";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
?>

<!-- Include header -->
<?php include("common/headerDashboardTransparentLoggedIn.php"); ?>

<div class="container dashboard-wrapper">
  <div class="heading"><i class="fa-solid fa-ban me-2"></i>Cancel Ticket</div>

  <div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4 sidebar">
      <a href="userDashboardProfile.php"><i class="fa-regular fa-user me-2"></i>My Profile</a>
      <a href="userDashboardBookings.php"><i class="fa-solid fa-copy me-2"></i>My Bookings</a>
      <a href="userDashboardETickets.php"><i class="fa-solid fa-clone me-2"></i>My E-Tickets</a>
      <a href="#" class="active"><i class="fa-solid fa-xmark me-2"></i>Cancel Ticket</a>
      <a href="userDashboardAccountSettings.php"><i class="fa-solid fa-chart-line me-2"></i>Account Stats</a>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
      <?php
        $user = $_SESSION["username"];
        $flightBookingsSQL = "SELECT COUNT(*) FROM flightbookings WHERE Username='$user' AND cancelled='no'";
        $flightBookingsQuery = $conn->query($flightBookingsSQL);
        $noOfFlightBookings = $flightBookingsQuery->fetch_array(MYSQLI_NUM);

        $trainBookingsSQL = "SELECT COUNT(*) FROM trainbookings WHERE Username='$user' AND cancelled='no'";
        $trainBookingsQuery = $conn->query($trainBookingsSQL);
        $noOfTrainBookings = $trainBookingsQuery->fetch_array(MYSQLI_NUM);
      ?>

      <div class="mb-4">
        <label for="ticketTypeSelector" class="form-label fw-bold text-warning">Select Ticket Type:</label>
        <select id="ticketTypeSelector" name="ticketTypeSelector">
          <option value="flightTickets">Flight Tickets</option>
          <option value="trainTickets">Train Tickets</option>
        </select>
      </div>

      <div class="table-container">
        <!-- Flight Tickets -->
        <?php if ($noOfFlightBookings[0] > 0): ?>
          <table class="table table-hover align-middle mb-5" id="flightTicketsWrapper">
            <thead>
              <tr>
                <th>ID</th>
                <th>Origin</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Type</th>
                <th>Cancel</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $flightTicketsSQL = "SELECT * FROM flightbookings WHERE Username='$user' AND cancelled='no'";
                $flightTicketsQuery = $conn->query($flightTicketsSQL);
                while ($row = $flightTicketsQuery->fetch_assoc()) {
                  $type = $row["type"] == "OneWayFlight" ? "One Way" : "Return Trip";
                  echo "
                    <tr>
                      <td>{$row['bookingID']}</td>
                      <td>{$row['origin']}</td>
                      <td>{$row['destination']}</td>
                      <td>{$row['date']}</td>
                      <td>{$type}</td>
                      <td><i class='fa-solid fa-xmark cancelTicket'></i></td>
                    </tr>";
                }
              ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="noBooking" id="flightTicketsWrapper">
            <i class="fa-solid fa-plane me-2"></i>No flight tickets available to cancel.
          </div>
        <?php endif; ?>

        <!-- Train Tickets -->
        <?php if ($noOfTrainBookings[0] > 0): ?>
          <table class="table table-hover align-middle" id="trainTicketsWrapper">
            <thead>
              <tr>
                <th>ID</th>
                <th>Origin</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Cancel</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $trainTicketsSQL = "SELECT * FROM trainbookings WHERE Username='$user' AND cancelled='no'";
                $trainTicketsQuery = $conn->query($trainTicketsSQL);
                while ($row = $trainTicketsQuery->fetch_assoc()) {
                  echo "
                    <tr>
                      <td>{$row['bookingID']}</td>
                      <td>{$row['origin']}</td>
                      <td>{$row['destination']}</td>
                      <td>{$row['date']}</td>
                      <td><i class='fa-solid fa-xmark cancelTrainTicket'></i></td>
                    </tr>";
                }
              ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="noBooking" id="trainTicketsWrapper">
            <i class="fa-solid fa-train me-2"></i>No train tickets available to cancel.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<footer>
  <p>© <?php echo date('Y'); ?> Tourism Management | All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
