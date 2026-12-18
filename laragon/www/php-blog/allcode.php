<?php
    session_start();
    if(isset($_POST['logout_btn'])){
        unset($_SESSION['auth']);
        unset($_SESSION['auth_user']);
        $_SESSION['message'] = 'logged out succesfully';
        header("Location: login.php");
        exit(0);
    }else{
        $_SESSION['message'] = 'this page not for you';
        header("Location: login.php");
        exit(0);
    }
?>