<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Create Account</title>
  <link rel="stylesheet" href="style.css">
 <link rel="icon" type="image/x-icon" href="dashboard/images/Gemini_Generated_Image_15zxc815zxc815zx.png">
</head>
<body>

<div class="container">
  <h3>Create Account</h3>

  <form action="process_register.php" method="POST">

    <div class="field">
      <input type="text" name="fullname" placeholder="Full Name" required>
       <span class="icon">📝</span>
    </div>

    <div class="field">
      <input type="text" name="username" placeholder="Username" required>
      <span class="icon">👤</span>
    </div>

    <div class="field">
      <input type="email" name="email" placeholder="Email Address" required>
      <span class="icon">📧</span>
    </div>

    <div class="field">
     <input type="text" name="contact" placeholder="Contact Number" maxlength="11" pattern="[0-9]{11}" required>
      <span class="icon">📞</span>
    </div>

      <div class="field">
  <input type="password" id="registerPass" name="password" placeholder="Password" required>
    <span class="icon">🔒</span>
</div>

<div class="row">
  <input type="checkbox" onclick="togglePassword('registerPass')">
  <label>Show Password</label>
</div>

    <button type="submit">Register</button>
  </form>

  <a href="login.php" style="text-decoration:none; color:white;">Already have an account?</a>
</div>

</body>
<script src="script.js"></script>
</html>
