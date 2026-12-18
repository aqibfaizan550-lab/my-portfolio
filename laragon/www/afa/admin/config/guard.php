<?php
session_start();

if (!isset($_SESSION['is_valid']) || $_SESSION['is_valid'] !== true) {
    header("Location: index.php");
    exit();
}
?>
