<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(0);

$conn = mysqli_connect('localhost', 'root', '', 'phpcrud');

$query = "SELECT * FROM students";
$query_run = mysqli_query($conn, $query);

$result_query = [];

if($query_run && mysqli_num_rows($query_run) > 0){
    while($row = mysqli_fetch_assoc($query_run)){
        array_push($result_query, $row);
    }
}

ob_end_clean();
echo json_encode($result_query);