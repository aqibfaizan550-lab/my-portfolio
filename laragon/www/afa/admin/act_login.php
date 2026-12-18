<?php
session_start();
require 'config/dbc.php';

$email = mysqli_real_escape_string($connection, $_POST['email']);
$password = mysqli_real_escape_string($connection, $_POST['password']);

$query = mysqli_query($connection, "SELECT * FROM member WHERE email='$email' AND password='$password' AND status='ACTIVE'") 
    or die(mysqli_error($connection));

if (mysqli_num_rows($query) > 0) {
    $row = mysqli_fetch_assoc($query);
    $_SESSION['is_valid'] = true;
    $_SESSION['fullname'] = $row['fullname'];
    $_SESSION['email'] = $row['email'];
    $_SESSION['member_id'] = $row['id'];

    header("Location: category.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
