<?php
require 'dbc.php';

$message = "";

if(isset($_POST['email'])){

$email = $_POST['email'];

$result = mysqli_query($connection,"SELECT * FROM member WHERE email='$email'");

if(mysqli_num_rows($result) > 0){

$row = mysqli_fetch_assoc($result);

$password = $row['password'];

$to = $email;
$subject = "Your Password - Kolacht";
$msg = "Your password is: ".$password;
$headers = "From: no-reply@kolacht.com";

if(mail($to,$subject,$msg,$headers)){
$message = "Password email sent successfully!";
}else{
$message = "Email send failed!";
}

}else{
$message = "Email not found!";
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LOGIN | kolacht</title>

<style>
body{
background-color:#08243c !important;
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">   
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">    

</head>
<body>

<div class="container">
<div class="row">

<div class="col-md-7" style="margin-top: 15rem;">
    <img src="assets/images/kolatch-footer-logo.fffbb755.svg"
    alt="kolatch-footer-logo"
    width="700" height="200">
    </div>

    <div class="col-md-5 container">

    <div class="wh-sc-2 p-4 bg-white rounded-4 shadow">

    <div class="mt-auto mt-5">

    <h4 class="color fw-semibold text-center">Forgot password?</h4>

    <p class="text-muted mt-1 text-center">
    Enter your email and we'll send you a <br> password
    </p>


    <form method="POST">

    <div class="email mt-2">

    <div class="ms-2">

    <label class="form-label fw-semibold color text-end">
    Your Email
    </label>

    <div class="input-group border rounded-2 p-1 bg-white" style="width: 280px;">

    <span class="input-group-text bg-transparent border-0 text-muted">
    <i class="fa-regular fa-envelope"></i>
    </span>

    <input 
    type="email"
    name="email"
    class="form-control border-0 shadow-none"
    placeholder="email"
    required
    >

    </div>

    <button 
    type="submit"
    class="btn rounded-pill py-2 text-white fw-bold shadow-sm mt-4"
    style="background-color:#4FB3B8;width:320px;margin-left:-15px;"
    >

    Send Password

    </button>

    <div class="text-center mt-2">

    <p class="text-muted small">
    Remember your password?
    <a href="login.php" class="text-info text-decoration-none fw-semibold">
    Sign in
    </a>
    </p>

    </div>

    </div>
    </div>

    </form>

    </div>
    </div>
    </div>

    </div>
</div>

<script src="assets/js/my.js"></script>

</body>
</html>