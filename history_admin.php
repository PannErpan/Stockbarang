<?php
require 'function.php';
require 'cek.php';

// Handler Hapus Data
if (isset($_GET['hapus'])) {
    $idhapus = intval($_GET['hapus']);
    $hapus = mysqli_query($con, "DELETE FROM request_barang WHERE id_request = '$idhapus'");

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!'); window.location.href='history_admin.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location.href='history_admin.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>History Request</title>

    <!-- CSS & Font -->
    <link href="tester.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <!-- jQuery & DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>

<body>
    <!-- Navbar -->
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
    <div class="content">
        <h2>History Request</h2>
        <button onclick="location.href='reporthistory.php'" class="btn-report">Generate Report</button>
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Pemohon</th>
                            <th>Divisi</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $ambilsemuadatastock = mysqli_query($con, "
                        SELECT 
                            r.id_request, 
                            r.tanggal_request, 
                            r.idbarang, 
                            r.qty, 
                            r.status, 
                            r.keterangan,
                            s.namabarang, 
                            s.satuan, 
                            l.username AS penerima,
                            l.divisi
                        FROM request_barang r
                        JOIN stock s ON r.idbarang = s.idbarang
                        JOIN user l ON r.iduser = l.iduser
                        ORDER BY r.tanggal_request DESC
                        ");
                        while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                            $idrequest = $data['id_request'];
                            $tanggal = $data['tanggal_request'];
                            $namabarang = $data['namabarang'];
                            $qty = $data['qty'];
                            $satuan = $data['satuan'];
                            $status = $data['status'];
                            $keterangan = $data['keterangan'];
                            $penerima = $data['penerima'];
                            $divisi = $data['divisi'];
                            ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($tanggal)); ?></td>
                                <td><?= $namabarang; ?></td>
                                <td><?= $qty; ?></td>
                                <td><?= $satuan; ?></td>
                                <td><?= $penerima; ?></td>
                                <td><?= $divisi; ?></td>
                                <td><?= ucfirst($status); ?></td>
                                <td><?= !empty($keterangan) ? $keterangan : '-'; ?></td>
                                <td>
                                    <a href="history_admin.php?hapus=<?= $idrequest; ?>"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');"
                                        class="icon-action">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DataTables Initialization -->
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                "pageLength": 15,
                "lengthMenu": [5, 10, 15, 20, 50, 100],
                "searching": true,
                "order": [[0, "desc"]],
                "language": {
                    "search": "Cari Barang:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                    "infoEmpty": "Tidak ada data yang tersedia",
                    "infoFiltered": "(disaring dari _MAX_ total data)"
                }
            });
        });
    </script>
</body>

</html>