<?php
$host = "localhost";
$user = "root";     // default phpmyadmin
$pass = "";         // kosong jika tidak memakai password
$db   = "ecommerce_db";  // nama database

$conn = new mysqli($host, $user, $pass, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
