<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'dbc.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$connection) {
        die("error|Connection Failed: " . mysqli_connect_error());
    }

    $yacht_id = mysqli_real_escape_string($connection, $_POST['selected_yacht_id']);
    $pkg_id   = mysqli_real_escape_string($connection, $_POST['selected_package_id']);
    $name     = mysqli_real_escape_string($connection, $_POST['full_name']);
    $email    = mysqli_real_escape_string($connection, $_POST['email']);
    $phone    = mysqli_real_escape_string($connection, $_POST['phone']);
    $cnic     = mysqli_real_escape_string($connection, $_POST['cnic']);
    $date     = mysqli_real_escape_string($connection, $_POST['date']);
    $guests   = mysqli_real_escape_string($connection, $_POST['guest']);
    $msg      = mysqli_real_escape_string($connection, $_POST['message']);

    $sql = "INSERT INTO bookings (yacht_id, package_id, full_name, email, phone, cnic, check_in, guests, message, total) 
            VALUES ('$yacht_id', '$pkg_id', '$name', '$email', '$phone', '$cnic', '$date', '$guests', '$msg', '0')";

    if (mysqli_query($connection, $sql)) {
        $last_id = mysqli_insert_id($connection);
        echo "success|" . $last_id; 
    } else {
        echo "error|" . mysqli_error($connection);
    }
}
?>