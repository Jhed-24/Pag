<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
<link rel="icon" type="image/x-icon" href="dashboard/images/Gemini_Generated_Image_15zxc815zxc815zx.png">
</head>
<body>

<div class="container">
  
  <h3>Login</h3>

  <?php if(isset($_GET['success'])): ?>
    <div class="success">You are successfully logged in.</div>
  <?php endif; ?>

  <?php if(isset($_GET['error'])): ?>
    <div class="error">Incorrect username or password.</div>
  <?php endif; ?>

  <form action="process_login.php" method="POST">
    <div class="field">
      <input type="text" name="username" placeholder="Username" required>
      <span class="icon">👤</span>
    </div>
    <div class="field">
  <input type="password" id="loginPass" name="password" placeholder="Password" required>
  <span class="icon">🔒</span>
</div>

<div class="row">
  <input type="checkbox" onclick="togglePassword('loginPass')">
  <label>Show Password</label>
</div>

    <button type="submit">Login</button>

   <div class="forgot">
<a href="forgot_password.php" style="text-decoration:none; color:white;">Forgot Password?</a>
</div>

<a href="register.php" style="text-decoration:none; color:white;">Create an account?</a>
</div>

<script src="script.js"></script>

</body>

</html>
