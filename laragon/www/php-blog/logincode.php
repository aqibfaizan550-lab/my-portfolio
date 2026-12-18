<?php
    // 1. Sabse pehle session start karna zaroori hai!
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include('admin/config/dbconn.php');

    if(isset($_POST['submit_login'])){
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $login_query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");

        if(mysqli_num_rows($login_query) > 0){
            foreach($login_query as $user){
                $user_id = $user['id'];
                $username = $user['fname'].' '.$user['lname'];
                $useremail = $user['email'];
                $role_as = $user['role_as'];
            }
            $_SESSION['auth'] = true;
            $_SESSION['auth_user'] = [
                'user_id' => $user_id,
                'username' => $username,
                'useremail' => $useremail,
            ];
            $_SESSION['auth_role'] = $role_as;

            if($_SESSION['auth_role'] == 1){
                $_SESSION['message'] = "Welcome to admin panel";
                header("Location: admin/index.php");
                exit(0);            
            }else{
                $_SESSION['message'] = "Welcome in our website";
                header("Location: index.php");
                exit(0);            
            }
        }else{
            $_SESSION['message'] = "Invalid Email or Password";
            header("Location: login.php");
            exit(0);            
        }
    }else{
        $_SESSION['message'] = "this page not for you";
        header("Location: login.php");
        exit(0);
    }
?>