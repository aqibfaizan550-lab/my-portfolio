<?php
header('Content-Type: application/json');

$conn = mysqli_connect('localhost', 'root', '', 'phpcrud');

$name = $_POST['name'] ?? '';
$sirname = $_POST['sirname'] ?? '';
$class = $_POST['class'] ?? '';
$section = $_POST['section'] ?? '';

if (!empty($name) && !empty($sirname) && !empty($class) && !empty($section)) {
    $sql = "INSERT INTO students (name, sirname, class, section) 
            VALUES ('$name', '$sirname', '$class', '$section')";
    
    if (mysqli_query($conn, $sql)) {
        // Here: Added 'status' => 200
        echo json_encode([
            "status" => 200, 
            "message" => "Student record inserted successfully"
        ]);
    } else {
        echo json_encode([
            "status" => 500, 
            "message" => "Insert failed: " . mysqli_error($conn)
        ]);
    }
} else {
    echo json_encode([
        "status" => 400, 
        "message" => "All fields are required"
    ]);
}
?>