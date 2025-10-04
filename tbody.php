<?php
include 'koneksi.php';
include 'helper_statusmotor.php';
date_default_timezone_set('Asia/Jakarta');

$max_items = 100;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$items_per_page = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;

$subquery = "SELECT * FROM tsensor ORDER BY id_sensor DESC LIMIT $max_items";
$tampil = mysqli_query($koneksi, $subquery);

if (!$tampil) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$data_array = [];
while ($row = mysqli_fetch_assoc($tampil)) {
    $data_array[] = $row;
}

$total_items = count($data_array);
$start_index = ($page - 1) * $items_per_page;
$paginated_data = array_slice($data_array, $start_index, $items_per_page);
$no = $start_index + 1;

foreach ($paginated_data as $data) {
    echo "<tr class='text-center'>
            <td>{$no}</td>
            <td>" . date('d-m-Y', strtotime($data['tanggal'])) . "</td>
            <td>" . date('H:i:s', strtotime($data['tanggal'])) . "</td>
            <td>{$data['suhu']}</td>
            <td>{$data['getaran']}</td>
            <td>{$data['arus']}</td>
            <td>" . getStatusMotor($data['suhu'], $data['getaran'], $data['arus']) . "</td>
        </tr>";
    $no++;
}
?>
