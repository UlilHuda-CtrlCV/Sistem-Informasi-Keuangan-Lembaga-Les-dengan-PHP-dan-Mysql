<?php
$host = "localhost";
$user = "root"; // default XAMPP
$pass = "";     // default XAMPP
$db   = "sisuang";

// Koneksi ke MySQL
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
