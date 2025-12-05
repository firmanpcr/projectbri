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

// Ambil data
$result = $conn->query("SELECT * FROM produk_mpos ORDER BY created_at ASC");

// Hitung Grand Total & Rata-rata
$total_outlet = 0;
$total_non_produk = 0;
$total_live_produk = 0;
$total_live_pct = 0;
$count = 0;

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
    $total_outlet += $row['jumlah_outlet'];
    $total_non_produk += $row['Non_Produktif'];
    $total_live_produk += $row['live_produktif'];
    $total_live_pct += $row['live_produktif_pct'];
    $count++;
}
$avg_live_pct = $count > 0 ? round($total_live_pct / $count, 2) : 0;

// Tanggal hari ini untuk tampilan
$today = date('d/m/Y');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Produktifitas EDC MPOS </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        /* Judul di pojok kiri atas */
        h2.title {
            text-align: left;
            margin-bottom: 0;
            font-weight: bold;
            font-size: 1.8rem;
        }

        p.date {
            text-align: left;
            margin-top: 0;
            font-size: 0.9rem;
            color: #555;
        }

        /* Sticky header */
        thead th {
            color: white;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        /* Gradient berbeda tiap kolom */
        thead th:nth-child(1) {
            background: linear-gradient(to right, #0d6efd, #0dcaf0);
        }

        thead th:nth-child(2) {
            background: linear-gradient(to right, #6610f2, #6f42c1);
        }

        thead th:nth-child(3) {
            background: linear-gradient(to right, #d63384, #e83e8c);
        }

        thead th:nth-child(4) {
            background: linear-gradient(to right, #fd7e14, #fd7e14);
        }

        thead th:nth-child(5) {
            background: linear-gradient(to right, #ffc107, #ffca2c);
            color: black;
        }

        thead th:nth-child(6) {
            background: linear-gradient(to right, #198754, #20c997);
        }

        thead th:nth-child(7) {
            background: linear-gradient(to right, #0dcaf0, #0dd6f0);
        }

        thead th:nth-child(8) {
            background: linear-gradient(to right, #6610f2, #0d6efd);
        }

        /* Alternating row colors */
        tbody tr:nth-child(even) {
            background-color: #f1f3f5;
        }

        tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        /* Semua td center */
        table td {
            text-align: center;
            vertical-align: middle;
        }

        /* Sembunyikan kolom Created At */
        table td:last-child,
        table th:last-child {
            display: none;
        }

        /* Grand Total sticky dan warna mencolok */
        tfoot tr {
            background-color: #0d6efd;
            /* biru pekat */
            color: white;
            /* teks putih */
            font-weight: bold;
            position: sticky;
            bottom: 0;
            z-index: 1;
            border-top: 3px solid #fd7e14;
        }

        tfoot td {
            text-align: center;
        }

        /* Tabel scroll horizontal */
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>

<body>

    <div class="container my-5">
        <div class="card">
            <!-- Judul & Tanggal -->
            <h2 class="title">Produktifitas EDC MPOS </h2>
            <p class="date">Tanggal Data: <?= $today ?></p>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table id="userTable" class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Cabang</th>
                            <th>Nama Cabang</th>
                            <th>Nama Kanwil</th>
                            <th>Jumlah Outlet</th>
                            <th>Non Produktif</th>
                            <th>Live Produktif</th>
                            <th>Live Produktif (%)</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($data as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['kode_cabang'] ?></td>
                                <td><?= $row['nama_cabang'] ?></td>
                                <td><?= $row['nama_kanwil'] ?></td>
                                <td><?= $row['jumlah_outlet'] ?></td>
                                <td><?= $row['Non_Produktif'] ?></td>
                                <td><?= $row['live_produktif'] ?></td>
                                <td><?= $row['live_produktif_pct'] ?>%</td>
                                <td><?= $row['created_at'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">Grand Total / Rata-rata</td>
                            <td><?= $total_outlet ?></td>
                            <td><?= $total_non_produk ?></td>
                            <td><?= $total_live_produk ?></td>
                            <td><?= $avg_live_pct ?>%</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#userTable').DataTable({
                "paging": false,
                "searching": false,
                "ordering": true,
                "order": [],
                "columnDefs": [{
                        "orderable": false,
                        "targets": 0
                    } // No tidak bisa di sort
                ]
            });
        });
    </script>

</body>

</html>