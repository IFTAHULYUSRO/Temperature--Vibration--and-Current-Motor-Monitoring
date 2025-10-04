<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil data getaran terbaru dari database
$query = "SELECT getaran FROM tsensor ORDER BY id_sensor DESC LIMIT 1";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $getaran = floatval($row['getaran']); // Pastikan float

    // Fungsi untuk menentukan status getaran
    function getStatusGetaran($getaran)
    {
        if ($getaran < 1.8) {
            return "Aman";              // Good
        } elseif ($getaran < 2.8) {
            return "Awas";         // Satisfactory
        } elseif ($getaran < 7.1) {
            return "Bahaya";           // Unsatisfactory
        } else {
            return "Kritis";           // Unacceptable
        }
    }

    $status = getStatusGetaran($getaran);

    // Kirim JSON ke frontend
    echo json_encode([
        "getaran" => $getaran,
        "status" => $status
    ]);
} else {
    echo json_encode([
        "error" => "Empty data"
    ]);
}
?>
