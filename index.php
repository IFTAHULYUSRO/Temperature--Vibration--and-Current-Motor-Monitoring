<?php
//Panggil Koneksi Database
include "koneksi.php"; ?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Monitoring Motor</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Tabel-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Pagiation Manual -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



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
            <li class="nav-item active">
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


                    <!-- Topbar Navbar -->

                    <div class="d-flex align-items-center justify-content-between" style="height: 100px; width: 100%;">
                        <!-- Teks Dashboard di kiri -->
                        <div class="d-flex align-items-center justify-content-between"
                            style="height: 100px; width: 100%; padding-left: 20px;">
                            <h1 class="h3 mb-0 text-gray-800" style="flex-grow: 1; margin: 0;">Dashboard</h1>
                        </div>
                        <!-- Teks Jam di kanan -->
                        <div id="clock" style="position: absolute;top: 15px; right: 30px; background-color: #ffffff; color:rgb(37, 36, 36); font-family: 'Helvetika', Tahoma, Geneva, Verdana, sans-serif; font-size: 17px; padding: 8px 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(234, 232, 232, 0.1); z-index: 999;">
                        </div>

                        <!-- Kode PHP Tanggal
                        <?php
                        include 'kodephptgl.php';
                        ?> -->
                    </div>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="row">

                        <!-- STATUS MOTOR -->
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card bg-primary text-white shadow h-100 py-1">
                                <div class="card-body py-2 px-3">
                                    <!-- Teks STATUS MOTOR dengan ukuran font lebih besar -->
                                    <div class="text-white font-weight-bold text-uppercase mb-1"
                                        style="font-size: 1rem;">
                                        STATUS MOTOR
                                    </div>
                                    <!-- Teks Status Aman dengan ukuran font lebih besar -->
                                    <div class="text-light font-weight-bold py-2" style="font-size: 1.3rem; ">
                                        <span id="statusMotor">Memuat...</span>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- SUHU -->
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-left-warning shadow h-100 py-1">
                                <div class="card-body py-2 px-3">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <!-- Teks Suhu -->
                                            <div class="text-lg font-weight-bold text-warning text-uppercase mb-1"
                                                style="padding-left: 10px; font-size: 1rem;">
                                                Suhu
                                            </div>

                                            <!-- Teks Nilai Suhu -->
                                            <div class="h4 mb-0 font-weight-bold text-gray-800"
                                                style="padding-left: 10px; font-size: 1.2rem;">
                                                <span id="suhuVal"> °C</span>
                                            </div>

                                            <!-- Teks Status -->
                                            <div class="mt-1">
                                                <span class="text-lg font-weight-bold text-gray-600"
                                                    style="padding-left: 10px; font-size: 1rem;">Status:</span>
                                                <span id="suhuStatus" class="font-weight-bold text-uppercase"
                                                    style="padding-left:10px; font-size: 1rem;">
                                                    Memuat...
                                                </span>
                                            </div>

                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-solid fa-temperature-high fa-2x text-gray-500"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- GETARAN -->
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-left-primary shadow h-100 py-1">
                                <div class="card-body py-2 px-3">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <!-- Teks Getaran -->
                                            <div class="text-lg font-weight-bold text-primary text-uppercase mb-1"
                                                style="padding-left: 10px; font-size: 1rem;">
                                                Getaran
                                            </div>

                                            <!-- Teks Nilai Getaran -->
                                            <div class="h4 mb-0 font-weight-bold text-gray-800"
                                                style="padding-left: 10px; font-size: 1.2rem;">
                                                <span id="getaranVal"> mm/s</span>
                                            </div>

                                            <!-- Teks Status -->
                                            <div class="mt-1">
                                                <span class="text-lg font-weight-bold text-gray-600"
                                                    style="padding-left: 10px; font-size: 1rem;">Status:</span>
                                                <span id="getaranStatus" class="font-weight-bold text-uppercase"
                                                    style="padding-left: 10px; font-size: 1rem;">
                                                    Memuat...
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-wave-square fa-2x text-gray-500"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ARUS -->
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-left-success shadow h-100 py-1">
                                <div class="card-body py-2 px-3">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <!-- Teks Arus -->
                                            <div class="text-lg font-weight-bold text-success text-uppercase mb-1"
                                                style="padding-left: 10px; font-size: 1rem;">
                                                Arus
                                            </div>

                                            <!-- Teks Nilai Arus -->
                                            <div class="h4 mb-0 font-weight-bold text-gray-800"
                                                style="padding-left: 10px; font-size: 1.2rem;">
                                                <span id="arusVal">Ampere</span>
                                            </div>

                                            <!-- Teks Status -->
                                            <div class="mt-1">
                                                <span class="text-lg font-weight-bold text-gray-600"
                                                    style="padding-left: 10px; font-size: 1rem;">Status:</span>
                                                <span id="arusStatus" class="font-weight-bold text-uppercase"
                                                    style="padding-left: 10px; font-size: 1rem;">
                                                    Memuat...
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-bolt fa-2x text-gray-500"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Begin Page Content -->
                        <div class="container-fluid">

                            <!-- Page Heading -->
                            <div class="row">
                                <!-- Page Heading -->
                                <h1 class="h4 mb-1 text-gray-800">Spesifikasi Motor</h1>
                                <!-- AWAL CARD Spesifikasi Motor -->
                                <div class="card-body">
                                    <div class="row">
                                        <!-- Container untuk Spesifikasi Motor, akan diisi lewat JavaScript -->
                                        <div id="spekmotor-container">
                                            <p>Memuat data spesifikasi motor...</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- AKHIR CARD Spesifikasi Motor -->

                        <!-- Page Heading -->
                        <div class="container-fluid">

                            <!-- Grafik -->
                            <h1 class="h4 mb-2 text-gray-800">Grafik</h1>
                            <div class="col-12 mb-4">

                                <!-- Tambahkan mb-4 untuk margin bawah -->
                                <div class="card shadow">
                                    <!-- Header -->
                                    <div
                                        class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                        <h6 class="m-0 font-weight-bold text-primary">Grafik Sensor</h6>
                                    </div>
                                    <!-- Grafik -->
                                    <div class="card-body">
                                        <div id="chartArea" style="height: 300px; border: 1px solid #ccc;">
                                            <canvas id="sensorChart" style="width: 100%; height: 100%;"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tabel -->
                            <h1 class="h4 mb-2 text-gray-800 mt-3">Tabel</h1>
                            <div class="card shadow mb-2">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary my-auto">Tabel Database Sensor
                                    </h6>
                                </div>

                                <!-- Dropdown -->
                                <!-- Dropdown (Akan dimuat oleh JS dari dropdownlimit.php) -->
                                <div id="dropdown-container"
                                    class="d-flex align-items-center justify-content-start p-3 my-0.3">
                                </div>


                                <!-- Tabel -->
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTable" width="100%"
                                            cellspacing="0">
                                            <thead class="bg-primary text-white">
                                                <tr class="text-center">
                                                    <th>No.</th>
                                                    <th>Tanggal/ Bulan/ Tahun</th>
                                                    <th>Jam/ Menit/ Detik</th>
                                                    <th>Suhu (°C)</th>
                                                    <th>Getaran (mm/s)</th>
                                                    <th>Arus (Ampere)</th>
                                                    <th>Status Motor</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbodysensor">
                                                <!-- Konten tabel diisi otomatis oleh AJAX -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigasi Pagination -->
            <!-- Container untuk pagination -->
            <div id="pagination-container">
                <!-- Pagination (Akan dimuat oleh JS dari navigasipagination.php) -->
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

    </div>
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
    <!-- <script src="js/demo/chart-area-demo.js"></script> -->
    <script src="js/demo/chart-pie-demo.js"></script>

    <!-- Kode Javascript untuk mengambil data jam -->
    <script src="js/jam.js"></script>

    <!-- dashboard.js agar cards auto refresh -->
    <script src="js/dashboard.js"></script>

    <!-- Kode Javascript untuk mengambil data spesifikasi motor -->
    <script src="js/dspekmotor.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- medium-zoom -->
    <script src="https://cdn.jsdelivr.net/npm/medium-zoom@1.0.6/dist/medium-zoom.min.js"></script>
    <script src="js/zoom.js"></script>

    <!-- Kode Grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/dashgrafik.js"></script>
    <!-- Kode Timestamp di Grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/luxon"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-luxon"></script>

    <!-- Kode Tabel Automate refresh -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/dtabel.js"></script>


</body>

</html>