<?php
include 'config.php';

$id = $_GET['id'];

$query = "DELETE FROM students WHERE id=$id";
mysqli_query($conn, $query);

echo "<script>alert('Student Deleted'); window.location='index.php';</script>";
?>
