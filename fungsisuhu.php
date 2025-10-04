<?php
include 'koneksi.php';

$query  = "SELECT suhu FROM tsensor ORDER BY id_sensor DESC LIMIT 1";
$result = mysqli_query($koneksi,$query);
$row    = mysqli_fetch_assoc($result);

if ($row) {
    $suhu = (float)$row['suhu'];

    /* Hitung status */
    function getStatusSuhu($t){
        if ($t <= 40) return "Aman";
        if ($t > 40 && $t <= 75) return "Awas";
        if ($t > 75 && $t <= 80) return "Panas";
        if ($t > 80) return "Overheat";
        return "??";
    }
    $status = getStatusSuhu($suhu);

    /* Kembalikan sebagai JSON */
    header('Content-Type: application/json');
    echo json_encode([
        "suhu"   => $suhu,
        "status" => $status
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        "error" => "Empty data"
    ]);
}
?>