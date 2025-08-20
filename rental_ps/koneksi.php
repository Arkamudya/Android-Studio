<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "rental_ps";  // Pastikan nama database benar

$koneksi = new mysqli($host, $user, $pass, $db);

// Set charset untuk menghindari masalah encoding
$koneksi->set_charset("utf8mb4");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>