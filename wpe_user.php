<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['level'] != 'user') {
    header("Location: login.php");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "edc_login_db2";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil tanggal terakhir dari database
$tanggalTerakhirResult = $conn->query("SELECT MAX(Tanggal_Input) AS terakhir FROM wpe");
$tanggalTerakhirRow = $tanggalTerakhirResult->fetch_assoc();
$tanggalTerakhir = $tanggalTerakhirRow['terakhir'] ?? null;

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reliability EDC Merchant</title>

    <!-- Bootstrap & DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #212529;
            --sidebar-hover: #495057;
            --topbar-bg: #007bff;
            --text-color: white;
            --body-bg: #f4f6f9;
        }

        body {
            background: linear-gradient(135deg, #eef2ff, #ffffff);
            font-family: "Poppins", sans-serif;
            color: #333;
            margin: 0;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            overflow-y: auto;
            padding-top: 10px;
            transition: width 0.4s ease, left 0.3s ease;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2);
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            color: var(--text-color);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
            position: relative;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--sidebar-hover);
        }

        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
            transition: transform 0.3s;
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .sidebar.collapsed .nav-link[title]:hover::after {
            content: attr(title);
            position: absolute;
            left: 70px;
            background: rgba(0, 0, 0, 0.85);
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            white-space: nowrap;
            font-size: 13px;
            z-index: 999;
        }

        /* Submenu */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
            padding-left: 30px;
        }

        .submenu.show {
            max-height: 500px;
        }

        /* Topbar */
        .topbar {
            background: var(--topbar-bg);
            color: white;
            height: 60px;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            transition: left 0.4s ease;
        }

        .topbar a {
            color: white;
            text-decoration: none;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
            transition: margin-left 0.4s ease;
            margin-top: 60px;
        }

        /* Table styling */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
        }

        th {
            background: linear-gradient(90deg, #0d6efd, #3a8bfd);
            color: white;
            text-align: center;
            vertical-align: middle;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        th:hover {
            filter: brightness(1.1);
        }

        td {
            vertical-align: middle;
            text-align: center;
        }

        tfoot td {
            font-weight: bold;
            background-color: #f8f9fa;
            text-align: center;
        }

        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }

        td.clickable:hover {
            cursor: pointer;
            text-decoration: underline;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
                padding: 10px;
                margin-top: 60px;
            }

            .topbar {
                left: 0;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="d-flex justify-content-between align-items-center px-2 mb-2">
            <i class="fas fa-cogs"></i>
            <button id="sidebarToggle" class="btn btn-sm btn-outline-light"><i class="fas fa-bars"></i></button>
        </div>

        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?= $currentPage == 'dashboard.php' ? 'active' : ''; ?>" title="Dashboard">
                    <i class="fas fa-home"></i><span>Dashboard</span>
                </a>
            </li>

            <!-- UKO -->
            <li class="nav-item">
                <a href="#" class="nav-link" data-toggle="submenu" data-target="ukoMenu" data-arrow="ukoArrow" title="UKO">
                    <i class="fas fa-user-tie"></i><span>UKO</span><i class="fas fa-angle-left right" id="ukoArrow"></i>
                </a>
                <ul class="submenu" id="ukoMenu">
                    <li><a href="relia_uko.php" class="nav-link <?= $currentPage == 'relia_uko.php' ? 'active' : ''; ?>">Reliability</a></li>
                    <li><a href="produk_uko.php" class="nav-link <?= $currentPage == 'produk_uko.php' ? 'active' : ''; ?>">Produktifitas</a></li>
                    <li><a href="notfound.php" class="nav-link">NOP Berulang</a></li>
                </ul>
            </li>

            <!-- Merchant -->
            <li class="nav-item">
                <a href="#" class="nav-link" data-toggle="submenu" data-target="merchantMenu" data-arrow="merchantArrow" title="Merchant">
                    <i class="fas fa-store"></i><span>Merchant</span><i class="fas fa-angle-left right" id="merchantArrow"></i>
                </a>
                <ul class="submenu" id="merchantMenu">
                    <li><a href="wpe_user.php" class="nav-link">Reliability</a></li>
                    <li><a href="notfound.php" class="nav-link">Produktifitas</a></li>
                    <li><a href="notfound.php" class="nav-link">Reliability FMS</a></li>
                    <li><a href="notfound.php" class="nav-link">Time Series</a></li>
                    <li><a href="notfound.php" class="nav-link">Group Uker</a></li>
                    <li><a href="notfound.php" class="nav-link">Group Vendor</a></li>
                    <li><a href="notfound.php" class="nav-link">NOP Berulang</a></li>
                    <a href="map_mesin.php" class="nav-link" title="Tracking EDC"><i class="fas fa-search"></i><span>Peta Mesin</span></a>
                </ul>
            </li>

            <!-- BRILink -->
            <li class="nav-item">
                <a href="#" class="nav-link" data-toggle="submenu" data-target="brilinkMenu" data-arrow="brilinkArrow" title="BRILink">
                    <i class="fas fa-link"></i><span>BRILink</span><i class="fas fa-angle-left right" id="brilinkArrow"></i>
                </a>
                <ul class="submenu" id="brilinkMenu">
                    <li><a href="relia_bri.php" class="nav-link <?= $currentPage == 'relia_bri.php' ? 'active' : ''; ?>">Reliability</a></li>
                    <li><a href="notfound.php" class="nav-link <?= $currentPage == 'produk_bri.php' ? 'active' : ''; ?>">Produktifitas</a></li>
                    <li><a href="notfound.php" class="nav-link">NOP Berulang</a></li>
                </ul>
            </li>



            <!-- Static Menu -->
            <li class="nav-item mt-3">
                <a href="notfound.php" class="nav-link" title="Lapor Pemasangan MPOS"><i class="fas fa-file-alt"></i><span>Lapor Pemasangan MPOS</span></a>
                <a href="edc_rusak_user.php" class="nav-link <?= $currentPage == 'edc_rusak_user.php' ? 'active' : ''; ?>" title="EDC Rusak"><i class="fas fa-exclamation-circle"></i><span>EDC RUSAK</span></a>
                <a href="cek_error.php" class="nav-link" title="Cek Kode Error"><i class="fas fa-bug"></i><span>Cek Kode Error</span></a>
                <a href="panduan_konfigurasi_edc.php" class="nav-link <?= $currentPage == 'panduan_konfigurasi_edc.php' ? 'active' : ''; ?>" title="Panduan Konfigurasi EDC"><i class="fas fa-book"></i><span>Panduan Konfigurasi EDC</span></a>
            </li>

            <!-- Stok -->
            <li class="nav-item stok mt-3">
                <a href="#" class="nav-link" data-toggle="submenu" data-target="stokMenu" data-arrow="stokArrow" title="Stok">
                    <i class="fas fa-box"></i><span>Stok</span><i class="fas fa-angle-left right" id="stokArrow"></i>
                </a>
                <ul class="submenu show" id="stokMenu">
                    <li><a href="edc_stok_user.php" class="nav-link <?= $currentPage == 'edc_stok.php' ? 'active' : ''; ?>">EDC EDC</a></li>
                    <li><a href="notfound.php" class="nav-link">Termal</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <!-- Topbar -->
    <div class="topbar">
        <div></div>
        <div>
            <span>👤 <?= $_SESSION['username']; ?></span>
            <a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container page-header">
            <h2>Reliability EDC Merchant</h2>
        </div>

        <div class="container" data-aos="fade-up">
            <div class="card p-4">

                <!-- Data Tanggal + Search box -->
                <div class="table-responsive d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="fw-bold">Data Tanggal:</span>
                        <span class="ms-2"><?= $tanggalTerakhir ? date('d-m-Y H:i:s', strtotime($tanggalTerakhir)) : '-' ?></span>
                    </div>
                    <div id="dataTableFilter"></div>
                </div>

                <div class="table-responsive">
                    <table id="wpeUserTable" class="table table-striped table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Branch Office</th>
                                <th>Total</th>
                                <th>&lt;1 Jam</th>
                                <th>1–24 Jam</th>
                                <th>Today</th>
                                <th>1–7 Hari</th>
                                <th>&gt;7 Hari</th>
                                <th>Reliability (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "
SELECT 
    Mainbranch_Nama_Pemrakarsa AS BranchOffice,
    COUNT(*) AS Total,
    SUM(CASE 
        WHEN Last_Availability IS NOT NULL 
         AND Last_Availability <= NOW()
         AND TIMESTAMPDIFF(MINUTE, Last_Availability, NOW()) < 60 THEN 1 ELSE 0 END) AS Kurang1Jam,
    SUM(CASE 
        WHEN Last_Availability IS NOT NULL 
         AND Last_Availability <= NOW()
         AND TIMESTAMPDIFF(HOUR, Last_Availability, NOW()) BETWEEN 1 AND 23 THEN 1 ELSE 0 END) AS Antara1dan24Jam,
    SUM(CASE 
        WHEN Last_Availability IS NOT NULL 
         AND DATE(Last_Availability) = CURDATE() THEN 1 ELSE 0 END) AS Today,
    SUM(CASE 
        WHEN Last_Availability IS NOT NULL 
         AND Last_Availability <= NOW()
         AND TIMESTAMPDIFF(DAY, Last_Availability, NOW()) BETWEEN 1 AND 7 THEN 1 ELSE 0 END) AS Antara1dan7Hari,
    SUM(CASE 
        WHEN Last_Availability IS NOT NULL 
         AND Last_Availability <= NOW()
         AND TIMESTAMPDIFF(DAY, Last_Availability, NOW()) > 7 THEN 1 ELSE 0 END) AS Lebih7Hari
FROM wpe
WHERE Mainbranch_Nama_Pemrakarsa IS NOT NULL 
  AND TRIM(Mainbranch_Nama_Pemrakarsa) <> ''
GROUP BY Mainbranch_Nama_Pemrakarsa
ORDER BY Mainbranch_Nama_Pemrakarsa ASC
";

                            $result = $conn->query($sql);

                            $totalSemua = $kurang1JamSemua = $antara1dan24Semua = $todaySemua = $antara1dan7Semua = $lebih7HariSemua = 0;
                            $sumReliability = 0;
                            $branchCount = 0;

                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $reliability = $row['Total'] > 0 ? (($row['Total'] - $row['Lebih7Hari']) / $row['Total']) * 100 : 0;
                                    $reliabilityFormatted = number_format($reliability, 2);

                                    $sumReliability += $reliability;
                                    $branchCount++;

                                    if ($reliability >= 95) {
                                        $badge = '<span class="badge bg-success">' . $reliabilityFormatted . '%</span>';
                                    } elseif ($reliability >= 90) {
                                        $badge = '<span class="badge bg-warning text-dark">' . $reliabilityFormatted . '%</span>';
                                    } else {
                                        $badge = '<span class="badge bg-danger">' . $reliabilityFormatted . '%</span>';
                                    }

                                    $cols = [
                                        'Total' => $row['Total'],
                                        '<1 Jam' => $row['Kurang1Jam'],
                                        '1-24 Jam' => $row['Antara1dan24Jam'],
                                        'Today' => $row['Today'],
                                        '1-7 Hari' => $row['Antara1dan7Hari'],
                                        '>7 Hari' => $row['Lebih7Hari'],
                                        'Reliability' => $reliabilityFormatted
                                    ];

                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['BranchOffice']) . "</td>";
                                    foreach ($cols as $colName => $value) {
                                        if ($colName == 'Reliability') {
                                            echo "<td>" . $badge . "</td>";
                                        } else {
                                            if ($value > 0) {
                                                echo "<td class='clickable' onclick=\"window.location='wpe_detail.php?branch=" . urlencode($row['BranchOffice']) . "&kolom=" . urlencode($colName) . "'\">" . $value . "</td>";
                                            } else {
                                                echo "<td>$value</td>";
                                            }
                                        }
                                    }
                                    echo "</tr>";

                                    $totalSemua += $row['Total'];
                                    $kurang1JamSemua += $row['Kurang1Jam'];
                                    $antara1dan24Semua += $row['Antara1dan24Jam'];
                                    $todaySemua += $row['Today'];
                                    $antara1dan7Semua += $row['Antara1dan7Hari'];
                                    $lebih7HariSemua += $row['Lebih7Hari'];
                                }
                            } else {
                                echo "<tr><td colspan='8'>Tidak ada data Branch Office yang valid.</td></tr>";
                            }

                            $avgReliability = $branchCount > 0 ? $sumReliability / $branchCount : 0;
                            $avgReliabilityFormatted = number_format($avgReliability, 2);
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td><strong>TOTAL</strong></td>
                                <td><?= $totalSemua ?></td>
                                <td><?= $kurang1JamSemua ?></td>
                                <td><?= $antara1dan24Semua ?></td>
                                <td><?= $todaySemua ?></td>
                                <td><?= $antara1dan7Semua ?></td>
                                <td><?= $lebih7HariSemua ?></td>
                                <td><?= $avgReliabilityFormatted ?>%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        // Sidebar toggle
        document.querySelectorAll("[data-toggle='submenu']").forEach(toggle => {
            toggle.addEventListener("click", function(e) {
                e.preventDefault();
                const target = document.getElementById(this.dataset.target);
                const arrow = document.getElementById(this.dataset.arrow);
                document.querySelectorAll(".submenu").forEach(m => m !== target && m.classList.remove("show"));
                document.querySelectorAll(".right").forEach(i => i !== arrow && i.classList.replace("fa-angle-down", "fa-angle-left"));
                target.classList.toggle("show");
                arrow.classList.toggle("fa-angle-down");
                arrow.classList.toggle("fa-angle-left");
            });
        });

        const sidebar = document.querySelector('.sidebar');
        const content = document.querySelector('.content');
        const topbar = document.querySelector('.topbar');
        const sidebarToggle = document.getElementById('sidebarToggle');

        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            sidebar.classList.add('collapsed');
            content.style.marginLeft = '70px';
            topbar.style.left = '70px';
        }
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            const collapsed = sidebar.classList.contains('collapsed');
            content.style.marginLeft = collapsed ? '70px' : '250px';
            topbar.style.left = collapsed ? '70px' : '250px';
            localStorage.setItem('sidebar-collapsed', collapsed);
        });

        document.querySelectorAll('.submenu').forEach(sub => {
            if (sub.querySelector('.active')) {
                sub.classList.add('show');
                const arrow = document.getElementById(sub.id.replace('Menu', 'Arrow'));
                if (arrow) arrow.classList.replace('fa-angle-left', 'fa-angle-down');
            }
        });

        // DataTables
        $(document).ready(function() {
            var table = $('#wpeUserTable').DataTable({
                "pageLength": 24,
                "lengthChange": false,
                "order": [
                    [0, "asc"]
                ],
                "language": {
                    "search": "Cari:",
                    "zeroRecords": "Tidak ditemukan data yang sesuai",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "infoEmpty": "Tidak ada data tersedia",
                    "paginate": {
                        "first": "Awal",
                        "last": "Akhir",
                        "next": "›",
                        "previous": "‹"
                    }
                }
            });

            // Pindahkan search box ke kanan Data Tanggal
            $('#dataTableFilter').append($('.dataTables_filter'));
        });
    </script>

</body>

</html>