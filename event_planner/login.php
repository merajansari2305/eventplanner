DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign In | AI Event Planner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      width: 100%;
      max-width: 380px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.3);
      color: #fff;
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 8px;
    }

    .login-container p {
      text-align: center;
      font-size: 14px;
      opacity: 0.85;
      margin-bottom: 25px;
    }

    .input-group {
      margin-bottom: 18px;
    }

    .input-group label {
      font-size: 13px;
      margin-bottom: 6px;
      display: block;
    }

    .input-group input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: none;
      outline: none;
      background: rgba(255,255,255,0.9);
      font-size: 14px;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      border-radius: 25px;
      border: none;
      background: linear-gradient(135deg, #00ffd5, #00bcd4);
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
    }

    .login-btn:hover {
      opacity: 0.9;
    }

    .extra-links {
      margin-top: 18px;
      text-align: center;
      font-size: 13px;
    }

    .extra-links a {
      color: #00ffd5;
      text-decoration: none;
      margin: 0 6px;
    }

    .divider {
      text-align: center;
      margin: 20px 0;
      font-size: 12px;
      opacity: 0.7;
    }

    .social-login {
      display: flex;
      gap: 12px;
    }

    .social-login button {
      flex: 1;
      padding: 10px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-size: 13px;
      font-weight: 500;
    }

    .google {
      background: #fff;
      color: #000;
    }

    .github {
      background: #24292e;
      color: #fff;
    }

    .brand {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 600;
      font-size: 18px;
    }
  </style>
</head>

<body>

  <div class="login-container">
    <div class="brand">🤖 AI Event Planner</div>

    <h2>Welcome Back</h2>
    <p>Sign in to manage your events smarter</p>

    <form>
      <div class="input-group">
        <label>Email Address</label>
        <input type="email" placeholder="you@example.com" required>
      </div>

      <div class="input-group">
        <label>Password</label>
        <input type="password" placeholder="••••••••" required>
      </div>

      <button type="submit" class="login-btn">
        <i class="fas fa-sign-in-alt" href="index.php"></i> Sign In
      </button>
    </form>

    <div class="extra-links">
      <a href="#">Forgot Password?</a> |
      <a href="signup.php">Create Account</a>
    </div>

    <div class="divider">OR</div>

    <div class="social-login">
      <button class="google">
        <i class="fab fa-google" href="www.google.com"></i> Google
      </button>
      <button class="github">
        <i class="fab fa-github" href="www.github.com"></i> GitHub
      </button>
    </div>

  </div>

</body>
</html>