<?php
session_start();
include('config/dbconn.php');

if(isset($_POST['update_user_btn']))
{
    $user_id = $_POST['user_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $role = $_POST['role']; 

    $query = "UPDATE users SET fname='$first_name', lname='$last_name', email='$email', role_as='$role' WHERE id='$user_id'";
    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        $_SESSION['message'] = "User Updated Successfully";
        header("Location: edit-register.php?id=$user_id");
        exit(0);
    }
    else
    {
        // Agar query fail ho toh error dekhne ke liye (debugging)
        $_SESSION['message'] = "Something Went Wrong: " . mysqli_error($conn);
        header("Location: edit-register.php?id=$user_id");
        exit(0);
    }
}
else
{
    $_SESSION['message'] = 'this page is not for you';
    header("Location: view-register.php");
    exit(0);
}
?>