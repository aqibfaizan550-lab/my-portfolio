<?php
    session_start();
    include('admin/config/dbconn.php');

    if(isset($_POST['register_btn'])){
        $fname = mysqli_real_escape_string($conn, $_POST['fname']);
        $lname = mysqli_real_escape_string($conn, $_POST['lname']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $cpassword = mysqli_real_escape_string($conn, $_POST['cpassword']);

        if($password == $cpassword){
            $checkedEmail = "SELECT email from users WHERE email='$email'";
            $checkqueryrun = mysqli_query($conn, $checkedEmail);
            
            if(mysqli_num_rows($checkqueryrun) > 0){
                $_SESSION['message'] = "email already exist";
                header("location: register.php");
                exit(0);
            }else{
                $user_query = "INSERT INTO users (fname, lname, email, password) VALUES ('$fname', '$lname', '$email', '$password')";
                $run_query = mysqli_query($conn, $user_query);

                if($run_query){
                    $_SESSION['message'] = "user iunserted succesfuly";
                    header("location: login.php");
                    exit(0);
                }else{
                    $_SESSION['message'] = "Something went wrong";
                    header("location: register.php");
                    exit(0);                    
                }
            }


        }else{
            $_SESSION['message'] = "password and confirm password does not matched";
            header("location: register.php");
            exit(0);
        }
    }else{
        header('Location: register.php');
        exit(0);
    }
?>