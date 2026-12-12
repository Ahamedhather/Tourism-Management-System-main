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
  <title>Account Stats | Tourism Management</title>

  <!-- Bootstrap 5 + Font Awesome 6 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500&family=Raleway:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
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

    /* Stat Cards */
    .stat-card {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 12px;
      padding: 25px;
      text-align: center;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      transition: 0.3s;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      background: rgba(255, 255, 255, 0.25);
    }

    .stat-card i {
      font-size: 2.2rem;
      color: #ffd700;
      margin-bottom: 10px;
    }

    .stat-card h4 {
      font-size: 1.4rem;
      color: #fff;
      margin-bottom: 5px;
    }

    .stat-card p {
      font-size: 1.1rem;
      color: #ccc;
    }

    .delete-box {
      background: rgba(255, 0, 0, 0.15);
      border: 1px solid rgba(255, 0, 0, 0.4);
      border-radius: 12px;
      padding: 25px;
      margin-top: 25px;
      text-align: center;
    }

    .delete-box h5 {
      color: #ff4d4d;
      margin-bottom: 15px;
    }

    .delete-box p {
      color: #f8d7da;
      font-size: 0.95rem;
      margin-bottom: 15px;
    }

    .btn-danger {
      background-color: #ff4d4d;
      border: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-danger:hover {
      background-color: #ff1a1a;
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
  <div class="heading"><i class="fa-solid fa-chart-line me-2"></i>Account Stats</div>

  <div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4 sidebar">
      <a href="userDashboardProfile.php"><i class="fa-regular fa-user me-2"></i>My Profile</a>
      <a href="userDashboardBookings.php"><i class="fa-solid fa-copy me-2"></i>My Bookings</a>
      <a href="userDashboardETickets.php"><i class="fa-solid fa-clone me-2"></i>My E-Tickets</a>
      <a href="userDashboardCancelTicket.php"><i class="fa-solid fa-xmark me-2"></i>Cancel Ticket</a>
      <a href="#" class="active"><i class="fa-solid fa-chart-line me-2"></i>Account Stats</a>
    </div>

    <!-- Main content -->
    <div class="col-lg-9">
      <?php
        $user = $_SESSION["username"];
        $flightBookingsSQL = "SELECT COUNT(*) FROM flightbookings WHERE Username='$user'";
        $flightBookingsQuery = $conn->query($flightBookingsSQL);
        $noOfFlightBookings = $flightBookingsQuery->fetch_array(MYSQLI_NUM);

        $hotelBookingsSQL = "SELECT COUNT(*) FROM hotelbookings WHERE Username='$user'";
        $hotelBookingsQuery = $conn->query($hotelBookingsSQL);
        $noOfHotelBookings = $hotelBookingsQuery->fetch_array(MYSQLI_NUM);

        $trainBookingsSQL = "SELECT COUNT(*) FROM trainbookings WHERE Username='$user'";
        $trainBookingsQuery = $conn->query($trainBookingsSQL);
        $noOfTrainBookings = $trainBookingsQuery->fetch_array(MYSQLI_NUM);
      ?>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="stat-card">
            <i class="fa-solid fa-plane"></i>
            <h4><?php echo $noOfFlightBookings[0]; ?></h4>
            <p>Flight Bookings</p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="stat-card">
            <i class="fa-solid fa-train"></i>
            <h4><?php echo $noOfTrainBookings[0]; ?></h4>
            <p>Train Bookings</p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="stat-card">
            <i class="fa-solid fa-hotel"></i>
            <h4><?php echo $noOfHotelBookings[0]; ?></h4>
            <p>Hotel Bookings</p>
          </div>
        </div>
      </div>

      <!-- Delete Account Section -->
      <div class="delete-box mt-5">
        <h5><i class="fa-solid fa-triangle-exclamation me-2"></i>Delete Account</h5>
        <p>Warning: Deleting your account will permanently remove all bookings and E-tickets associated with it. This action cannot be undone.</p>
        <button class="btn btn-danger px-4" id="deleteAccount">Delete Account</button>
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
