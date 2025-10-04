<?php
// Panggil koneksi database
include "koneksi.php";

// Fungsi untuk menangani pengunggahan file
function uploadFile($inputName, $folder = "gambar/") {
    $fileGambar = $_FILES[$inputName]['name'];
    $tempName = $_FILES[$inputName]['tmp_name'];
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($fileGambar, PATHINFO_EXTENSION));

    // Validasi file gambar
    if ($fileGambar != "") {
        // Periksa ukuran file (maksimal 5MB)
        if ($_FILES[$inputName]['size'] > 5000000) {
            echo "Ukuran file terlalu besar. Maksimal 5MB.";
            return false;
        }

        // Periksa format file
        if (!in_array($fileType, ["jpg", "png", "jpeg"])) {
            echo "Hanya file JPG, JPEG, dan PNG yang diperbolehkan.";
            return false;
        }

        // Pindahkan file ke folder tujuan dengan nama unik
        $filePath = $folder . uniqid() . "_" . basename($fileGambar);
        if (move_uploaded_file($tempName, $filePath)) {
            return $filePath;
        } else {
            echo "<script>alert('Terjadi kesalahan saat mengunggah file.');</script>";
            return false;
        }
    }

    return ""; // Jika tidak ada gambar yang diunggah
}
// Ambil data dari database
$query = "SELECT * FROM tmotor ORDER BY id_mtr DESC";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<div class='row'>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='col-md-4'>";
        echo "<div class='card mb-3'>";

        // Menampilkan gambar
        if (!empty($row['tgambar'])) {
            echo "<img src='" . htmlspecialchars($row['gambar']) . "' class='card-img-top' alt='Gambar Motor'>";
        } else {
            echo "<img src='default-image.jpg' class='card-img-top' alt='Default Image'>";
        }

        // Informasi lainnya
        echo "<div class='card-body'>";
        echo "<h5 class='card-title'>Tipe Motor" . htmlspecialchars($row['tipe_motor']) . "</h5>";
        echo "<p class='card-text'>No Seri: " . htmlspecialchars($row['no_seri']) . "</p>";
        echo "<p class='card-text'>Tahun Produksi: " . htmlspecialchars($row['tahun_produksi']) . "</p>";
        echo "<p class='card-text'>RPM: " . htmlspecialchars($row['rpm']) . "</p>";
        echo "<p class='card-text'>Kapasitas Daya: " . htmlspecialchars($row['kapasitas_daya']) . "</p>";
        echo "<p class='card-text'>Suhu Maksimum: " . htmlspecialchars($row['suhu_maksimum']) . "</p>";
        echo "<p class='card-text'>Arus Maksimum: " . htmlspecialchars($row['arus_maksimum']) . "</p>";
        echo "<p class='card-text'>Getaran Maksimum: " . htmlspecialchars($row['getaran_maksimum']) . "</p>";
        echo "<p class='card-text'>Perusahaan: " . htmlspecialchars($row['perusahaan']) . "</p>";
        
        }
    echo "</div>";
} else {
    echo "<p>Data tidak ditemukan.</p>";
}
// Proses untuk menyimpan data
if (isset($_POST['bsimpan'])) {
    $tgl_upload = $_POST['ttgl_upload'];
    $no_seri = $_POST['tno_seri'];
    $tahun_produksi = $_POST['ttahun_produksi'];
    $tipe_motor = $_POST['ttipe_motor'];
    $rpm = $_POST['trpm'];
    $kapasitas_daya = $_POST['tkapasitas_daya'];
    $suhu_maksimum = $_POST['tsuhu_maksimum'];
    $arus_maksimum = $_POST['tarus_maksimum'];
    $getaran_maksimum = $_POST['tgetaran_maksimum'];
    $perusahaan = $_POST['tperusahaan'];

    $filePath = uploadFile('tgambar');

    if ($filePath !== false) {
        $query = "INSERT INTO tmotor 
                    (tgl_upload, no_seri, tahun_produksi, tipe_motor, rpm, kapasitas_daya, suhu_maksimum, arus_maksimum, getaran_maksimum, perusahaan, gambar) 
                  VALUES 
                    ('$tgl_upload', '$no_seri', '$tahun_produksi', '$tipe_motor', '$rpm', '$kapasitas_daya', '$suhu_maksimum', '$arus_maksimum', '$getaran_maksimum', '$perusahaan', '$filePath')";

        if (mysqli_query($koneksi, $query)) {
            echo "<script>
            alert('Simpan data Sukses!');
            document.location='entridata.php';
            </script>";
        } else {
            echo "<script>
            alert('Simpan data Gagal!');
            document.location='entridata.php';
            </script>";
        }
    }
}

// Proses untuk mengubah data
if (isset($_POST['bubah'])) {
    $id_mtr = $_POST['id_mtr'];
    $tgl_upload = $_POST['ttgl_upload'];
    $no_seri = $_POST['tno_seri'];
    $tahun_produksi = $_POST['ttahun_produksi'];
    $tipe_motor = $_POST['ttipe_motor'];
    $rpm = $_POST['trpm'];
    $kapasitas_daya = $_POST['tkapasitas_daya'];
    $suhu_maksimum = $_POST['tsuhu_maksimum'];
    $arus_maksimum = $_POST['tarus_maksimum'];
    $getaran_maksimum = $_POST['tgetaran_maksimum'];
    $perusahaan = $_POST['tperusahaan'];

    $filePath = uploadFile('tgambar');

    if ($filePath !== false && $filePath != "") {
        // Jika ada file baru, update semua kolom termasuk gambar
        $query = "UPDATE tmotor SET 
                    tgl_upload = '$tgl_upload', 
                    no_seri = '$no_seri', 
                    tahun_produksi = '$tahun_produksi', 
                    tipe_motor = '$tipe_motor', 
                    rpm = '$rpm', 
                    kapasitas_daya = '$kapasitas_daya', 
                    suhu_maksimum = '$suhu_maksimum', 
                    arus_maksimum = '$arus_maksimum', 
                    getaran_maksimum = '$getaran_maksimum', 
                    perusahaan = '$perusahaan', 
                    gambar = '$filePath' 
                  WHERE id_mtr = '$id_mtr'";
    } else {
        // Jika tidak ada file baru, update kolom selain gambar
        $query = "UPDATE tmotor SET 
                    tgl_upload = '$tgl_upload', 
                    no_seri = '$no_seri', 
                    tahun_produksi = '$tahun_produksi', 
                    tipe_motor = '$tipe_motor', 
                    rpm = '$rpm', 
                    kapasitas_daya = '$kapasitas_daya', 
                    suhu_maksimum = '$suhu_maksimum', 
                    arus_maksimum = '$arus_maksimum', 
                    getaran_maksimum = '$getaran_maksimum', 
                    perusahaan = '$perusahaan' 
                  WHERE id_mtr = '$id_mtr'";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
        alert('Ubah data Sukses!');
        document.location='entridata.php';
        </script>";
    } else {
        echo "<script>
        alert('Ubah data Gagal!');
        document.location='entridata.php';
        </script>";
    }
}

// Proses untuk menghapus data
if (isset($_POST['bhapus'])) {
    $id_mtr = $_POST['id_mtr'];

    // Ambil informasi file gambar berdasarkan id_mtr
    $queryGetFile = "SELECT gambar FROM tmotor WHERE id_mtr = '$id_mtr'";
    $result = mysqli_query($koneksi, $queryGetFile);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $filePath = $row['gambar'];

        // Jika file gambar ada, hapus file dari folder
        if ($filePath && file_exists($filePath)) {
            unlink($filePath);
        }

        // Hapus data dari database
        $query = "DELETE FROM tmotor WHERE id_mtr = '$id_mtr'";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
            alert('Hapus data Sukses!');
            document.location='entridata.php';
            </script>";
        } else {
            echo "<script>
            alert('Hapus data Gagal!');
            document.location='entridata.php';
            </script>";
        }
    } else {
        echo "<script>
        alert('Data tidak ditemukan!');
        document.location='entridata.php';
        </script>";
    }
}
// Fungsi tombol RUN
if (isset($_GET['brun'])) {
    // Pastikan ID diterima
    if (isset($_GET['id_mtr']) && !empty($_GET['id_mtr'])) {
        $id_mtr = mysqli_real_escape_string($koneksi, $_GET['id_mtr']);

        // Query untuk memastikan data ada
        $query = mysqli_query($koneksi, "SELECT * FROM tmotor WHERE id_mtr = '$id_mtr'");
        if (mysqli_num_rows($query) > 0) {
            // Simpan id_mtr ke session
            $_SESSION['last_id_mtr'] = $id_mtr;

            // Redirect ke run.php dengan id_mtr yang sesuai
            header("Location: run.php?id_mtr=$id_mtr");
                       
        } else {
            echo "Data tidak ditemukan.";
        }
    } else {
        echo "ID tidak valid.";
    }
}



session_start(); // Mulai session
// Ambil id_mtr terakhir dari session jika tidak ada GET
if (!isset($_GET['id_mtr']) && isset($_SESSION['last_id_mtr'])) {
    $id_mtr = $_SESSION['last_id_mtr'];

    // Query untuk mendapatkan data berdasarkan id_mtr terakhir
    $query = mysqli_query($koneksi, "SELECT * FROM tmotor WHERE id_mtr = '$id_mtr'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
    } else {
        echo "Data terakhir tidak ditemukan.";
    }
} elseif (isset($_GET['id_mtr'])) {
    $id_mtr = $_GET['id_mtr'];

    // Query untuk mendapatkan data berdasarkan id_mtr dari GET
    $query = mysqli_query($koneksi, "SELECT * FROM tmotor WHERE id_mtr = '$id_mtr'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "Silakan pilih data dari laman Entri Data.";
}
?>


<?php
// Koneksi database
include "koneksi.php";

// Ambil parameter limit dari URL (default ke 10 jika tidak ada)
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;

// Validasi limit untuk mencegah input tidak valid
if (!in_array($limit, [10, 25, 50])) {
    $limit = 10;
}

// Query database dengan LIMIT
$query = "SELECT * FROM tmotor ORDER BY id_mtr DESC LIMIT $limit";
$tampil = mysqli_query($koneksi, $query);
?>

<?php
// Menggunakan URL dinamis
$runUrl = "run.php?id_mtr=" . $id_mtr . "&brun=true";
?>