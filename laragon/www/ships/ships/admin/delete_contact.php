<?php include "guard.php"; ?>
<?php  require '../dbc.php';  $id=$_GET['id'];  mysqli_query($connection,"DELETE FROM contact_settings WHERE id='$id'");  header("Location: contact_settings.php?msg=deleted");  ?>
