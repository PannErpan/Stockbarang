<?php
// Mengaktifkan error reporting untuk debugging (Hapus atau nonaktifkan di produksi)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ------------------------
// Koneksi ke Database
// ------------------------
require('function.php');
require('cek.php');

// Menghitung Data untuk Dashboard
$sql_stock = "SELECT COUNT(*) as total_stock FROM stock";
$result_stock = $con->query($sql_stock);
$total_stock = $result_stock->fetch_assoc()['total_stock'] ?? 0;

$sql_masuk = "SELECT COUNT(*) as total_masuk FROM masuk";
$result_masuk = $con->query($sql_masuk);
$total_masuk = $result_masuk->fetch_assoc()['total_masuk'] ?? 0;

$sql_keluar = "SELECT COUNT(*) as total_keluar FROM keluar";
$result_keluar = $con->query($sql_keluar);
$total_keluar = $result_keluar->fetch_assoc()['total_keluar'] ?? 0;

// Query untuk mengambil data dari tabel stock
$sql = "SELECT namabarang, stock FROM stock";
$result = mysqli_query($con, $sql);

// Inisialisasi array untuk labels dan data
$labels = [];
$data = [];

// Loop data dari hasil query
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $labels[] = $row['namabarang'];
        $data[] = $row['stock'];
    }
} else {
    echo "Tidak ada data!";
}

// Menutup koneksi
$con->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Information -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - Charts</title>

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="charts.css" />
    <style>
        canvas {
            max-width: 100%;
            height: 400px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="navbar">
        <h1><?php echo $_SESSION['username']; ?></h1>
    </header>

    <!-- Sidebar Menu -->
    <div class="sidenav">
        <nav>
            <h4>Menu Utama</h4>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            
            <h4>Kelola Barang</h4>
            <a href="index.php"><i class="fas fa-boxes"></i> Stock Barang</a>
            <a href="masuk.php"><i class="fas fa-arrow-down"></i> Barang Masuk</a>
            <a href="keluar.php"><i class="fas fa-arrow-up"></i> Barang Keluar</a>
            
            <h4>Request System</h4>
            <a href="request_admin.php"><i class="fas fa-clipboard-list"></i> Request</a>
            <a href="history_admin.php"><i class="fas fa-history"></i> History</a>
            
            <h4>Admin Tools</h4>
            <a href="data_pegawai.php"><i class="fas fa-users"></i> Data Pegawai</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container-fluid">
            <h2 class="content">Dashboard - Charts</h2>
        </div>

        <!-- Dashboard Cards -->
        <section class="cards">
            <div class="card">
                <div class="card-content">
                    <div class="number"><?php echo $total_stock; ?></div>
                    <div class="card-name">Data Stock</div>
                </div>
                <div class="icon-box">
                    <i class="fa-solid fa-box"></i>
                </div>
            </div>

            <div class="card">
                <div class="card-content">
                    <div class="number"><?php echo $total_masuk; ?></div>
                    <div class="card-name">Data Masuk</div>
                </div>
                <div class="icon-box">
                    <i class="fa-solid fa-arrow-down"></i>
                </div>
            </div>

            <div class="card">
                <div class="card-content">
                    <div class="number"><?php echo $total_keluar; ?></div>
                    <div class="card-name">Data Keluar</div>
                </div>
                <div class="icon-box">
                    <i class="fa-solid fa-arrow-up"></i>
                </div>
            </div>
        </section>

        <!-- Charts Section -->
        <section class="charts">
            <div class="chart">
                <h2>Data Stock Barang</h2>
                <canvas id="BarChart"></canvas>
            </div>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <script>
        // Data dari PHP
        const labels = <?php echo json_encode($labels); ?>; // Data label (namabarang)
        const data = <?php echo json_encode($data); ?>; // Data nilai (stock)

        // Konfigurasi Chart.js
        const ctx1 = document.getElementById('BarChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: labels, // Data label
                datasets: [{
                    label: 'Stock Barang',
                    data: data, // Data nilai
                    backgroundColor: 'rgba(54, 162, 235, 0.2)', // Warna bar
                    borderColor: 'rgba(54, 162, 235, 1)', // Warna border bar
                    borderWidth: 1 // Ketebalan border
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true // Mulai dari 0 pada sumbu Y
                    }
                }
            }
        });

        // Data dari PHP
        const dataFromPHP = {
            stock: <?php echo $total_stock; ?>,
            masuk: <?php echo $total_masuk; ?>,
            keluar: <?php echo $total_keluar; ?>
        };

    </script>
</body>

</html>