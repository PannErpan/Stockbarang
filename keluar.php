<?php
require 'function.php';
require 'cek.php';
if (isset($_POST['requestbarang'])) {
    $idbarang = $_POST['idbarang'];
    $qty = $_POST['qty'];
    $keterangan = $_POST['keterangan'];
    $iduser = $_SESSION['iduser'];
    $tanggal = date("Y-m-d H:i:s");

    // Ambil username dari session
    $penerima = $_SESSION['username'];

    $insert = mysqli_query($con, "INSERT INTO request_barang (idbarang, qty, iduser, tanggal_request, keterangan, divisi, penerima) 
        VALUES ('$idbarang', '$qty', '$iduser', '$tanggal', '$keterangan', 'pending', '$penerima')");

    if ($insert) {
        echo "<script>alert('Request berhasil!'); window.location.href='request.php';</script>";
    } else {
        echo "<script>alert('Request gagal!'); window.location.href='request.php';</script>";
    }
}

if (isset($_GET['id'])) {
    $id_keluar = (int) $_GET['id'];

    // Query untuk menghapus data
    $deleteQuery = "DELETE FROM keluar WHERE id_keluar = ?";
    if ($stmt = mysqli_prepare($con, $deleteQuery)) {
        mysqli_stmt_bind_param($stmt, "i", $id_keluar);
        $success = mysqli_stmt_execute($stmt);

        // Cek keberhasilan penghapusan
        if ($success) {
            echo "<script>
                    alert('Data berhasil dihapus!');
                    window.location='keluar.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data!');
                    window.location='keluar.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Terjadi kesalahan pada server!');
                window.location='keluar.php';
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Keluar Barang</title>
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

    <div class="content">
        <h2>Barang Keluar</h2>
        <button onclick="location.href='reportkeluar.php'" class="btn-report">Generate Report</button>
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Tanggal Keluar</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Penerima</th>
                            <th>Divisi</th>
                            <th>Approved by</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ambilsemuadatastock = mysqli_query($con, "
                        SELECT k.*, s.namabarang, s.satuan, l.divisi, l.username AS penerima, k.pekerja
                        FROM keluar k
                        LEFT JOIN stock s ON k.idbarang = s.idbarang
                        LEFT JOIN request_barang r ON k.id_request = r.id_request
                        LEFT JOIN user l ON r.iduser = l.iduser
                    ");
                        while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                            $id_keluar = $data['id_keluar'];
                            $tanggal_keluar = $data['tanggal_keluar'];
                            $namabarang = $data['namabarang'];
                            $qty = $data['qty'];
                            $satuan = $data['satuan'];
                            $divisi = $data['divisi'];
                            $penerima = $data['penerima']; // Ambil dari kolom penerima di tabel keluar
                            $pekerja = $data['pekerja']; // Ambil dari kolom pekerja di tabel keluar
                            ?>
                            <tr>
                                <td><?= $tanggal_keluar; ?></td>
                                <td><?= $namabarang; ?></td>
                                <td><?= $qty; ?></td>
                                <td><?= $satuan; ?></td>
                                <td><?= $divisi ?></td>
                                <td><?= $penerima; ?></td>
                                <td><?= $pekerja; ?></td> <!-- Pekerja (admin yang approve) -->
                                <td>
                                    <a href="keluar.php?id=<?= $id_keluar; ?>"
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

        <script>
            $(document).ready(function () {
                $('#dataTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [5, 10],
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
            });
        </script>
    </div>
</body>

</html>