<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "blog";

    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = mysqli_connect($host, $username, $password, $database);

    if(!$conn){
        header("Location: ../../error/dberror.php"); 
        exit();
    }
?>