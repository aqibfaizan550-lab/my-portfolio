<?php 
    require 'config/dbc.php';
    $id = intval($id = $_GET['id']);
    $query = mysqli_query($connection, "SELECT status FROM sms WHERE id=$id") or die(mysqli_error($connection));
    $row = mysqli_fetch_array($query);

    if($row['status'] == 'DEACTIVE'){
        mysqli_query($connection, "UPDATE sms SET STATUS='ACTIVE' WHERE id=$id");
        header("location:sms.php");
    }
    else{
        mysqli_query($connection, "UPDATE sms SET STATUS='DEACTIVE' WHERE id=$id");
        header("location:sms.php");
    }
?>