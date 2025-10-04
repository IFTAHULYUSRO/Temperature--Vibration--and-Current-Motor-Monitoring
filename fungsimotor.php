<?php
header('Content-Type: application/json'); // HARUS sebelum output

include 'koneksi.php';
include 'helper_statusmotor.php';

$query  = "SELECT suhu, getaran, arus FROM tsensor ORDER BY id_sensor DESC LIMIT 1";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $suhu = (float)$row['suhu'];
    $getaran = (float)$row['getaran'];
    $arus = (float)$row['arus'];

    echo json_encode([
        "status" => getStatusMotor($suhu, $getaran, $arus)
    ]);
} else {
    echo json_encode([
        "status" => "Empty data"
    ]);
}
?>
