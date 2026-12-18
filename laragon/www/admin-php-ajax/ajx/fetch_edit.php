<?php
$con = mysqli_connect('localhost', 'root', '', 'phpcrud');

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    $query = "SELECT * FROM students WHERE id = '$id'";
    $result = mysqli_query($con, $query);

    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode([
            'status' => 200,
            'data' => $row
        ]);
    } else {
        echo json_encode([
            'status' => 404,
            'message' => 'Record Not Found'
        ]);
    }
}
?>