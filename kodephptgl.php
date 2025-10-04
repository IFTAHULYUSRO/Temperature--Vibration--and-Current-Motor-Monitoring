<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbcrud_modal"; // Nama database Anda
// Membuat koneksi
$conn = mysqli_connect($servername, $username, $password, $dbname);

date_default_timezone_set('Asia/Jakarta');

// Mengecek koneksi
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Mengecek apakah parameter datetime ada dalam URL
if (isset($_GET['datetime'])) {
    // Mengambil nilai datetime dari URL
    $datetime = $_GET['datetime'];

    // Menyiapkan query untuk memilih data berdasarkan tanggal dan waktu
    $query = "SELECT * FROM tsensor WHERE tanggal >= '$datetime' ORDER BY tanggal ASC";
} else {
    // Query default jika tidak ada filter
    $query = "SELECT * FROM tsensor ORDER BY tanggal ASC";
}

// Menjalankan query
$result = mysqli_query($conn, $query);

// Mengecek hasil query
if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>