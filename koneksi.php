<?php
// Koneksi Database
$host = "localhost";
$user = "root";
$password = "";
$database = "dbcrud_modal";


// Buat Koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
