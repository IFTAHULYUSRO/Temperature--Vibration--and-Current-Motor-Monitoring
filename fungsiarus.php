<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil data arus terbaru dari database
$query = "SELECT arus FROM tsensor ORDER BY id_sensor DESC LIMIT 1";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $arus = floatval($row['arus']); // pastikan dalam format float

    // Fungsi untuk menentukan status arus
    function getStatusArus($arus)
    {
        if ($arus <= 2.36) {
            return "aman";
        } elseif ($arus <= 3.54) {
            return "awas";
        } elseif ($arus <= 4.72) {
            return "tinggi";
        } else {
            return "kritis"; // Nilai arus lebih dari 1.8, status "kritis" akan dikembalikan
        }
    }

    $status = getStatusArus($arus);

    // Kirim hasil dalam format JSON
    echo json_encode([
        "arus" => $arus,
        "status" => $status
    ]);
} else {
    echo json_encode([
        "error" => "Empty data"
    ]);
}
?>
