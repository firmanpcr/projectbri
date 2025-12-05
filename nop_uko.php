<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['level'] != 'user') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Query awal untuk render tabel pertama kali
$query = "
    SELECT 
        uker_nama_implementor AS brand_office,
        mid AS tid,
        nama_merchant,
        last_available
    FROM edc_merchant_raw
    WHERE status_available IN (2,3,4,5)
";
$result = mysqli_query($conn, $query);

$rows = [];
$now = new DateTime();
while ($row = mysqli_fetch_assoc($result)) {
    if (!empty($row['last_available'])) {
        $last = new DateTime($row['last_available']);
        $days = $last->diff($now)->days;
        if ($days > 5) {
            $row['days_nop'] = $days;
            $rows[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data NOP UKO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #343a40;
            color: #fff;
            overflow-y: auto;
            padding-top: 10px;
            transition: all .3s;
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            width: 60px;
        }

        .sidebar a,
        .sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar a:hover,
        .sidebar .nav-link.active {
            background: #495057;
        }

        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height .4s ease;
            padding-left: 30px;
        }

        .submenu.show {
            max-height: 500px;
        }

        .topbar {
            background: #007bff;
            color: white;
            height: 60px;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 1000;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 20px;
            transition: left .3s;
            gap: 10px;
            font-weight: bold;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
            margin-top: 60px;
            transition: margin-left .3s;
        }

        table.dataTable thead th {
            background: linear-gradient(90deg, #0d6efd, #084298);
            color: #fff;
            font-weight: 600;
            text-align: center;
        }

        .nop-high {
            background: #f8d7da;
        }

        .nop-medium {
            background: #fff3cd;
        }

        @media(max-width:768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
                margin-top: 60px;
            }

            .topbar {
                left: 0;
            }
        }
    </style>
</head>

<body>

    <!-- ===== Sidebar ===== -->
    <div class="sidebar">
        <div class="d-flex justify-content-between align-items-center px-2 mb-2">
            <i class="fas fa-cogs"></i>
            <button id="sidebarToggle"><i class="fas fa-bars"></i></button>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="dashboard.php" class="nav-link d-flex align-items-center"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
            <li class="nav-item">
                <a href="#" class="nav-link d-flex justify-content-between align-items-center" data-toggle="submenu" data-target="ukoMenu" data-arrow="ukoArrow">
                    <i class="fas fa-user-tie"></i><span>UKO</span><i class="fas fa-angle-left right" id="ukoArrow"></i>
                </a>
                <ul class="submenu flex-column" id="ukoMenu">
                    <li><a href="relia_uko.php" class="nav-link">Reliability</a></li>
                    <li><a href="produk_uko.php" class="nav-link">Produktifitas</a></li>
                    <li><a href="nop_uko.php" class="nav-link active">NOP</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link d-flex justify-content-between align-items-center" data-toggle="submenu" data-target="merchantMenu" data-arrow="merchantArrow">
                    <i class="fas fa-store"></i><span>Merchant</span><i class="fas fa-angle-left right" id="merchantArrow"></i>
                </a>
                <ul class="submenu flex-column" id="merchantMenu">
                    <li><a href="nop_merchant.php" class="nav-link">NOP Berulang</a></li>
                    <li><a href="relia_merchant.php" class="nav-link">Reliability</a></li>
                    <li><a href="produk_merchant.php" class="nav-link">Produktifitas</a></li>
                    <li><a href="fms_merchant.php" class="nav-link">Reliability FMS</a></li>
                    <li><a href="time_merchant.php" class="nav-link">Time Series</a></li>
                    <li><a href="#uker.php" class="nav-link">Group Uker</a></li>
                    <li><a href="vendor.php" class="nav-link">Group Vendor</a></li>
                    <li><a href="time.php" class="nav-link">Time Series</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link d-flex justify-content-between align-items-center" data-toggle="submenu" data-target="brilinkMenu" data-arrow="brilinkArrow">
                    <i class="fas fa-link"></i><span>BRILink</span><i class="fas fa-angle-left right" id="brilinkArrow"></i>
                </a>
                <ul class="submenu flex-column" id="brilinkMenu">
                    <li><a href="relia_bri.php" class="nav-link">Reliability</a></li>
                    <li><a href="produk_bri.php" class="nav-link">Produktifitas</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link d-flex justify-content-between align-items-center" data-toggle="submenu" data-target="monitoringMenu" data-arrow="monitoringArrow">
                    <i class="fas fa-chart-line"></i><span>Monitoring</span><i class="fas fa-angle-left right" id="monitoringArrow"></i>
                </a>
                <ul class="submenu flex-column" id="monitoringMenu">
                    <li><a href="#" class="nav-link">Reliability</a></li>
                    <li><a href="#" class="nav-link">NOP Berulang</a></li>
                    <li><a href="#" class="nav-link">BRILink MPOS</a></li>
                    <li><a href="#" class="nav-link">Merchant All</a></li>
                    <li><a href="#" class="nav-link">Produktifitas UKO</a></li>
                    <li><a href="#" class="nav-link">Produktifitas Merchant</a></li>
                    <li><a href="#" class="nav-link">Pending BA MMS</a></li>
                </ul>
            </li>
            <li class="nav-item static mt-3">
                <a href="#" class="nav-link"><i class="fas fa-file-alt"></i><span>Lapor Pemasangan MPOS</span></a>
                <a href="#" class="nav-link"><i class="fas fa-search"></i><span>Tracking EDC</span></a>
                <a href="edc_rusak_user.php" class="nav-link"><i class="fas fa-exclamation-circle"></i><span>EDC RUSAK</span></a>
                <a href="#" class="nav-link"><i class="fas fa-exclamation-circle"></i><span>Cek Kode Error</span></a>
                <a href="panduan_konfigurasi_edc.php" class="nav-link"><i class="fas fa-book"></i><span>Panduan Konfigurasi EDC</span></a>
            </li>
            <li class="nav-item stok mt-3">
                <a href="#" class="nav-link d-flex justify-content-between align-items-center" data-toggle="submenu" data-target="stokMenu" data-arrow="stokArrow">
                    <i class="fas fa-box"></i><span>Stok</span><i class="fas fa-angle-left right" id="stokArrow"></i>
                </a>
                <ul class="submenu flex-column show" id="stokMenu">
                    <li><a href="edc.php" class="nav-link">EDC</a></li>
                    <li><a href="termal.php" class="nav-link">Termal</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <!-- ===== Topbar ===== -->
    <div class="topbar">
        <span>👤 <?= $_SESSION['username']; ?></span>
        <a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- ===== Konten ===== -->
    <div class="content">
        <div class="d-flex justify-content-end mb-2">
            <button id="saveJPG" class="btn btn-success btn-sm">Save as JPG</button>
        </div>

        <div id="capture-area">
            <h2 class="mb-2">Data NOP UKO</h2>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span id="tanggal" class="fw-semibold">Data tanggal: <?php echo date("d-m-Y H:i:s"); ?></span>
                <div id="nopSearch"></div>
            </div>

            <table id="nopTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Brand Office</th>
                        <th>TID</th>
                        <th>Nama Merchant</th>
                        <th>Last Available</th>
                        <th>Days NOP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r):
                        $cls = '';
                        if ($r['days_nop'] > 10) $cls = 'nop-high';
                        elseif ($r['days_nop'] > 5) $cls = 'nop-medium';
                    ?>
                        <tr class="<?= $cls ?>">
                            <td><?= htmlspecialchars($r['brand_office']) ?></td>
                            <td><?= htmlspecialchars($r['tid']) ?></td>
                            <td><?= htmlspecialchars($r['nama_merchant']) ?></td>
                            <td><?= htmlspecialchars($r['last_available']) ?></td>
                            <td><?= $r['days_nop'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        // ===== Sidebar & submenu =====
        document.querySelectorAll("[data-toggle='submenu']").forEach(function(tg) {
            tg.addEventListener("click", function(e) {
                e.preventDefault();
                let target = this.getAttribute("data-target");
                let arrow = this.getAttribute("data-arrow");
                let menu = document.getElementById(target);
                let icon = document.getElementById(arrow);
                document.querySelectorAll(".submenu").forEach(m => {
                    if (m.id !== target) m.classList.remove("show");
                });
                document.querySelectorAll(".right").forEach(i => {
                    if (i.id !== arrow) {
                        i.classList.replace("fa-angle-down", "fa-angle-left");
                    }
                });
                menu.classList.toggle("show");
                icon.classList.toggle("fa-angle-down");
                icon.classList.toggle("fa-angle-left");
            });
        });
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sb = document.querySelector('.sidebar');
            const ct = document.querySelector('.content');
            const tb = document.querySelector('.topbar');
            sb.classList.toggle('collapsed');
            if (sb.classList.contains('collapsed')) {
                ct.style.marginLeft = '60px';
                tb.style.left = '60px';
            } else {
                ct.style.marginLeft = '250px';
                tb.style.left = '250px';
            }
        });

        // ===== DataTables =====
        $(function() {
            var table = $('#nopTable').DataTable({
                paging: false,
                info: false,
                order: [
                    [4, 'desc']
                ],
                language: {
                    search: "Search:"
                }
            });
            $('#nopSearch').append($('#nopTable_filter'));
        });

        // ===== Realtime tanggal =====
        function updateClock() {
            const n = new Date();
            const p = x => x.toString().padStart(2, '0');
            document.getElementById('tanggal').textContent = `Data tanggal: ${p(n.getDate())}-${p(n.getMonth()+1)}-${n.getFullYear()} ${p(n.getHours())}:${p(n.getMinutes())}:${p(n.getSeconds())}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // ===== Auto update data (polling 5s) =====
        let lastCount = <?php echo count($rows); ?>;

        function fetchData() {
            $.getJSON('get_nop_uko.php', function(data) {
                if (data.length !== lastCount) {
                    lastCount = data.length;
                    const table = $('#nopTable').DataTable();
                    table.clear();
                    data.forEach(r => {
                        let cls = '';
                        if (r.days_nop > 10) cls = 'nop-high';
                        else if (r.days_nop > 5) cls = 'nop-medium';
                        table.row.add([
                            `<span class="${cls}">${r.brand_office}</span>`,
                            `<span class="${cls}">${r.tid}</span>`,
                            `<span class="${cls}">${r.nama_merchant}</span>`,
                            `<span class="${cls}">${r.last_available}</span>`,
                            `<span class="${cls}">${r.days_nop}</span>`
                        ]);
                    });
                    table.draw(false);
                }
            });
        }
        setInterval(fetchData, 5000);

        // ===== Save as JPG =====
        document.getElementById("saveJPG").addEventListener("click", function() {
            html2canvas(document.querySelector("#capture-area")).then(c => {
                let a = document.createElement('a');
                a.download = 'NOP_UKO_<?php echo date("Ymd_His"); ?>.jpg';
                a.href = c.toDataURL("image/jpeg", 1.0);
                a.click();
            });
        });
    </script>
</body>

</html>