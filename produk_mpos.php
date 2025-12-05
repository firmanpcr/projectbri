<?php
// ---------- CONFIG DATABASE ----------
$host = "localhost";
$user = "root";
$pass = "";
$db   = "edc_login_db2";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ---------- LOAD PHPSPREADSHEET ----------
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// ---------- PROSES IMPORT ----------
if (isset($_POST['import'])) {
    if (isset($_FILES['file_excel']['name'])) {
        $file = $_FILES['file_excel']['tmp_name'];
        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Hapus data lama & reset No
        $conn->query("TRUNCATE TABLE produk_mpos");
        $conn->query("ALTER TABLE produk_mpos AUTO_INCREMENT = 1");

        // Mulai dari baris ke-3
        for ($i = 2; $i < count($rows); $i++) {
            if (!empty(array_filter($rows[$i]))) {
                $firstCell = trim($rows[$i][1]);
                if (strtolower($firstCell) == 'grand total' || strtolower($firstCell) == 'total') {
                    continue;
                }

                $kode_cabang = $conn->real_escape_string($rows[$i][1]);
                $nama_cabang = $conn->real_escape_string($rows[$i][2]);
                $nama_kanwil = $conn->real_escape_string($rows[$i][3]);
                $jumlah_outlet = (int)$rows[$i][4];
                $non_produk = (int)$rows[$i][5];
                $live_produk = (int)$rows[$i][6];
                $live_pct = (float)$rows[$i][7];

                $conn->query("INSERT INTO produk_mpos 
                    (kode_cabang, nama_cabang, nama_kanwil, jumlah_outlet, Non_Produktif, live_produktif, live_produktif_pct, created_at) 
                    VALUES ('$kode_cabang','$nama_cabang','$nama_kanwil','$jumlah_outlet','$non_produk','$live_produk','$live_pct', NOW())");
            }
        }

        echo "<script>alert('Import berhasil');window.location='" . $_SERVER['PHP_SELF'] . "';</script>";
    } else {
        echo "<script>alert('File tidak ditemukan');</script>";
    }
}

// ---------- AMBIL DATA ----------
$result = $conn->query("SELECT * FROM produk_mpos ORDER BY created_at ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Produk MPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .table-hover tbody tr:hover {
            background-color: #e9ecef;
        }
    </style>
</head>

<body>

    <div class="container my-5">
        <div class="card p-4">
            <h2 class="mb-4 text-center">Admin Produk MPOS</h2>

            <!-- Form Import -->
            <form action="" method="post" enctype="multipart/form-data" class="mb-4">
                <div class="input-group">
                    <input type="file" name="file_excel" class="form-control" required>
                    <button type="submit" name="import" class="btn btn-success">
                        <i class="bi bi-upload"></i> Import Excel
                    </button>
                </div>
            </form>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead>
                        <tr class="text-center">
                            <th style="background-color:#0d6efd; color:white;">No</th>
                            <th style="background-color:#6610f2; color:white;">Kode Cabang</th>
                            <th style="background-color:#6f42c1; color:white;">Nama Cabang</th>
                            <th style="background-color:#d63384; color:white;">Nama Kanwil</th>
                            <th style="background-color:#fd7e14; color:white;">Jumlah Outlet</th>
                            <th style="background-color:#ffc107; color:black;">Non Produktif</th>
                            <th style="background-color:#198754; color:white;">Live Produktif</th>
                            <th style="background-color:#20c997; color:white;">Live Produktif (%)</th>
                            <th style="background-color:#0dcaf0; color:black;">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $row['kode_cabang'] ?></td>
                                <td><?= $row['nama_cabang'] ?></td>
                                <td><?= $row['nama_kanwil'] ?></td>
                                <td class="text-end"><?= $row['jumlah_outlet'] ?></td>
                                <td class="text-end"><?= $row['Non_Produktif'] ?></td>
                                <td class="text-end"><?= $row['live_produktif'] ?></td>
                                <td class="text-end"><?= $row['live_produktif_pct'] ?></td>
                                <td class="text-center"><?= $row['created_at'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>