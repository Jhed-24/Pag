<?php
session_start();
include "../db.php";

$user_id = $_SESSION['user_id'];
$message = mysqli_real_escape_string($conn, $_POST['message']);

/* GET NAME */
$getUser = mysqli_query($conn, "SELECT fullname FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($getUser);
$name = $user['fullname'];

/* INSERT */
mysqli_query($conn, "INSERT INTO messages (user_id, name, message)
VALUES ('$user_id', '$name', '$message')");

/* REDIRECT 🔥 */
header("Location: contact.php?success=1");
exit;
?>