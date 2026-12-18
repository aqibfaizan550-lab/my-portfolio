<?php include "guard.php"; ?>
<?php  require_once '../dbc.php';  $id = $_GET['id']; mysqli_query($connection, "DELETE FROM copyrights WHERE id='$id'"); header("Location: copyright_settings.php"); ?>
