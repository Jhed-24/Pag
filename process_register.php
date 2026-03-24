<?php
session_start();
include 'db.php';

$fullname = trim($_POST['fullname']);
$username = trim($_POST['username']);
$password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
$email    = trim($_POST['email']);
$contact  = trim($_POST['contact']);

$check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($check) > 0){
?>
<!DOCTYPE html>
<html>
<head>
<title>Warning</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="warning-body">

<div class="warning-card">

<div class="warning-icon">⚠</div>

<h2>Username Already Exists</h2>

<p>
The username you entered is already registered in the system.
Please choose another username.
</p>

<a href="register.php" class="warning-btn">
Try Again
</a>

</div>
</body>
</html>
<?php
exit();
}

mysqli_query($conn,
"INSERT INTO users (fullname, username, password, email, contact)
VALUES ('$fullname','$username','$password','$email','$contact')");

header("Location: login.php");
exit();
?>