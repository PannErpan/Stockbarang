<?php
require '../function.php';
require '../cek.php';

// Ambil iduser dari session
$iduser = $_SESSION['iduser'];

// Query untuk mengambil data request dari user yang login
$ambilsemuadatastock = mysqli_query($con, "
    SELECT r.id_request, r.tanggal_request, r.idbarang, r.qty, r.status, r.keterangan, 
           s.namabarang, l.username AS penerima
    FROM request_barang r
    JOIN stock s ON r.idbarang = s.idbarang
    JOIN user l ON r.iduser = l.iduser
    WHERE r.iduser = '$iduser'
    ORDER BY r.tanggal_request DESC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>History Request</title>

    <!-- CSS & Font -->
    <link href="../tester.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- jQuery & DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <header class="navbar">
        <h1><?php echo $_SESSION['username']; ?></h1>
    </header>

    <!-- Sidebar -->
    <aside class="sidenav">
        <nav>
            <h4>Data Barang</h4>
            <a href="index_user.php"><i class="fas fa-boxes"></i> Stock Barang</a>
            <a href="request.php"><i class="fas fa-clipboard-list"></i> Request</a>
            <a href="history.php"><i class="fas fa-history"></i> History</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="content">
        <h2>History Request</h2>

        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Perequest</th>
                            <th>Status</th>
                            <th>Keterangan</th>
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
                            u.username AS penerima
                        FROM request_barang r
                        JOIN stock s ON r.idbarang = s.idbarang
                        JOIN user u ON r.iduser = u.iduser
                        WHERE r.iduser = '$iduser'
                        ORDER BY r.tanggal_request DESC
                    ");                                   
                        // Loop untuk menampilkan data dari query yang sudah dieksekusi
                        while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                            $idrequest = $data['id_request'];
                            $tanggal = $data['tanggal_request'];
                            $namabarang = $data['namabarang'];
                            $qty = $data['qty'];
                            $satuan = $data['satuan'];
                            $status = $data['status'];
                            $keterangan = $data['keterangan'];
                            $penerima = $data['penerima']; // Username penerima yang diambil dari tabel login
                            ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($tanggal)); ?></td>
                                <td><?= $namabarang; ?></td>
                                <td><?= $qty; ?></td>
                                <td><?= $satuan; ?></td>
                                <td><?= $penerima; ?></td>
                                <td><?= ucfirst($status); ?></td>
                                <td><?= !empty($keterangan) ? $keterangan : '-'; ?></td>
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
