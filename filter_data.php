<?php
// Koneksi ke database
include 'koneksi.php'; // Pastikan file koneksi database benar

// Ambil waktu dari request
if (isset($_POST['datetime'])) {
    $datetime = $_POST['datetime'];

    // Query untuk mengambil data sesuai waktu
    $query = "SELECT * FROM tmotor WHERE datetime_column <= ? ORDER BY datetime_column DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $datetime);
    $stmt->execute();
    $result = $stmt->get_result();

    // Tampilkan data (status, cards, grafik, dll)
    while ($row = $result->fetch_assoc()) {
        // Format output sesuai kebutuhan
        echo "<div class='card mb-3'>";
        echo "<h5>" . $row['status'] . "</h5>";
        echo "<p>" . $row['value'] . "</p>";
        echo "</div>";
    }
} else {
    echo "Data tidak ditemukan.";
}

?>
