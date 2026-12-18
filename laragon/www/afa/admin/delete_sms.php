<?php 
    require 'config/dbc.php';
    $id = $_GET['id'];
    mysqli_query($connection, "DELETE FROM sms WHERE id=$id");
    header("location:sms.php");
?>