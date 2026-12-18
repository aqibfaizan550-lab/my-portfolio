<?php include "guard.php"; ?>
<?php require '../dbc.php'  $name = $_POST['full_name']; $email = $_POST['email']; $phone = $_POST['phone']; $message = $_POST['message'];  $sql = "INSERT INTO booking_requests  (full_name, email, phone, message) VALUES  ('$name', '$email', '$phone', '$message')";   ?>
