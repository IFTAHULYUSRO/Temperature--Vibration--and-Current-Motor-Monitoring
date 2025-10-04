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

    <title>Laporan - Unduh Dokumen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- jQuery UI Datepicker -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker.min.css"
        rel="stylesheet">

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
                    <span>Dashboard</span>
                </a>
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
                    <span>RUN</span>
                </a>
            </li>

            <!-- Nav Item - Laporan -->
            <li class="nav-item active">
                <a class="nav-link" href="laporan.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Laporan</span>
                </a>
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

                    <!-- Teks Laporan di kiri -->
                    <div class="d-flex align-items-center justify-content-between" style="height: 100px; width: 100%;">
                        <h1 class="h3 mb-0 text-dark" style="flex-grow: 1; margin: 1; color:black; ">Laporan</h1>
                    </div>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <h6 style="color: black; height: 45px;">
                        Silahkan Pilih Tanggal dan Waktu Sebelum Mengekspor Laporan!
                    </h6>

                    <?php
                    include 'koneksi.php';

                    // Variabel untuk menyimpan periode filter
                    $SqlPeriode = '';
                    $awalTgl = '';
                    $akhirTgl = '';

                    if (isset($_POST['btnTampil'])) {
                        // Mengambil data inputan tanggal dan waktu
                        $awalTgl = isset($_POST['start_date']) && isset($_POST['jam_awal'])
                            ? date('Y-m-d H:i:s', strtotime($_POST['start_date'] . ' ' . $_POST['jam_awal']))  // Ganti format ke Y-m-d
                            : date('Y-m-d 00:00:00');  // Default format
                    
                        $akhirTgl = isset($_POST['end_date']) && isset($_POST['jam_akhir'])
                            ? date('Y-m-d H:i:s', strtotime($_POST['end_date'] . ' ' . $_POST['jam_akhir']))  // Ganti format ke Y-m-d
                            : date('Y-m-d 23:59:59');  // Default format
                    
                        $SqlPeriode = "WHERE tanggal BETWEEN '$awalTgl' AND '$akhirTgl'";
                    } else {
                        $awalTgl = date('Y-m-d 00:00:00');  // Default format
                        $akhirTgl = date('Y-m-d 23:59:59');  // Default format
                        $SqlPeriode = "WHERE tanggal BETWEEN '$awalTgl' AND '$akhirTgl'";
                    }
                    ?>
                    <?php
                    include 'koneksi.php';
                    // Ambil daftar motor dari database
                    $motorQuery = mysqli_query($koneksi, "SELECT id_mtr, tipe_motor FROM tmotor");
                    ?>

                    <form action="ekspor_excel.php" method="POST" enctype="multipart/form-data">
                        <!-- Dropdown pilih motor
                        <div class="mb-3">
                            <label for="id_mtr" class="form-label" style="width: 100px; color: black;">Pilih Motor:</label>
                            <select class="form-control me-2" name="id_mtr" id="id_mtr" required>
                                <option value="">-- Pilih Motor --</option>
                                <?php while ($motor = mysqli_fetch_array($motorQuery)) { ?>
                                    <option value="<?php echo $motor['id_mtr']; ?>">
                                        <?php echo $motor['tipe_motor']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div> -->

                        <!-- Form untuk memilih rentang tanggal dan waktu -->
                        <form action="ekspor_excel.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <div class="d-flex align-items-center">
                                    <label for="start_date" class="form-label me-2"
                                        style="width: 60px; color: black;">Dari:</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" required
                                        style="width: 150px;">
                                    <input type="time" class="form-control ms-2" id="jam_awal" name="jam_awal" required
                                        style="width: 100px;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex align-items-center">
                                    <label for="end_date" class="form-label me-2"
                                        style="width: 60px; color: black;">Sampai:</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" required
                                        style="width: 150px;">
                                    <input type="time" class="form-control ms-2" id="jam_akhir" name="jam_akhir"
                                        required style="width: 100px;">
                                </div>
                            </div>

                            <!-- Tombol untuk mengekspor -->
                            <button type="submit" class="btn btn-success"
                                style="font-size: 18px; padding: 12px 24px; background-color: #28a745; border-color: #218838;">
                                Ekspor Excel
                            </button>
                        </form>

                </div>
            </div>
        </div>
    </div>

    <!-- End of Page Content -->

    </div>
    <!-- End of Main Content -->

    </div>
    <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Footer -->
    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>Copyright &copy; Your Website 2025</span>
            </div>
        </div>
    </footer>
    <!-- End of Footer -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- jQuery, Bootstrap & jQuery UI -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

    <!-- Load jQuery dan Plugin yang Diperlukan -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui/1.12.1/jquery-ui.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-timepicker-addon/1.6.3/jquery-ui-timepicker-addon.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-timepicker-addon/1.6.3/i18n/jquery-ui-timepicker-id.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.9.0/dist/js/bootstrap-datepicker.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Inisialisasi DateTimePicker -->
    <script>
        $(document).ready(function () {
            // Inisialisasi jQuery UI DateTimePicker untuk tanggal dan waktu
            $('#start_date, #end_date').datetimepicker({
                dateFormat: 'dd/mm/yy',     // Format tanggal (DD/MM/YYYY)
                timeFormat: 'HH:mm',        // Format waktu (24 Jam)
                showButtonPanel: true,      // Menampilkan tombol tambahan
                currentText: 'Now',         // Tombol untuk waktu sekarang
                closeText: 'Close',         // Tombol 'Close'
                controlType: 'select',      // Memunculkan dropdown untuk jam dan menit
                oneLine: true,              // Form input satu baris
                beforeShow: function (input, inst) {
                    setTimeout(function () {
                        // Tambah kelas untuk tata letak tombol yang horizontal
                        $(inst.dpDiv).find('.ui-datepicker-buttonpane')
                            .addClass('horizontal-buttons');
                    }, 1);
                },
                onClose: function (dateText, inst) {
                    if (!dateText) {
                        $(this).val(''); // Kosongkan input jika ditutup tanpa memilih
                    }
                }
            });

            // Inisialisasi Bootstrap Datepicker sebagai fallback
            $('#start_date, #end_date').datepicker({
                format: 'dd/mm/yyyy',      // Format tanggal fallback
                autoclose: true,           // Menutup saat memilih tanggal
                todayBtn: 'linked',        // Tombol "Today" langsung memilih tanggal
                clearBtn: true             // Tombol "Clear" untuk menghapus input
            });

            // Validasi input waktu
            $('#jam_awal, #jam_akhir').on('input', function () {
                let time = $(this).val();
                let regex = /^([01]\d|2[0-3]):([0-5]\d)$/; // Format HH:MM (24 jam)
                if (!regex.test(time)) {
                    alert('Format waktu harus HH:MM (24 jam)');
                    $(this).val(''); // Kosongkan input jika format tidak sesuai
                }
            });
        });
    </script>

</body>

</html>