<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | Tourism Management</title>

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
                  url('images/signup/signup_bg.jpg') center/cover no-repeat;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }

    .signup-box {
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border-radius: 12px;
      padding: 35px 40px;
      max-width: 600px;
      width: 100%;
      box-shadow: 0 0 25px rgba(0,0,0,0.3);
      animation: fadeInUp 1s ease;
    }

    .signup-box h2 {
      text-align: center;
      font-family: 'Oswald', sans-serif;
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

    .btn-signup {
      background: #0d6efd;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-weight: 500;
      padding: 10px 0;
      width: 100%;
      transition: 0.3s;
    }

    .btn-signup:hover {
      background: #0b5ed7;
      transform: translateY(-2px);
    }

    .loginPrompt a {
      color: #ffd700;
      text-decoration: none;
    }

    .loginPrompt a:hover {
      text-decoration: underline;
    }

    #usernameExists {
      display: none;
      font-size: 0.95rem;
      font-weight: 500;
      color: #ff4d4d;
      text-align: center;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(40px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
	
  <div class="signup-box">
	<br>
    <h2><i class="fa-solid fa-user-plus me-2"></i>Sign Up</h2>
    <form action="signupAction.php" method="POST" id="signupForm">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter your full name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">E-mail</label>
          <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input type="text" class="form-control" name="phone" placeholder="Enter phone number" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" name="username" id="username" placeholder="Choose a username" required>
          <p id="usernameExists">⚠️ This username already exists.</p>
        </div>
        <div class="col-md-6">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Repeat Password</label>
          <input type="password" class="form-control" id="repeatPassword" placeholder="Repeat password" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">Address Line 1</label>
          <input type="text" class="form-control" name="addressLine1" placeholder="House No. / Apartment" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">Address Line 2</label>
          <input type="text" class="form-control" name="addressLine2" placeholder="Street / Locality" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">City</label>
          <input type="text" class="form-control" name="city" placeholder="Enter city" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">State</label>
          <input type="text" class="form-control" name="state" placeholder="Enter state" required>
        </div>
      </div>

      <button type="submit" class="btn-signup mt-4" id="signupButton">Sign Up</button>
    </form>

    <div class="loginPrompt text-center mt-3">
      Already have an account? <a href="login.php">Login</a> instead.
    </div>
  </div>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Check if username exists (AJAX)
    $(document).ready(function(){
      $("#username").on("blur", function(){
        var username = $(this).val().trim();
        if(username !== ""){
          $.ajax({
            url: "checkUsername.php",
            type: "POST",
            data: { username: username },
            success: function(response){
              if(response.trim() === "exists"){
                $("#usernameExists").fadeIn();
                $("#signupButton").prop("disabled", true);
              } else {
                $("#usernameExists").fadeOut();
                $("#signupButton").prop("disabled", false);
              }
            }
          });
        }
      });

      // Password match validation
      $("#signupForm").on("submit", function(e){
        var pass = $("#password").val();
        var repass = $("#repeatPassword").val();
        if(pass !== repass){
          e.preventDefault();
          alert("Passwords do not match!");
        }
      });
    });
  </script>
</body>
</html>
