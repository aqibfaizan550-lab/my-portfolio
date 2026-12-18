<?php include "guard.php"; ?>
<?php  require_once '../dbc.php';  $id = $_GET['id']; mysqli_query($connection, "DELETE FROM about_settings WHERE id='$id'"); header("Location: about_settings.php"); ?>
