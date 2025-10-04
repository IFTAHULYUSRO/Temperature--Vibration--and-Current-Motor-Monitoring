<?php include "koneksi.php"; ?>
<!-- Kode HTML -->
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>RUN - Spesifikasi dan Grafik</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <!-- File CSS Anda -->
    <link href="style.css" rel="stylesheet">

    <!-- Tambahkan di head -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@400;500&display=swap"
        rel="stylesheet">



    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <li><a class="sidebar-brand auto align-items-center" href="index.php">
                    <div class="sidebar-brand-icon rotate-n-2"><i class="fas fa-cogs"><span
                                class="sidebar-brand-text mx-2 align-text-center">Monitoring Motor <sup>IOT</sup></span>
                        </i></div>
                </a></li>



            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <!-- Nav Item - Entri Data -->
            <li class="nav-item">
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


                    <!-- Teks RUN di kiri, diperbaiki agar tidak terlalu menempel -->
                    <div class="d-flex align-items-center justify-content-between"
                        style="height: 100px; width: 100%; padding-left: 15px;">
                        <h1 class="h3 mb-0 text-gray-900" style="flex-grow: 1; margin: 0;">RUN</h1>
                    </div>
                </nav>
                <!-- End of Topbar -->


                <!-- RUN -->
                <div class="container-fluid">
                    <h1 class="h3 mb-1 text-gray-800 text-left">Spesifikasi Motor</h1>
                    <div class="container my-2 mt-2 mb-2">
                        <!-- Awal CARD Spesifikasi Motor -->
                        <div class="card-body shadow mb-1">
                            <div class="row">
                                <div class="card-header bg-primary text-white text-center">
                                    <h5 class="mb-0">Data Spesifikasi Motor</h5>
                                </div>
                                <?php
                                include 'koneksi.php';
                                $id_mtr = 'id_mtr';

                                if (isset($_GET['id_mtr']) && !empty($_GET['id_mtr'])) {
                                    $id_mtr = mysqli_real_escape_string($koneksi, $_GET['id_mtr']);
                                } elseif (isset($_POST['brun']) && !empty($_POST['brun'])) {
                                    $id_mtr = mysqli_real_escape_string($koneksi, $_POST['brun']);
                                } else {
                                    echo "<p class='text-danger'>ID tidak valid. Silakan pilih data dan Tekan RUN dari laman Entri Data!</p>";
                                }

                                $query = mysqli_query($koneksi, "SELECT * FROM tmotor WHERE id_mtr = '$id_mtr'");

                                if (mysqli_num_rows($query) > 0) {
                                    $data = mysqli_fetch_array($query);
                                    ?>
                                    <!-- Konten -->
                                    <div style="display: flex; flex-wrap: wrap; padding: 15px;">
                                        <!-- Kolom Kiri: Spesifikasi -->
                                        <div style="flex: 2; padding-left: 30px;">
                                            <table style="width: 100%; border-collapse: collapse; font-size: 18px;">
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        Tanggal Upload</td>
                                                    <td style=" text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['tgl_upload']) ? date('H:i d-m-Y', strtotime($data['tgl_upload'])) : 'Data tidak tersedia'; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        No. Seri</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['no_seri']) ? htmlspecialchars($data['no_seri']) : 'Data tidak tersedia'; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        Tahun Produksi</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['tahun_produksi']) ? htmlspecialchars($data['tahun_produksi']) : 'Data tidak tersedia'; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        Tipe Motor</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['tipe_motor']) ? htmlspecialchars($data['tipe_motor']) : 'Data tidak tersedia'; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        RPM</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['rpm']) ? htmlspecialchars($data['rpm']) : 'Data tidak tersedia'; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        Kapasitas Daya</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['kapasitas_daya']) ? htmlspecialchars($data['kapasitas_daya']) : 'Data tidak tersedia'; ?>
                                                        HP
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        Suhu Maksimum</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['suhu_maksimum']) ? htmlspecialchars($data['suhu_maksimum']) : 'Data tidak tersedia'; ?>
                                                        °C
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        Getaran Maksimum</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['getaran_maksimum']) ? htmlspecialchars($data['getaran_maksimum']) : 'Data tidak tersedia'; ?>
                                                        mm/s
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        Arus Maksimum</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['arus_maksimum']) ? htmlspecialchars($data['arus_maksimum']) : 'Data tidak tersedia'; ?>
                                                        Ampere
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-weight: bold; text-align: left; padding: 2px 6px;">
                                                        Perusahaan</td>
                                                    <td style="text-align: left; padding: 2px 6px;">:
                                                        <?= isset($data['perusahaan']) ? htmlspecialchars($data['perusahaan']) : 'Data tidak tersedia'; ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>



                                        <!-- Kolom Kanan: Gambar -->
                                        <div style="flex: 1.5; text-align: center; padding-left: 30px; position: relative;">
                                            <div
                                                style="border: 1px solid #ddd; padding: 10px; border-radius: 5px; margin-top: 20px;">
                                                <!-- Gambar: tidak pakai <a>, tapi pakai onclick untuk modal -->
                                                <img onclick="openModal('<?= htmlspecialchars($data['gambar']) ?>')"
                                                    src="<?= htmlspecialchars($data['gambar']) ?>"
                                                    class="figure-img img-fluid rounded" alt="Gambar Motor"
                                                    style="max-width: 100%; height: auto; object-fit: contain; border-radius: 10px; max-height: 320px; cursor: zoom-in;">

                                                <!-- Box tipe motor -->
                                                <div
                                                    style="margin-top: 10px; background-color: #007bff; color: white; padding: 8px; border-radius: 5px; width: 100%; display: block; text-align: center;">
                                                    <strong>Tipe Motor:</strong>
                                                    <?= isset($data['tipe_motor']) ? htmlspecialchars($data['tipe_motor']) : 'Gambar Motor'; ?>
                                                </div>

                                            </div>
                                        </div>

                                        <!-- Modal custom -->
                                        <div id="myModal" class="modal">
                                            <div class="modal-content-wrapper" style="position: relative; display: flex; align-items: flex-start; justify-content: center; padding-top: 0;">
                                                <div style="position: relative; display: inline-block;">
                                                    <span class="close" onclick="closeModal()" style="position: absolute; top: 8px; right: 8px;">&times;</span>
                                                    <img class="modal-content zoom-draggable" id="img01" src="" style="display: block;">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- STYLE untuk modal -->
                                        <style>
                                            .modal {
                                                display: none;
                                                position: fixed;
                                                z-index: 9999;
                                                left: 0;
                                                top: 0;
                                                width: 100%;
                                                height: 100%;
                                                background: rgba(0, 0, 0, 0.8);
                                                align-items: center;
                                                justify-content: center;
                                            }

                                            .modal-content-wrapper {
                                                position: relative;
                                                display: flex;
                                                align-items: flex-start;
                                                justify-content: center;
                                                max-width: 100vw;
                                                max-height: 100vh;
                                                padding-top: 0;
                                            }

                                            .modal-content {
                                                display: block;
                                                width: auto;
                                                height: auto;
                                                border-radius: 10px;
                                                object-fit: contain;
                                                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.5);
                                                transition: transform 0.15s cubic-bezier(.4,2,.6,1);
                                                max-width: 90vw;
                                                max-height: 90vh;
                                                margin: 0 auto;
                                            }

                                            .zoom-draggable {
                                                cursor: zoom-in;
                                                user-select: none;
                                            }

                                            .zoom-draggable:active {
                                                cursor: zoom-in;
                                            }

                                            /* Close button di pojok kanan atas modal */
                                            /* .close {
                                                position: fixed;
                                                top: 32px;
                                                right: 48px;
                                                color: white;
                                                background-color: rgba(0, 0, 0, 0.5);
                                                border: none;
                                                border-radius: 50%;
                                                width: 40px;
                                                height: 40px;
                                                font-size: 28px;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                cursor: pointer;
                                                z-index: 10001;
                                                line-height: 1;
                                                padding: 0;
                                                transition: 0.3s;
                                                box-shadow: 0 2px 8px rgba(0,0,0,0.3);
                                            } */

                                            .close:hover {
                                                background-color: rgba(255, 255, 255, 0.9);
                                                color: black;
                                            }
                                        </style>
                                        <!-- SCRIPT -->
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function () {
                                                let zoomLevel = 1;
                                                const img = document.getElementById("img01");

                                                function openModal(src) {
                                                    zoomLevel = 1;
                                                    img.style.transform = "none";
                                                    img.src = src;
                                                    document.getElementById("myModal").style.display = "flex";
                                                }

                                                function closeModal() {
                                                    document.getElementById("myModal").style.display = "none";
                                                    zoomLevel = 1;
                                                    img.style.transform = "none";
                                                }

                                                window.openModal = openModal;
                                                window.closeModal = closeModal;

                                                // ZOOM pakai scroll, lebih halus dan tidak terlalu cepat
                                                img.addEventListener('wheel', function (e) {
                                                    e.preventDefault();
                                                    const zoomStep = 0.12;
                                                    if (e.deltaY < 0) {
                                                        zoomLevel += zoomStep;
                                                    } else {
                                                        zoomLevel -= zoomStep;
                                                    }
                                                    zoomLevel = Math.min(Math.max(zoomLevel, 1), 5);
                                                    img.style.transform = `scale(${zoomLevel})`;
                                                }, { passive: false });

                                                // Touchpad pinch zoom (gesture) support
                                                let lastDistance = null;
                                                img.addEventListener('touchmove', function (e) {
                                                    if (e.touches.length === 2) {
                                                        e.preventDefault();
                                                        const dx = e.touches[0].clientX - e.touches[1].clientX;
                                                        const dy = e.touches[0].clientY - e.touches[1].clientY;
                                                        const distance = Math.sqrt(dx * dx + dy * dy);
                                                        if (lastDistance) {
                                                            let delta = distance - lastDistance;
                                                            zoomLevel += delta * 0.004;
                                                            zoomLevel = Math.min(Math.max(zoomLevel, 1), 5);
                                                            img.style.transform = `scale(${zoomLevel})`;
                                                        }
                                                        lastDistance = distance;
                                                    }
                                                }, { passive: false });
                                                img.addEventListener('touchend', function (e) {
                                                    if (e.touches.length < 2) lastDistance = null;
                                                });

                                                // Double tap untuk zoom out
                                                let lastTap = 0;
                                                img.addEventListener('touchend', function (e) {
                                                    const now = new Date().getTime();
                                                    if (e.touches.length === 0 && e.changedTouches.length === 1) {
                                                        if (now - lastTap < 350) {
                                                            zoomLevel = 1;
                                                            img.style.transform = "none";
                                                        }
                                                        lastTap = now;
                                                    }
                                                });

                                                // Tutup modal jika klik luar gambar
                                                window.onclick = function (event) {
                                                    var modal = document.getElementById('myModal');
                                                    if (event.target === modal) {
                                                        closeModal();
                                                    }
                                                };
                                            });
                                        </script>



                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Akhir CARD Spesifikasi Motor -->

                    <!--Awal Select Tanggal -->
                    <div class="card-body">
                        <div class="row">
                            <?php
                            include 'koneksi.php'; // Hubungkan ke database
                            $id_sensor = 'id_sensor';
                            // Variabel untuk menyimpan periode filter
                            $SqlPeriode = '';
                            $startDate = '';
                            $endDate = '';
                            $dataOption = 'all'; // Default data yang ditampilkan adalah semua (all)
                            
                            // Mengambil filter data
                            if (isset($_POST['runButton'])) {
                                // Mengambil inputan tanggal dan waktu langsung dari datetime-local
                                $startDate = isset($_POST['startDate']) ? date('H:i:s', strtotime($_POST['startDate'])) : '00:00:00';
                                $endDate = isset($_POST['endDate']) ? date('H:i:s', strtotime($_POST['endDate'])) : '23:59:59';

                                // Mengambil opsi data dari select button
                                $dataOption = isset($_POST['dataOption']) ? $_POST['dataOption'] : 'all';

                                // Membuat kondisi SQL berdasarkan opsi data
                                if ($dataOption === 'suhu') {
                                    $SqlPeriode = "SELECT tanggal, suhu AS nilai FROM tsensor WHERE tanggal BETWEEN '$startDate' AND '$endDate'";
                                } elseif ($dataOption === 'getaran') {
                                    $SqlPeriode = "SELECT tanggal, getaran AS nilai FROM tsensor WHERE tanggal BETWEEN '$startDate' AND '$endDate'";
                                } elseif ($dataOption === 'arus') {
                                    $SqlPeriode = "SELECT tanggal, arus AS nilai FROM tsensor WHERE tanggal BETWEEN '$startDate' AND '$endDate'";
                                } else { // Default 'all'
                                    $SqlPeriode = "SELECT tanggal, suhu, getaran, arus FROM tsensor WHERE tanggal BETWEEN '$startDate' AND '$endDate'";
                                }
                            } else {
                                // Default filter untuk menampilkan semua data hari ini
                                $startDate = date('Y-m-d 00:00:00');
                                $endDate = date('Y-m-d 23:59:59');
                                $SqlPeriode = "SELECT tanggal, suhu, getaran, arus FROM tsensor WHERE tanggal BETWEEN '$startDate' AND '$endDate'";
                            }

                            // Eksekusi query
                            $result = mysqli_query($koneksi, $SqlPeriode);

                            // Mengecek hasil query
                            if (!$result) {
                                die("Query error: " . mysqli_error($koneksi));
                            }

                            // Menyiapkan array untuk data grafik
                            $tanggal = [];
                            $suhu = [];
                            $getaran = [];
                            $arus = [];

                            // Mengisi data dari hasil query
                            while ($row = mysqli_fetch_assoc($result)) {
                                $tanggal[] = $row['tanggal'];
                                if (isset($row['suhu']))
                                    $suhu[] = $row['suhu'];
                                if (isset($row['getaran']))
                                    $getaran[] = $row['getaran'];
                                if (isset($row['arus']))
                                    $arus[] = $row['arus'];
                            }

                            // Konversi ke format JSON untuk JavaScript
                            $tanggal_json = json_encode($tanggal);
                            $suhu_json = json_encode($suhu);
                            $getaran_json = json_encode($getaran);
                            $arus_json = json_encode($arus);
                            ?>



                            <!-- Form untuk memilih data dan waktu -->
                            <form method="POST" id="formRunButton">
                                <input type="hidden" name="id_sensor" value="<?php echo $id_sensor; ?>">
                                <div class="card p-3 mb-3">
                                    <div class="d-flex align-items-center flex-wrap">
                                        <!-- Dropdown untuk opsi data -->
                                        <div class="me-3">
                                            <label for="dataOption" class="form-label mb-0">Pilih
                                                Data:</label>
                                            <select class="form-select" id="dataOption" name="dataOption"
                                                aria-label="Pilih Data" style="width: auto;">
                                                <option value="suhu" <?= ($dataOption == 'suhu') ? 'selected' : '' ?>>
                                                    Suhu</option>
                                                <option value="getaran" <?= ($dataOption == 'getaran') ? 'selected' : '' ?>>Getaran</option>
                                                <option value="arus" <?= ($dataOption == 'arus') ? 'selected' : '' ?>>
                                                    Arus</option>
                                                <option value="all" <?= ($dataOption == 'all') ? 'selected' : '' ?>>All
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Input waktu "Dari" -->
                                        <div class="me-3">
                                            <label for="startDate" class="form-label mb-0">Dari:</label>
                                            <input type="datetime-local" id="startDate" name="startDate"
                                                value="<?php echo $startDate; ?>" class="form-control"
                                                style="width: auto;">
                                        </div>

                                        <!-- Input waktu "Sampai" -->
                                        <div class="me-3">
                                            <label for="endDate" class="form-label mb-0">Sampai:</label>
                                            <input type="datetime-local" id="endDate" name="endDate"
                                                value="<?php echo $endDate; ?>" class="form-control"
                                                style="width: auto;">
                                        </div>

                                        <!-- Tombol RUN -->
                                        <div>
                                            <button type="submit" id="btnRun" class="btn btn-primary">RUN</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--Akir Select Tanggal -->

                <!--Awal Grafik Select Data -->
                <div class="card-body">
                    <h5 class="card-title" id="chartTitle">Grafik Sensor Motor</h5>
                    <div id="chartArea" style="height: 300px; border: 1px solid #ccc;">
                        <canvas id="sensorChart" style="width: 100%; height: 100%;"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--Akhir Grafik Select Data -->

    <!-- End of Main Content -->
    <div>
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
    </div>
    <!-- End of Content Wrapper -->
    <!-- End of Page Wrapper -->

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    <!--Grafik-->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <!-- Javascript Agar Chart Graik tidak bergetar -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/rungrafik.js"></script>

</body>

</html>