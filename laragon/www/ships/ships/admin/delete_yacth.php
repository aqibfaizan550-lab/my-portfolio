<?php include "guard.php"; ?>
<?php  require_once '../dbc.php';  $id = $_GET['id'];  $res = mysqli_query($connection, "SELECT image FROM yacht_card WHERE id='$id'"); $data = mysqli_fetch_assoc($res); unlink("../assets/images/".$data['image']);  mysqli_query($connection, "DELETE FROM yacht_card WHERE id='$id'"); header("Location: yacth_settings.php"); ?>
