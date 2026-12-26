<?php
$conn = mysqli_connect("localhost", "root", "", "brightshine");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>