<?php 
    require 'config/dbc.php';
    $id = intval($_GET['id']);
    $query = mysqli_query($connection, "SELECT status FROM media") or die(mysqli_error($connection));
    $row = mysqli_fetch_array($query);
    if($row['status'] == 'DEACTIVE'){
        mysqli_query($connection, "UPDATE media SET status='ACTIVE' WHERE id=$id");
        header("location:media.php");
    }
    else{
        mysqli_query($connection, "UPDATE media SET status='DEACTIVE' WHERE id=$id");
        header("location:media.php");
    }
?>