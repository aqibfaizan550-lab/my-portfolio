<?php
$conn = mysqli_connect('localhost', 'root', '', 'phpcrud');

$id = $_POST['id'];
$name = $_POST['name'];
$sirname = $_POST['sirname'];
$class = $_POST['class'];
$section = $_POST['section'];

$query = "UPDATE students SET name='$name', sirname='$sirname', class='$class', section='$section' WHERE id='$id'";

if(mysqli_query($conn, $query)) {
    echo json_encode([
        'status' => 200,
        'message' => 'Data Updated Successfully'
    ]);
} else {
    echo json_encode([
        'status' => 500,
        'message' => 'Update Failed: ' . mysqli_error($conn)
    ]);
}
?>