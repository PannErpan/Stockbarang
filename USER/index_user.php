<?php
require '../function.php';
require '../cek.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Stock Barang</title>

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
    <header class="navbar">
        <h1><?php echo $_SESSION['username']; ?></h1>
    </header>
    <!-- Sidebar Navigation -->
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
        <h2>Stock Barang</h2>
        <div class="table-wrapper">
            <table class="table" id="dataTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Deskripsi</th>
                        <th>Stock</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                    $ambilsemuadatastock = mysqli_query($con, "SELECT * FROM stock BETWEEN");
                    $i = 1;
                    while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                        $namabarang = $data['namabarang'];
                        $deskripsi = $data['deskripsi'];
                        $stock = $data['stock'];
                        $satuan = $data['satuan'];
                        $idb = $data['idbarang']; // ID barang untuk proses delete
                        ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $namabarang; ?></td>
                            <td><?= $deskripsi; ?></td>
                            <td><?= $stock; ?></td>
                            <td><?= $satuan; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>


    <!-- DataTables Initialization -->
    <script>
        $(document).ready(function () {
            // Cek apakah DataTable sudah diinisialisasi
            if (!$.fn.DataTable.isDataTable('#dataTable')) {
                $('#dataTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [5, 10, 15, 20, 50, 100],
                    "searching": true,
                    "language": {
                        "search": "Cari Barang:",
                        "lengthMenu": "Tampilkan _MENU_ data per halaman",
                        "zeroRecords": "Data tidak ditemukan",
                        "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                        "infoEmpty": "Tidak ada data yang tersedia",
                        "infoFiltered": "(disaring dari _MAX_ total data)"
                    }
                });
            }
        });

        function openRequestModal(id, nama) {
            document.getElementById('modalRequest').style.display = 'block';
            document.getElementById('idbarang').value = id;
            document.getElementById('namabarang').value = nama;
        }

        function closeRequestModal() {
            document.getElementById('modalRequest').style.display = 'none';
        }
    </script>
</body>

</html>