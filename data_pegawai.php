<?php
require 'function.php';
require 'cek.php';

// Ambil data user dan admin dari tabel login
$query = "SELECT iduser, username, email, divisi, 'user' AS tipe FROM user
          UNION
          SELECT idadmin AS iduser, username, email, divisi, 'admin' AS tipe FROM admin";
$result = mysqli_query($con, $query);

// Handle delete
if (isset($_GET['delete']) && isset($_GET['tipe'])) {
    $iduser = $_GET['delete'];
    $tipe = $_GET['tipe'];

    if ($tipe == 'user') {
        $deleteQuery = "DELETE FROM user WHERE iduser = '$iduser'";
    } else if ($tipe == 'admin') {
        $deleteQuery = "DELETE FROM admin WHERE idadmin = '$iduser'";
    }

    $deleteResult = mysqli_query($con, $deleteQuery);

    if ($deleteResult) {
        echo "<script>alert('User berhasil dihapus.'); window.location.href='data_pegawai.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus user.'); window.location.href='data_pegawai.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Data Pegawai</title>
    <link href="tester.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body>
    <header class="navbar">
        <h1><?php echo $_SESSION['username']; ?></h1>
    </header>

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

    <div class="content">
        <h2>Data Pegawai</h2>
        <button onclick="location.href='register.php'" class="btn-primary">Tambah Data</button>
        <button onclick="location.href='reportdata.php'" class="btn-report">Generate Report</button>

        <div class="table-wrapper">
            <table class="table" id="dataTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Data Pegawai</th>
                        <th>Email</th>
                        <th>Divisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    while ($data = mysqli_fetch_array($result)) {
                        $iduser = $data['iduser'];
                        $username = $data['username'];
                        $email = $data['email'];
                        $divisi = $data['divisi'];
                        $tipe = $data['tipe'];
                        ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $username; ?></td>
                            <td><?= $email; ?></td>
                            <td><?= $divisi; ?></td>
                            <td>
                                <a href="edituser.php?id=<?= $iduser; ?>&tipe=<?= $tipe; ?>" class="icon-action">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="data_pegawai.php?delete=<?= $iduser; ?>&tipe=<?= $tipe; ?>"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?');"
                                    class="icon-action">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            if (!$.fn.DataTable.isDataTable('#dataTable')) {
                $('#dataTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [5, 10, 15, 20, 50, 100],
                    "searching": true,
                    "language": {
                        "search": "Cari User:",
                        "lengthMenu": "Tampilkan _MENU_ data per halaman",
                        "zeroRecords": "Data tidak ditemukan",
                        "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                        "infoEmpty": "Tidak ada data yang tersedia",
                        "infoFiltered": "(disaring dari _MAX_ total data)"
                    }
                });
            }
        });
    </script>
</body>

</html>