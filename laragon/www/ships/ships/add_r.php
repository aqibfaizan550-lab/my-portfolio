<?php
    require 'dbc.php';

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hash_key = uniqid(time());

    $query = mysqli_query($connection, "INSERT INTO member(name, email, password, hash_key) VALUES('$name', '$email', '$password', '$hash_key')");
    header("location:login.php");
?>