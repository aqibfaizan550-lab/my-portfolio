<?php
require 'dbc.php';

if(isset($_POST['email'])){

$email = $_POST['email'];

$result = mysqli_query($dbc,"SELECT * FROM member WHERE email='$email'");

if(mysqli_num_rows($result) > 0){

$row = mysqli_fetch_assoc($result);

$password = $row['password'];

$to = $email;
$subject = "Your Password";
$message = "Your password is: ".$password;
$headers = "From: no-reply@yourwebsite.com";

if(mail($to,$subject,$message,$headers)){
    echo "Password email sent successfully!";
}else{
    echo "Email send failed!";
}

}else{
    echo "Email not found!";
}

}
?>