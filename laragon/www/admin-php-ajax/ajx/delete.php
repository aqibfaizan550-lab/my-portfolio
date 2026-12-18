<?php

    $conn = mysqli_connect('localhost', 'root', '', 'phpcrud');

    if(isset($_POST['id'])){
        $id = $_POST['id'];
        $sql = "DELETE FROM students WHERE id='$id'";
        $run = mysqli_query($conn, $sql);
    
        if($run){
            echo 1;
        }else{
            echo 0;

        }

    }
?>