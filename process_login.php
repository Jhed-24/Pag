<?php
session_start();
include 'db.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) === 1){
    $row = mysqli_fetch_assoc($result);

    if(password_verify($password, $row['password'])){

        // ✅ SET SESSION
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['fullname'] = $row['fullname'];

        // ✅ REDIRECT TO DASHBOARD FOLDER
        header("Location: dashboard/home.php");
        exit;
    }
}

header("Location: login.php?error=1");
exit;
