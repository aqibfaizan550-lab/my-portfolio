<?php include "guard.php"; ?>
<?php  require_once '../dbc.php';   if(isset($_GET['id'])){     $id = mysqli_real_escape_string($connection, $_GET['id']);          $query = "DELETE FROM footer_links WHERE id='$id'";     if(mysqli_query($connection, $query)){         header("Location: footer_settings.php?msg=deleted");         exit();     } } ?>
