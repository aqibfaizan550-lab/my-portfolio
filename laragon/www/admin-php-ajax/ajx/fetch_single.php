<?php
$con = mysqli_connect('localhost', 'root', '', 'phpcrud');

if (isset($_POST['id'])) {
    $student_id = mysqli_real_escape_string($con, $_POST['id']);
    
    $query = "SELECT * FROM students WHERE id='$student_id' LIMIT 1";
    $query_run = mysqli_query($con, $query);

    if (mysqli_num_rows($query_run) > 0) {
        $student = mysqli_fetch_array($query_run);
        echo json_encode([
            'status' => 200,
            'data' => $student
        ]);
    } else {
        echo json_encode([
            'status' => 404,
            'message' => 'Student Record Not Found'
        ]);
    }
}
?>