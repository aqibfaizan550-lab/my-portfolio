<?php include "guard.php"; ?>
<?php require '../dbc.php'; $id = $_GET['id'];  $query = "DELETE FROM header_content WHERE id = $id";  if(mysqli_query($connection, $query)){     header("Location: header_settings.php"); } else {     echo "Error deleting record: " . mysqli_error($connection); } ?>
