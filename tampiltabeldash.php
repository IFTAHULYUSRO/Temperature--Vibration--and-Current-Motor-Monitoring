<?php
include 'koneksi.php';
include 'helper_statusmotor.php';

$query = "SELECT * FROM tsensor ORDER BY tanggal DESC LIMIT 100";
$result = mysqli_query($koneksi, $query);

$no = 1;
while ($data = mysqli_fetch_assoc($result)) {
    echo '<tr class="text-center">';
    echo '<td>' . $no++ . '</td>';
    echo '<td>' . date('d-m-Y', strtotime($data['tanggal'])) . '</td>';
    echo '<td>' . date('H:i:s', strtotime($data['tanggal'])) . '</td>';
    echo '<td>' . $data['suhu'] . '</td>';
    echo '<td>' . $data['getaran'] . '</td>';
    echo '<td>' . $data['arus'] . '</td>';
    echo '<td>' . getStatusMotor($data['suhu'], $data['getaran'], $data['arus']) . '</td>';
    echo '</tr>';
}
?>
