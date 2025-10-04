<?php
include 'koneksi.php';

$query = "SELECT DATE_FORMAT(tanggal, '%Y-%m-%d %H:%i') AS tanggal, suhu, getaran, arus FROM tsensor ORDER BY tanggal ASC";
$result = mysqli_query($koneksi, $query);

$waktu = [];
$suhu = [];
$getaran = [];
$arus = [];

while ($row = mysqli_fetch_assoc($result)) {
    $waktu[] = $row['tanggal'];
    $suhu[] = $row['suhu'];
    $getaran[] = $row['getaran'];
    $arus[] = $row['arus'];
}

$totalData = count($waktu);
$limit = 10;

if ($totalData > $limit) {
    $waktu = array_slice($waktu, -$limit);
    $suhu = array_slice($suhu, -$limit);
    $getaran = array_slice($getaran, -$limit);
    $arus = array_slice($arus, -$limit);
}

echo json_encode([
    "waktu" => $waktu,
    "suhu" => $suhu,
    "getaran" => $getaran,
    "arus" => $arus
]);
?>
