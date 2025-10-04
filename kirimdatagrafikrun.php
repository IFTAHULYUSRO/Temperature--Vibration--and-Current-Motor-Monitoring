<?php
date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json');
// Koneksi database
$conn = new mysqli("localhost", "root", "", "dbcrud_modal");

// Ambil parameter
$dataOption = $_GET['dataOption'];
$startDate = $_GET['startDate'];
$endDate = $_GET['endDate'];

// Query data sesuai filter
$query = "SELECT DATE_FORMAT(tanggal, '%Y-%m-%d %H:%i') AS tanggal, suhu, getaran, arus FROM tsensor 
          WHERE tanggal BETWEEN '$startDate' AND '$endDate'";
$result = $conn->query($query);


// Siapkan data
$tanggal = [];
$suhu = [];
$getaran = [];
$arus = [];

while ($row = $result->fetch_assoc()) {
    $tanggal[] = $row['tanggal'];
    $suhu[] = ($dataOption === 'suhu' || $dataOption === 'all') ? $row['suhu'] : null;
    $getaran[] = ($dataOption === 'getaran' || $dataOption === 'all') ? $row['getaran'] : null;
    $arus[] = ($dataOption === 'arus' || $dataOption === 'all') ? $row['arus'] : null;
}


// Kirim data dalam format JSON
echo json_encode(['tanggal' => $tanggal, 'suhu' => $suhu, 'getaran' => $getaran, 'arus' => $arus]);
?>
