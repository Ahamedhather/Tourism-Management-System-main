<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Travel Management</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome 6 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600&family=Oswald:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url('images/login/login_bg.jpg') center/cover no-repeat;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 12px;
      padding: 40px 35px;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      animation: fadeInUp 1s ease;
    }

    .login-box h2 {
      text-align: center;
      font-family: 'Oswald', sans-serif;
      font-weight: 500;
      letter-spacing: 1px;
      margin-bottom: 25px;
    }

    .form-control {
      background: rgba(255,255,255,0.9);
      border: none;
      border-radius: 8px;
      padding: 10px 15px;
      font-size: 1rem;
    }

    .form-control:focus {
      box-shadow: 0 0 5px #0d6efd;
    }

    .btn-login {
      background: #0d6efd;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-weight: 500;
      padding: 10px 0;
      width: 100%;
      transition: 0.3s;
    }

    .btn-login:hover {
      background: #0b5ed7;
      transform: translateY(-2px);
    }

    .forgot-link,
    .signup-link {
      color: #fff;
      text-decoration: none;
      font-size: 0.95rem;
    }

    .forgot-link:hover,
    .signup-link:hover {
      color: #ffd700;
    }

    .signup-section {
      text-align: center;
      margin-top: 15px;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body>
  <div class="login-box">
    <h2><i class="fa-solid fa-right-to-bracket me-2"></i>Login</h2>
    <form action="loginAction.php" method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>

      <button type="submit" class="btn-login mt-2">Login</button>

      <div class="text-center mt-3">
        <!-- <a href="forgotPassword.php" class="forgot-link">Forgot Password?</a> -->
      </div>
    </form>

    <div class="signup-section">
      <p>New user? <a href="signup.php" class="signup-link">Sign Up</a></p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
