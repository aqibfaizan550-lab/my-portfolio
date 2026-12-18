<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check karein ke user login hai ya nahi (SESSION se check hoga, POST se nahi)
if(!isset($_SESSION['auth']))
{
    $_SESSION['message'] = "Login to access this page";
    header("Location: ../login.php");
    exit(0);
}
else
{
    // Check karein ke kya user ka role admin (1) hai ya nahi
    if($_SESSION['auth_role'] != 1)
    {
        $_SESSION['message'] = "You are not authorized as an Admin";
        header("Location: ../index.php"); // Non-admin ko home page par bhejain
        exit(0);
    }
}
?>