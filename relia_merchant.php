<?php
// relia_merchant.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "edc_login_db2";

$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$sql = "SELECT name, total, lte1h_ritel, gte1h_ritel, today_ritel, last_7d_ritel, gte7d_ritel, reliability_ritel FROM wpe";
$result = $koneksi->query($sql);

$data = [];
// Variabel untuk total kolom
$total_office = $total_1jam = $total_1_24jam = $total_today = $total_1_7hari = $total_7hari = $total_sigma = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Hitung Σ
        $row['sigma'] = $row['today_ritel'] + $row['last_7d_ritel'] + $row['gte7d_ritel'];
        $data[] = $row;

        // Hitung total kolom
        $total_office += $row['total'];
        $total_1jam += $row['lte1h_ritel'];
        $total_1_24jam += $row['gte1h_ritel'];
        $total_today += $row['today_ritel'];
        $total_1_7hari += $row['last_7d_ritel'];
        $total_7hari += $row['gte7d_ritel'];
        $total_sigma += $row['sigma'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring EDC Merchant Pekanbaru</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: #fff;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e6f0ff;
        }

        .reliability {
            font-weight: bold;
            color: #28a745;
        }

        .total-row {
            font-weight: bold;
            background-color: #ffe599;
        }

        @media (max-width: 768px) {

            table,
            th,
            td {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <h1>Monitoring EDC Merchant Pekanbaru</h1>

    <table>
        <thead>
            <tr>
                <th>Branch</th>
                <th>Office Total</th>
                <th>&lt;1 Jam</th>
                <th>1-24 Jam</th>
                <th>Today</th>
                <th>1-7 Hari</th>
                <th>&gt;7 Hari</th>
                <th>Σ</th>
                <th>Reliability (%)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= $row['total'] ?></td>
                    <td><?= $row['lte1h_ritel'] ?></td>
                    <td><?= $row['gte1h_ritel'] ?></td>
                    <td><?= $row['today_ritel'] ?></td>
                    <td><?= $row['last_7d_ritel'] ?></td>
                    <td><?= $row['gte7d_ritel'] ?></td>
                    <td><?= $row['sigma'] ?></td>
                    <td class="reliability"><?= $row['reliability_ritel'] ?>%</td>
                </tr>
            <?php endforeach; ?>
            <!-- Baris Total -->
            <tr class="total-row">
                <td>Total</td>
                <td><?= $total_office ?></td>
                <td><?= $total_1jam ?></td>
                <td><?= $total_1_24jam ?></td>
                <td><?= $total_today ?></td>
                <td><?= $total_1_7hari ?></td>
                <td><?= $total_7hari ?></td>
                <td><?= $total_sigma ?></td>
                <td>-</td>
            </tr>
        </tbody>
    </table>

</body>

</html>