<?php
require 'excel/vendor/autoload.php'; // Pastikan PhpSpreadsheet sudah diinstal
date_default_timezone_set('Asia/Jakarta');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

// Koneksi database
$mysqli = new mysqli("localhost", "root", "", "dbcrud_modal");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Ambil tanggal mulai dan akhir dari form
$start_date = $_POST['start_date'] ?? '2024-01-01';
$end_date = $_POST['end_date'] ?? '2024-12-31';
// Jika tidak menyertakan waktu pada end_date, tambahkan jam 23:59:59
$end_date .= ' 23:59:59'; 

// Query data berdasarkan tanggal
$sql = "SELECT 
    tmotor.tgl_upload, 
    tmotor.no_seri, 
    /*tmotor.gambar,*/ 
    tmotor.tahun_produksi, 
    tmotor.tipe_motor, 
    tmotor.kapasitas_daya, 
    tmotor.rpm, 
    tmotor.suhu_maksimum, 
    tmotor.arus_maksimum, 
    tmotor.getaran_maksimum, 
    tmotor.perusahaan, 
    tsensor.tanggal, 
    tsensor.suhu, 
    tsensor.getaran, 
    tsensor.arus 
FROM tsensor
LEFT JOIN tmotor ON tsensor.id_mtr = tmotor.id_mtr
WHERE tsensor.tanggal BETWEEN '$start_date' AND '$end_date'
ORDER BY tsensor.tanggal
";

$result = $mysqli->query($sql);
if (!$result || $result->num_rows == 0) {
    die('Data tidak ditemukan.');
}

// Fungsi untuk menentukan status motor
function getStatusMotor($suhu, $getaran, $arus)
{
    /*  BATAS SETIAP PARAMETER
        ──────────────────────
        Suhu (°C)          :  ≤40   | 40–60   | 60–85   |  >85
        Getaran ISO 10816  :  ≤1.8  | 1.8–4.5 | 4.5–7.1 |  >7.1      (mm/s RMS, Class 1)
        Arus (A)           :  ≤1    | 1,3     | 1,8     |  >1,8        (sesuaikan dg In)
                             Baik     Waspada   Bahaya    Kritis
    */

    /* -------- level masing-masing sensor -------- */
    $lvlSuhu    = ($suhu     <= 40) ? 1 : (($suhu     <= 75) ? 2 : (($suhu     <= 80) ? 3 : 4));
    $lvlGetaran = ($getaran  <= 1.8) ? 1 : (($getaran <= 2.8) ? 2 : (($getaran <= 7.1) ? 3 : 4));
    $lvlArus    = ($arus     <= 2.36) ? 1 : (($arus    <= 3.54) ? 2 : (($arus  <= 4.72) ? 3 : 4));    // pilih level terburuk di antara ketiganya
    $maxLevel = max($lvlSuhu, $lvlGetaran, $lvlArus);

    /* -------- konversi level ke teks -------- */
    switch ($maxLevel) {
        case 1:  return "Aman";
        case 2:  return "Waspada";
        case 3:  return "Bahaya";
        case 4:  return "Kritis";
        default: return "Tidak Diketahui";
    }
}

// Membuat spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul laporan
$sheet->mergeCells('A1:O1');
$sheet->setCellValue('A1', 'Laporan Sensor dan Spesifikasi Motor');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

$sheet->mergeCells('A2:O2');
$sheet->setCellValue('A2', 'Periode: ' . date('d/m/Y', strtotime($start_date)) . ' - ' . date('d/m/Y', strtotime($end_date)));
$sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

// Header Kolom
$header = ['No', 'Tanggal', 'Waktu', 'Upload', 'No Seri',/*'Gambar',*/ 'Tahun','Tipe', 'Daya', 'RPM', 'Suhu Max', 'Getaran Max', 'Arus Max', 'Perusahaan', 'Suhu', 'Getaran', 'Arus', 'Status Motor'];
$col = 'A';
foreach ($header as $title) {
    $sheet->setCellValue($col . '5', $title);
    $col++;
}

$sheet->getStyle('A5:Q5')->applyFromArray([
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FFFF00']
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => '0000FF']
        ]
    ]
]);

// Isi data
$row = 6;
$no = 1;
while ($data = $result->fetch_assoc()) {
    // Hitung status motor berdasarkan nilai suhu, getaran, dan arus
    $statusMotor = getStatusMotor($data['suhu'], $data['getaran'], $data['arus']);

    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, date('d/m/Y', strtotime($data['tanggal'])));
    $sheet->setCellValue('C' . $row, date('H:i:s', strtotime($data['tanggal'])));
    $sheet->setCellValue('D' . $row, !empty($data['tgl_upload']) ? date('d/m/Y', strtotime($data['tgl_upload'])) : '-');
    $sheet->setCellValue('E' . $row, $data['no_seri'] ?? '-');
    $sheet->setCellValue('F' . $row, $data['tahun_produksi'] ?? '-');
    $sheet->setCellValue('G' . $row, $data['tipe_motor'] ?? '-');
    $sheet->setCellValue('H' . $row, $data['kapasitas_daya'] ?? '-');
    $sheet->setCellValue('I' . $row, $data['rpm'] ?? '-');
    $sheet->setCellValue('J' . $row, $data['suhu_maksimum'] ?? '-');
    $sheet->setCellValue('K' . $row, $data['getaran_maksimum'] ?? '-');
    $sheet->setCellValue('L' . $row, $data['arus_maksimum'] ?? '-');
    $sheet->setCellValue('M' . $row, $data['perusahaan'] ?? '-');
    $sheet->setCellValue('N' . $row, $data['suhu']);
    $sheet->setCellValue('O' . $row, $data['getaran']);
    $sheet->setCellValue('P' . $row, $data['arus']);
    $sheet->setCellValue('Q' . $row, $statusMotor);
    
    // Styling tetap sama
    foreach (range('A', 'Q') as $col) {
        $cell = $col . $row;
        $sheet->getStyle($cell)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000']
                ]
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);
    }

    $row++;
}

// Format kolom otomatis
foreach (range('A', 'Q') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Simpan file
$writer = new Xlsx($spreadsheet);
$filename = 'Laporan_Sensor_Motor.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
$writer->save('php://output');
exit();
?>
