<?php include "guard.php"; ?>
<?php require '../dbc.php';  if (isset($_GET['id'])) {     $id = mysqli_real_escape_string($connection, $_GET['id']);     mysqli_query($connection, "DELETE FROM feature_items WHERE id = '$id'"); }  header("Location: feature_settings.php?msg=deleted"); exit(); ?>
