<?php
include 'config/dbc.php';

// FORM DATA
$date = $_POST['create_date'];
$category_id = $_POST['category_id']; 
$member_id = $_SESSION['member_id'];
$title = $_POST['title'];
$slug = $_POST['slug'];
$content = $_POST['content'];
$status = 'DEACTIVE';
$meta_description = $_POST['meta_description'];
$meta_keyword = $_POST['meta_keyword'];

// INSERT QUERY
mysqli_query($connection, "INSERT INTO sms (create_date, category_id, title, slug, content, status, meta_description, meta_keyword)
    VALUES('$date', $category_id, '$title', '$slug', '$content', '$status', '$meta_description', '$meta_keyword')")
    or die(mysqli_error($connection));

// REDIRECT
header("Location: sms.php");
exit();
?>
