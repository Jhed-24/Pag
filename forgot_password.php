<?php
include 'db.php';

$msg = "";
$success = false;

if(isset($_POST['reset'])){

$username = $_POST['username'];
$newpassword = $_POST['newpassword'];

$check = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($check) == 1){

$hash = password_hash($newpassword,PASSWORD_DEFAULT);

mysqli_query($conn,"UPDATE users SET password='$hash' WHERE username='$username'");

$success = true;

}else{

$msg = "Username does not exist!";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Reset Password</title>

<link rel="stylesheet" href="style.css">
<link rel="icon" type="image/x-icon" href="dashboard/images/Gemini_Generated_Image_15zxc815zxc815zx.png">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>


<div class="container">

<h3>Reset Password</h3>

<?php if($msg): ?>
<div class="error"><?php echo $msg; ?></div>
<?php endif; ?>


<form method="POST">

<div class="field">
<input type="text" name="username" placeholder="Enter Username" required>
<span class="icon"><i class="fa-solid fa-user"></i></span>
</div>


<div class="field">
<input type="password" id="newpass" name="newpassword" placeholder="New Password" required>
<span class="icon"><i class="fa-solid fa-lock"></i></span>
</div>


<div class="row">
<input type="checkbox" onclick="togglePassword('newpass')">
<label>Show Password</label>
</div>


<button type="submit" name="reset">Reset Password</button>

</form>

<a href="login.php"style="text-decoration:none; color:white;">Back to Login</a>

</div>



<!-- SUCCESS MODAL -->

<?php if($success): ?>

<div class="success-modal">

<div class="success-box">

<div class="success-icon">
<i class="fa-solid fa-circle-check"></i>
</div>

<h2>Password Reset Successful</h2>

<p>Your password has been updated successfully.</p>

<a href="login.php" class="success-btn">Back to Login</a>

</div>

</div>

<script>

setTimeout(function(){
window.location="login.php";
},2000);

</script>

<?php endif; ?>



<script>

function togglePassword(id){

let x = document.getElementById(id);

if(x.type === "password"){
x.type = "text";
}else{
x.type = "password";
}

}

</script>

</body>
</html>