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
<title>Dashboard | Tourism Management</title>

<!-- Bootstrap 5 & Font Awesome 6 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500&family=Raleway:wght@400;500&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Raleway', sans-serif;
  background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
              url('images/userDashboard/userDashboard_bg.jpg') center/cover no-repeat fixed;
  min-height: 100vh;
  color: #fff;
}

/* Main container */
.dashboard-wrapper {
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  padding: 30px;
  margin: 100px auto 50px;
  box-shadow: 0 0 25px rgba(0,0,0,0.4);
  animation: fadeIn 0.8s ease;
}

/* Sidebar */
.sidebar {
  background: rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 20px 10px;
  min-height: 100%;
}

.sidebar a {
  display: block;
  color: #fff;
  text-decoration: none;
  padding: 12px 15px;
  margin-bottom: 8px;
  border-radius: 8px;
  transition: 0.3s;
  font-weight: 500;
}
.sidebar a:hover, .sidebar a.active {
  background: #0d6efd;
  transform: translateX(5px);
}

/* Profile Card */
.profile-card {
  background: rgba(255,255,255,0.15);
  border-radius: 12px;
  padding: 25px;
  box-shadow: inset 0 0 10px rgba(0,0,0,0.2);
}

.profile-card h3 {
  font-family: 'Oswald', sans-serif;
  font-size: 1.6rem;
  border-bottom: 2px solid #ffd700;
  padding-bottom: 8px;
  margin-bottom: 20px;
  color: #ffd700;
}

.profile-item {
  margin-bottom: 12px;
  border-bottom: 1px solid rgba(255,255,255,0.1);
  padding-bottom: 8px;
}

.profile-item span {
  color: #ffd700;
  font-weight: 600;
}

footer {
  text-align: center;
  color: rgba(255,255,255,0.8);
  margin-top: 40px;
  font-size: 0.9rem;
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>
<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projectmeteor";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$user = $_SESSION["username"];
$profileSQL = "SELECT * FROM users WHERE Username='$user'";
$profileQuery = $conn->query($profileSQL);
$row = $profileQuery->fetch_assoc();
?>

<!-- Include Header -->
<?php include("common/headerDashboardTransparentLoggedIn.php"); ?>

<div class="container dashboard-wrapper">
  <div class="text-center mb-4">
    <h1 class="fw-bold text-warning"><i class="fa-solid fa-gauge-high me-2"></i>My Dashboard</h1>
  </div>
  <div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4 sidebar">
      <a href="#" class="active"><i class="fa-regular fa-user me-2"></i>My Profile</a>
      <a href="userDashboardBookings.php"><i class="fa-solid fa-ticket me-2"></i>My Bookings</a>
      <a href="userDashboardETickets.php"><i class="fa-solid fa-receipt me-2"></i>My E-Tickets</a>
      <a href="userDashboardCancelTicket.php"><i class="fa-solid fa-ban me-2"></i>Cancel Ticket</a>
      <a href="userDashboardAccountSettings.php"><i class="fa-solid fa-chart-line me-2"></i>Account Stats</a>
    </div>

    <!-- Profile Info -->
    <div class="col-lg-9">
      <div class="profile-card">
        <h3><i class="fa-solid fa-id-card me-2"></i>Profile Information</h3>
        <div class="profile-item"><span>Username:</span> <?php echo $row["Username"]; ?></div>
        <div class="profile-item"><span>Full Name:</span> <?php echo $row["FullName"]; ?></div>
        <div class="profile-item"><span>Email:</span> <?php echo $row["EMail"]; ?></div>
        <div class="profile-item"><span>Phone:</span> <?php echo $row["Phone"]; ?></div>
        <div class="profile-item"><span>Address:</span> <?php echo $row["AddressLine1"].", ".$row["AddressLine2"].", ".$row["City"].", ".$row["State"]; ?></div>
        <div class="profile-item"><span>Account Created:</span> <?php echo $row["Date"]; ?></div>
      </div>
    </div>
  </div>
</div>

<footer>
  <p>© <?php echo date('Y'); ?> Tourism Management | Designed with ❤️</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
