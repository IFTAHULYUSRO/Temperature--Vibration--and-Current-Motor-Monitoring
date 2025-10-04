<?php
include 'koneksi.php';
header('Content-Type: application/json');
date_default_timezone_set('Asia/Jakarta');


if (
    isset($_GET['suhu'], $_GET['getaran'], $_GET['arus']) &&
    $_GET['suhu'] !== null && $_GET['getaran'] !== null && $_GET['arus'] !== null &&
    is_numeric($_GET['suhu']) && is_numeric($_GET['getaran']) && is_numeric($_GET['arus'])
)
{
    $suhu = floatval($_GET['suhu']);
    $getaran = floatval($_GET['getaran']);
    $arus = floatval($_GET['arus']);

    // Ambil id_mtr terakhir
    $motor = mysqli_query($koneksi, "SELECT id_mtr FROM tmotor ORDER BY id_mtr DESC LIMIT 1");
    if ($motor && $row = mysqli_fetch_assoc($motor)) {
        $id_mtr = $row['id_mtr'];

        $tanggal = date('Y-m-d H:i:s');
        $query = "INSERT INTO tsensor (id_mtr, tanggal, suhu, getaran, arus) VALUES ('$id_mtr', '$tanggal', '$suhu', '$getaran', '$arus')";
        
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil disimpan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal simpan data: ' . mysqli_error($koneksi)]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Motor tidak ditemukan']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap']);
}

mysqli_close($koneksi);
?>
