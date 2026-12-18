<?php include "guard.php"; ?>
<?php require '../dbc.php'; $id = $_GET['id']; mysqli_query($connection, "DELETE FROM process_steps WHERE id = $id"); header("Location: steps_settings.php"); ?>
