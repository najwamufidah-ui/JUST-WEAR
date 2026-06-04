<?php
$host = 'localhost';
$user = 'root';
$password = ''; // Update with your database password
$database = 'ecommerce_db'; // Update with your database name

$con = mysqli_connect("localhost", "root", "", "ecommerce_db");

if (!$con) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
