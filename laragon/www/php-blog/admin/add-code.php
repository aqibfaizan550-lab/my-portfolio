<?php
session_start();
include('config/dbconn.php');

if(isset($_POST['add_user_btn'])) {
    
    // Form se aane wala data safely get karna
    $fname     = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname     = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = $_POST['password'];
    $role_as   = mysqli_real_escape_string($conn, $_POST['role']); // 1 for Admin, 0 for User

    // Password ko secure banane ke liye hash (encryption) karna (Best Practice)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Email check karna ke pehle se exist toh nahi karta
    $check_email = "SELECT email FROM users WHERE email = '$email' LIMIT 1";
    $check_email_run = mysqli_query($conn, $check_email);

    if(mysqli_num_rows($check_email_run) > 0) {
        // Agar email pehle se moujood hai
        $_SESSION['message'] = "Email Address Already Exists!";
        header("Location: add-register.php");
        exit(0);
    } else {
        // Insert query
        $query = "INSERT INTO users (fname, lname, email, password, role_as) VALUES ('$fname', '$lname', '$email', '$hashed_password', '$role_as')";
        $query_run = mysqli_query($conn, $query);

        if($query_run) {
            $_SESSION['message'] = "User Added Successfully!";
            header("Location: view-register.php");
            exit(0);
        } else {
            $_SESSION['message'] = "Something Went Wrong!";
            header("Location: add-register.php");
            exit(0);
        }
    }
}
else {
    header("Location: add-register.php");
    exit(0);
}
?>