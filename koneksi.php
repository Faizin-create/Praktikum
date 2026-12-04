<?php
$host = "localhost";
$user = "root";
$pass = ""; // user bawaan XAMPP
$db = "db_praktikum"; // nama database

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
