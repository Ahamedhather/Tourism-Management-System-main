<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | Travel Management</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Courgette&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Courgette', cursive;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url('home1.jpg') center/cover no-repeat;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-box {
      background: rgba(0,0,0,0.75);
      backdrop-filter: blur(10px);
      border-radius: 12px;
      width: 400px;
      padding: 35px 30px;
      color: #fff;
      box-shadow: 0 0 20px rgba(0,0,0,0.5);
      animation: fadeIn 1s ease;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #ffd700;
    }

    .form-control {
      background: rgba(255,255,255,0.9);
      border: none;
      border-radius: 8px;
      padding: 10px;
    }

    .btn-login {
      background-color: #0d6efd;
      border: none;
      border-radius: 8px;
      width: 100%;
      padding: 10px;
      color: #fff;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-login:hover {
      background-color: #0b5ed7;
      transform: translateY(-2px);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>

  <div class="login-box">
    <h2><i class="fa-solid fa-user-shield me-2"></i>Admin Login</h2>
    <form method="POST" action="">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Enter Username" required />
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter Password" required />
      </div>
      <button type="submit" class="btn-login" name="but_submit">Login</button>
    </form>
    <?php
    session_start();
    $servername = "localhost";
    $usernameConn = "root";
    $passwordConn = "";
    $dbname = "projectmeteor";
    $conn = new mysqli($servername, $usernameConn, $passwordConn, $dbname);

    if ($conn->connect_error) {
        die("<p class='text-danger mt-3'>Database Connection Failed!</p>");
    }

    if (isset($_POST['but_submit'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if ($username != "" && $password != "") {
            // Secure Prepared Statement
            $stmt = $conn->prepare("SELECT password FROM admin WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($hash);
                $stmt->fetch();
                if (password_verify($password, $hash)) {
                    $_SESSION['username'] = $username;
                    header("Location: Home.php");
                    exit();
                } else {
                    echo "<p class='text-center text-danger mt-3'>Invalid username or password</p>";
                }
            } else {
                echo "<p class='text-center text-danger mt-3'>Invalid username or password</p>";
            }
            $stmt->close();
        }
    }
    $conn->close();
    ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
