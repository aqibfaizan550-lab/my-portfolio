<?php include "guard.php"; ?>
<?php require_once '../dbc.php'; $id = $_GET['id']; $res = mysqli_query($connection, "SELECT item_image FROM food_menu WHERE id = '$id'"); $row = mysqli_fetch_assoc($res); unlink("../assets/images/food/".$row['item_image']);   mysqli_query($connection, "DELETE FROM food_menu WHERE id = '$id'"); header("Location: food_settings.php?msg=deleted"); ?>
