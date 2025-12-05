<?php
require 'vendor/autoload.php';
include 'koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil parameter dari URL
$kanca    = isset($_GET['kanca']) ? $_GET['kanca'] : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$start    = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d');
$end      = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');

// Tentukan kondisi WHERE kategori
$whereKategori = '';
switch ($kategori) {
    case 'today':
        $whereKategori = "status_available = 1";
        break;
    case '1-7':
        $whereKategori = "status_available = 2";
        break;
    case '8-15':
        $whereKategori = "status_available = 3";
        break;
    case '16-30':
        $whereKategori = "status_available = 4";
        break;
    case '>30':
        $whereKategori = "status_available = 5";
        break;
    default:
        $whereKategori = "1=1";
        break;
}

// Ambil data dari database
$sql = "
    SELECT mid, nama_merchant, uker_nama_implementor, last_available, date_input
    FROM edc_merchant_raw
    WHERE uker_nama_implementor = ?
    AND $whereKategori
    AND date_input BETWEEN ? AND ?
    ORDER BY mid ASC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $kanca, $start, $end);
$stmt->execute();
$result = $stmt->get_result();

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'MID');
$sheet->setCellValue('C1', 'Nama Merchant');
$sheet->setCellValue('D1', 'Kanca');
$sheet->setCellValue('E1', 'Implementor');
$sheet->setCellValue('F1', 'Hari Tidak Aktif');
$sheet->setCellValue('G1', 'Last Available');
$sheet->setCellValue('H1', 'Tanggal Input');

// Isi data
$no = 1;
$rowIndex = 2;
while ($row = $result->fetch_assoc()) {
    $lastAvailable = $row['last_available'];
    $hariTidakAktif = $lastAvailable ? (new DateTime())->diff(new DateTime($lastAvailable))->days : 0;

    $sheet->setCellValue("A{$rowIndex}", $no++);
    $sheet->setCellValue("B{$rowIndex}", $row['mid']);
    $sheet->setCellValue("C{$rowIndex}", $row['nama_merchant']);
    $sheet->setCellValue("D{$rowIndex}", $kanca);
    $sheet->setCellValue("E{$rowIndex}", $row['uker_nama_implementor']);
    $sheet->setCellValue("F{$rowIndex}", $hariTidakAktif);
    $sheet->setCellValue("G{$rowIndex}", $row['last_available']);
    $sheet->setCellValue("H{$rowIndex}", $row['date_input']);
    $rowIndex++;
}

// Auto-size kolom
foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Buat nama file
$filename = "Detail_{$kanca}_{$kategori}_{$start}_to_{$end}.xlsx";

// Header agar file bisa langsung diunduh
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

// Output file ke browser
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
