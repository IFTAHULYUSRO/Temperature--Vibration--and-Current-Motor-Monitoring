<?php
// Koneksi database
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Entri Data - Masukkan data Motor</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"
        rel="stylesheet">
        <!-- Tambahkan pustaka DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-cogs"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Monitoring Motor <sup>IOT</sup></div>
            </a>



            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <!-- Nav Item - Entri Data -->
            <li class="nav-item active">
                <a class="nav-link" href="entridata.php">
                    <i class="fas fa-fw fa-plus"></i>
                    <span>Entri Data</span>
                </a>
            </li>

            <!-- Nav Item - RUN -->
            <li class="nav-item">
                <a class="nav-link" href="run.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>RUN</span></a>
            </li>

            <!-- Nav Item - Laporan -->
            <li class="nav-item">
                <a class="nav-link" href="laporan.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Laporan</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Teks Entri Data di kiri -->
                    <div class="d-flex align-items-center justify-content-between"
                        style="height: 100px; width: 100%; padding-left: 20px;">
                        <h1 class="h3 mb-0 text-gray-800" style="flex-grow: 1; margin: 0;">Entri Data</h1>
                    </div>

                </nav>
                <!-- End of Topbar -->

                <!-- CRUD -->
                <div class="card mt-3">
                    <h5 class="card-header bg-primary text-white">
                        Data Motor
                    </h5>
                    <div class="card-body">
                        <!-- Baris untuk tombol dan search -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <!-- Bagian Kiri: Tambah data dan Dropdown -->
                            <div class="d-flex align-items-center">
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-success me-3" data-bs-toggle="modal"
                                    data-bs-target="#modalTambah">
                                    Tambah data
                                </button>

                                <!-- Dropdown untuk memilih jumlah baris -->
                                <form method="GET" class="d-inline-flex align-items-center">
                                    <span class="me-2">Tampilkan:</span>
                                    <select class="form-select" name="limit" onchange="this.form.submit()"
                                        style="width: auto;">
                                        <option value="10" <?= isset($_GET['limit']) && $_GET['limit'] == '10' ? 'selected' : '' ?>>10</option>
                                        <option value="25" <?= isset($_GET['limit']) && $_GET['limit'] == '25' ? 'selected' : '' ?>>25</option>
                                        <option value="50" <?= isset($_GET['limit']) && $_GET['limit'] == '50' ? 'selected' : '' ?>>50</option>
                                    </select>
                                </form>
                            </div>

                            <!-- Bagian Kanan: Search -->
                            <form method="POST" class="d-flex align-items-center">
                                <div class="input-group">
                                    <input type="text" name="tcari"
                                        value="<?= isset($_POST['tcari']) ? htmlspecialchars($_POST['tcari']) : '' ?>"
                                        class="form-control bg-light border-0 small" placeholder="Search for..."
                                        aria-label="Search" aria-describedby="basic-addon2">
                                    <button class="btn btn-primary" type="submit" name="bcari">
                                        <i class="fas fa-search fa-sm"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tambahkan Library Font Awesome -->
                <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
                    rel="stylesheet">


                <!-- Begin Page Tabel -->
                <div style="overflow-x: auto; margin-bottom: 5px;">
                    <table class="table table-bordered table-striped table-hover" text="align-center" id="dataTable">
                        <div style="overflow-y: auto; margin-bottom: 0px; text-align:center;">
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr class="bg-warning text-dark text-center align-middle">
                                        <th>No</th>
                                        <th><span>Tanggal</span><br><span>Upload</span></th>
                                        <th>No. Seri</th>
                                        <th>Gambar</th>
                                        <th><span>Tahun</span><br><span>Produksi</span></th>
                                        <th>Tipe Motor</th>
                                        <th>RPM</th>
                                        <th><span>Kapasitas</span><br><span>Daya</span></th>
                                        <th>Suhu Max</th>
                                        <th>Arus Max</th>
                                        <th>Getaran Max</th>
                                        <th>Perusahaan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    // Persiapan Menampilkan Data
                                    $no = 1;
                                    // Default limit jumlah baris
                                    $limit = 10;

                                    // Jika parameter limit tersedia dari GET, gunakan nilainya
                                    if (isset($_GET['limit']) && is_numeric($_GET['limit'])) {
                                        $limit = (int) $_GET['limit'];
                                    }

                                    // Untuk Pencarian Data
                                    // Jika Tombol Cari di Klik
                                    if (isset($_POST['bcari'])) {
                                        // Mencegah SQL Injection dengan mysqli_real_escape_string
                                        $keyword = mysqli_real_escape_string($koneksi, $_POST['tcari']);
                                        $q = "SELECT * FROM tmotor
                                        WHERE no_seri LIKE '%$keyword%'
                                        OR tipe_motor LIKE '%$keyword%' 
                                        OR perusahaan LIKE '%$keyword%'
                                        ORDER BY id_mtr DESC
                                        LIMIT $limit";

                                    } else {
                                        $q = "SELECT * FROM tmotor ORDER BY id_mtr DESC  LIMIT $limit";
                                    }

                                    // Eksekusi Query SQL
                                    $tampil = mysqli_query($koneksi, $q);

                                    // Debugging Query SQL
                                    if (!$tampil) {
                                        die("Query gagal: " . mysqli_error($koneksi));
                                    }

                                    // Menampilkan Data dalam Tabel
                                    while ($data = mysqli_fetch_array($tampil)):
                                        ?>
                                        <tr class="text-center">
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <?php
                                                // Format tanggal dan waktu tanpa mikrodetik
                                                $tanggal = $data['tgl_upload'];
                                                $formattedDate = date('H:i d-m-Y', strtotime($tanggal));
                                                echo $formattedDate;
                                                ?>
                                            </td>
                                            <td><?= $data['no_seri'] ?></td>
                                            <!-- Menampilkan Gambar di dalam Tabel -->
                                            <td><img src="<?= htmlspecialchars($data['gambar']) ?>" alt="Gambar Motor"
                                                    class="img-fluid rounded"
                                                    style="width: 100%; height: 100px; object-fit: cover;">
                                            </td>
                                            <td><?= $data['tahun_produksi'] ?></td>
                                            <td><?= $data['tipe_motor'] ?></td>
                                            <td><?= $data['rpm'] ?></td>
                                            <td><?= $data['kapasitas_daya'] ?></td>
                                            <td><?= $data['suhu_maksimum'] ?></td>
                                            <td><?= $data['arus_maksimum'] ?></td>
                                            <td><?= $data['getaran_maksimum'] ?></td>
                                            <td><?= $data['perusahaan'] ?></td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Actions">
                                                    <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-pencil-alt"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalUbah<?= $no ?>"></i></a>
                                                    <a href="#" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalHapus<?= $no ?>"></i></a>
                                                    <a href="run.php?id_mtr=<?= $data['id_mtr']; ?>"
                                                        class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                        data-bs-target="#modalRun<?php echo $data['id_mtr'] ?>"><i
                                                            class="fas fa-play"></i></a>
                                                </div>
                                            </td>
                                        </tr>


                                        <!-- Awal Modal UBAH-->
                                        <div class="modal fade" id="modalUbah<?= $no ?>" data-bs-backdrop="static"
                                            data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="staticBackdropLabel">
                                                            Ubah Data Motor</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <form method="POST" action="aksicrud.php" enctype="multipart/form-data">
                                                        <input type="hidden" name="id_mtr" value="<?= $data['id_mtr'] ?>">
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Tanggal dan Waktu
                                                                    Upload</label>
                                                                <input type="datetime-local" class="form-control"
                                                                    name="ttgl_upload"
                                                                    value="<?= $data['tgl_upload'] ?><?= $data['tgl_upload'] ?>">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">No. Seri</label>
                                                                <input type="text" class="form-control" name="tno_seri"
                                                                    value="<?= $data['no_seri'] ?>"
                                                                    placeholder="contoh:023556">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label for="formFile" class="form-label">Masukkan
                                                                    Gambar</label>
                                                                <input class="form-control" type="file" id="formFile"
                                                                    name="tgambar" accept="image/*"
                                                                    value="<?= $data['gambar'] ?>" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Tahun Produksi</label>
                                                                <input type="text" class="form-control"
                                                                    name="ttahun_produksi"
                                                                    value="<?= $data['tahun_produksi'] ?>"
                                                                    placeholder="contoh:2014">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Tipe Motor</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?= $data['tipe_motor'] ?>" name="ttipe_motor"
                                                                    placeholder="contoh:BDCW">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">RPM</label>
                                                                <input type="text" class="form-control" name="trpm"
                                                                    value="<?= $data['rpm'] ?>" placeholder="contoh:2800">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Kapasitas Daya</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?= $data['kapasitas_daya'] ?>"
                                                                    name="tkapasitas_daya" placeholder="contoh:3/4 HP">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Suhu Maksimum</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?= $data['suhu_maksimum'] ?>"
                                                                    name="tsuhu_maksimum" placeholder="contoh: 65°C">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Arus Maksimum</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?= $data['arus_maksimum'] ?>"
                                                                    name="tarus_maksimum" placeholder="contoh: 5 Ampere">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Getaran
                                                                    Maksimum</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?= $data['getaran_maksimum'] ?>"
                                                                    name="tgetaran_maksimum" placeholder="contoh: 3 mm/s">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Perusahaan</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?= $data['perusahaan'] ?>" name="tperusahaan"
                                                                    placeholder="Jiayu co.LTD">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary"
                                                                name="bubah">Ubah</button>
                                                            <button type="button" class="btn btn-danger"
                                                                data-bs-dismiss="modal">Keluar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Akhir Modal UBAH-->

                                        <!-- Awal Modal HAPUS -->
                                        <div class="modal fade" id="modalHapus<?= $no ?>" data-bs-backdrop="static"
                                            data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fs-5" id="staticBackdropLabel">
                                                            Konfirmasi Hapus data motor</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <form method="POST" action="aksicrud.php" enctype="multipart/form-data">
                                                        <input type="hidden" name="id_mtr" value="<?= $data['id_mtr'] ?>">
                                                        <div class="modal-body">
                                                            <h5>Apakah anda yakin akan menghapus data ini? <br>
                                                                <span class="text-danger"><?= $data['no_seri'] ?>
                                                                    - <?= $data['tahun_produksi'] ?> -
                                                                    <?= $data['tipe_motor'] ?></span>
                                                            </h5>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary" name="bhapus">ya
                                                                Hapus saja!</button>
                                                            <button type="button" class="btn btn-danger"
                                                                data-bs-dismiss="modal">Keluar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Akhir Modal Hapus-->


                                        <!-- Awal Modal RUN-->
                                        <div class="modal fade" id="modalRun<?php echo $data['id_mtr'] ?>"
                                            data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                                            aria-labelledby="modalRunLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="modalRunLabel">
                                                            Lanjutkan RUN Data <?= $data['id_mtr']; ?></h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>

                                                    <form method="GET" action="run.php" enctype="multipart/form-data">
                                                        <input type="hidden" name="id_mtr" value="<?= $data['id_mtr'] ?>">
                                                        <div class="modal-body">
                                                            <h5>RUN data ini? <br>
                                                                <span class="text-danger"><?= $data['no_seri'] ?>
                                                                    - <?= $data['tahun_produksi'] ?> -
                                                                    <?= $data['tipe_motor'] ?></span>
                                                            </h5>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary" name="brun">Ya!
                                                                Lakukan RUN Data!</button>
                                                            <button type="button" class="btn btn-danger"
                                                                data-bs-dismiss="modal">Keluar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Akhir Modal RUN-->

                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <!-- Awal Modal TAMBAH -->
                            <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false"
                                tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Form
                                                Data Motor</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="aksicrud.php" enctype="multipart/form-data">
                                                <input type="hidden" name="id_mtr" value="<?= $data['id_mtr'] ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Tanggal dan Waktu
                                                            Upload</label>
                                                        <input type="datetime-local" class="form-control"
                                                            name="ttgl_upload">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">No. Seri</label>
                                                        <input type="text" class="form-control" name="tno_seri"
                                                            placeholder="contoh:023556">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="formFile" class="form-label">Masukkan
                                                            Gambar</label>
                                                        <input class="form-control" type="file" id="formFile"
                                                            name="tgambar">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tahun Produksi</label>
                                                        <input type="text" class="form-control" name="ttahun_produksi"
                                                            placeholder="contoh:2014">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tipe Motor</label>
                                                        <input type="text" class="form-control" name="ttipe_motor"
                                                            placeholder="contoh:BDCW">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">RPM</label>
                                                        <input type="text" class="form-control" name="trpm"
                                                            placeholder="contoh:2800">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Kapasitas Daya</label>
                                                        <input type="text" class="form-control" name="tkapasitas_daya"
                                                            placeholder="contoh:3/4 HP">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Suhu Maksimum</label>
                                                        <input type="text" class="form-control" name="tsuhu_maksimum"
                                                            placeholder="contoh: 65°C">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Arus Maksimum</label>
                                                        <input type="text" class="form-control" name="tarus_maksimum"
                                                            placeholder="contoh: 5 Ampere">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Getaran
                                                            Maksimum</label>
                                                        <input type="text" class="form-control" name="tgetaran_maksimum"
                                                            placeholder="contoh: 3 mm/s">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Perusahaan</label>
                                                        <input type="text" class="form-control" name="tperusahaan"
                                                            placeholder="Jiayu co.LTD">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary"
                                                        name="bsimpan">Simpan</button>
                                                    <button type="button" class="btn btn-danger"
                                                        data-bs-dismiss="modal">Keluar</button>

                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Akhir Modal Tambah-->
                        </div>

                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

    <!-- End of Main Content -->
    <div>
        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Your Website 2025</span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

    <!-- End of Page Wrapper -->
    <div>
        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>


    <!-- Tanggal dan Waktu scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#applyFilter').click(function () {
                // Ambil nilai dari input waktu
                const selectedTime = $('#datetime').val();

                if (selectedTime) {
                    // Kirim waktu ke server menggunakan AJAX
                    $.ajax({
                        url: 'filter_data.php', // Nama file PHP untuk memproses data
                        type: 'POST',
                        data: { datetime: selectedTime },
                        success: function (response) {
                            // Perbarui bagian dashboard dengan data yang diterima
                            $('#dashboard-content').php(response);
                        },
                        error: function () {
                            alert('Gagal memuat data. Silakan coba lagi.');
                        }
                    });
                } else {
                    alert('Harap pilih tanggal dan waktu terlebih dahulu.');
                }
            });
        });
    </script>
    </div>
    <script>
        // Contoh data dummy
        const data = Array.from({ length: 100 }, (_, i) => ({
            no: i + 1,
            data1: `Data ${i + 1} A`,
            data2: `Data ${i + 1} B`
        }));

        // Fungsi untuk merender data ke tabel
        function renderTable(dataSubset) {
            const tableBody = document.querySelector('#dataTable tbody');
            tableBody.innerHTML = ''; // Hapus isi tabel sebelumnya
            dataSubset.forEach(row => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                <td>${row.no}</td>
                <td>${row.data1}</td>
                <td>${row.data2}</td>
            `;
                tableBody.appendChild(tr);
            });
        }

        // Event listener untuk dropdown
        document.getElementById('dropdownButton').addEventListener('change', function () {
            const rowsToShow = parseInt(this.value); // Ambil nilai dropdown
            renderTable(data.slice(0, rowsToShow)); // Render data sesuai jumlah baris
        });

        // Tampilkan data awal (10 baris)
        renderTable(data.slice(0, 10));
    </script>
    </script>
</body>

</html>