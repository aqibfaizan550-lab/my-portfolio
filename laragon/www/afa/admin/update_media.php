<?php
include 'config/dbc.php';

$date = $_POST['create_date'];
$media_type = $_POST['media_type'];
$title = $_POST['title'];
$slug = $_POST['slug'];
$description = $_POST['description'];
$meta_description = $_POST['meta_description'];
$meta_keyword = $_POST['meta_keyword'];
$id = intval($_POST['id']);

$img_url = $_POST['img_url']; 
$filename = $img_url; 
$hasfileuploaded = false;

if($_FILES['media_img']['error'] == 0){
    $name = uniqid(time());
    $extension = pathinfo($_FILES['media_img']['name'], PATHINFO_EXTENSION);
    $filename = $name . "." . $extension;
    $hasfileuploaded = move_uploaded_file($_FILES['media_img']['tmp_name'], '../uploads/' . $filename);
}

$affected = mysqli_query($connection, "UPDATE media SET create_date='$date', media_type='$media_type', title='$title', slug='$slug', description='$description', media_img='$filename', meta_description='$meta_description', meta_keyword='$meta_keyword' WHERE id=$id")
or die(mysqli_error($connection));

if($affected){
    if($hasfileuploaded)
        unlink('../uploads/' . $img_url);

    header("location:media.php");
}
exit();
?>