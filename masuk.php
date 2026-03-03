<?php
require 'function.php';
require 'cek.php';
if (isset($_GET['id'])) {
    $idmasuk = (int) $_GET['id'];

    // Query untuk menghapus data
    $deleteQuery = "DELETE FROM masuk WHERE idmasuk = ?";
    if ($stmt = mysqli_prepare($con, $deleteQuery)) {
        mysqli_stmt_bind_param($stmt, "i", $idmasuk);
        $success = mysqli_stmt_execute($stmt);

        // Cek keberhasilan penghapusan
        if ($success) {
            echo "<script>
                    alert('Data berhasil dihapus!');
                    window.location='masuk.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data!');
                    window.location='masuk.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Terjadi kesalahan pada server!');
                window.location='masuk.php';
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
    <title>Barang Masuk</title>

    <!-- CSS & Font -->
    <link href="tester.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- jQuery & DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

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
    <div class="content">
        <h2>Barang Masuk</h2>
        <div class="actions">
            <button class="btn-primary" onclick="openModal()">Tambah Barang</button>
            <button onclick="location.href='reportmasuk.php'" class="btn-report">Generate Report</button>
        </div>
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Penerima</th>
                            <th>Suplier</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ambilsemuadatastock = mysqli_query($con, 'SELECT * FROM masuk m, stock s WHERE s.idbarang = m.idbarang');
                        while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                            $idmasuk = $data['idmasuk']; // Pastikan ada kolom idmasuk di tabel "masuk"
                            $tanggal = $data['tanggal'];
                            $namabarang = $data['namabarang'];
                            $qty = $data['qty'];
                            $satuan = $data['satuan'];
                            $keterangan = $data['keterangan'];
                            $suplier = $data['suplier'];
                            ?>
                            <tr>
                                <td><?= $tanggal; ?></td>
                                <td><?= $namabarang; ?></td>
                                <td><?= $qty; ?></td>
                                <td><?= $satuan; ?></td>
                                <td><?= $keterangan; ?></td>
                                <td><?= $suplier; ?></td>
                                <td>
                                    <!-- Tombol Edit -->
                                    <a href="edit_masuk.php?id=<?= $idmasuk; ?>" class="icon-action">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <!-- Tombol Delete -->
                                    <a href="masuk.php?id=<?= $idmasuk; ?>"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');"
                                        class="icon-action">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php }
                        ; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <!-- Modal -->
    <div class="modal" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content fancy-form">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Barang Masuk</h4>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <label>Nama Barang</label>
                        <select name="barangnya" class="form-control fancy">
                            <?php
                            $ambilsemuadatanya = mysqli_query($con, "SELECT * FROM stock");
                            while ($fetcharray = mysqli_fetch_array($ambilsemuadatanya)) {
                                $namabarangnya = $fetcharray['namabarang'];
                                $idbarangnya = $fetcharray['idbarang'];
                                $suplier = $fetcharray['suplier'];
                                ?>
                                <option value="<?= $idbarangnya; ?>"><?= $namabarangnya; ?> (<?= $suplier; ?>)</option>
                            <?php } ?>
                        </select>

                        <label>Quantity</label>
                        <input type="number" name="qty" placeholder="Masukkan jumlah" class="form-control fancy"
                            required>

                        <label>Suplier</label>
                        <input type="text" name="suplier" placeholder="Nama suplier" class="form-control fancy"
                            required>

                        <input type="hidden" name="penerima" value="<?php echo $_SESSION['username']; ?>">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn-primary" name="barangmasuk">Submit</button>
                        <button type="button" class="btn-reject" onclick="closeModal()">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Modal Script -->
    <script>
        function openModal() {
            document.getElementById('myModal').style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent scrolling when modal is open
        }

        function closeModal() {
            document.getElementById('myModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }
    </script>

    <!-- DataTables Initialization -->
    <script>
        $(document).ready(function () {
            // Cek apakah DataTable sudah diinisialisasi
            if (!$.fn.DataTable.isDataTable('#dataTable')) {
                $('#dataTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 15, 20, 50, 100],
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
    </script>
</body>

</html>