<?php
require 'function.php';
require 'cek.php';

// Logika menambah barang
if (isset($_POST['addnewbarang'])) {
    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];
    $satuan = $_POST['satuan'];


    $checkQuery = "SELECT * FROM stock WHERE namabarang = ?";
    $stmt = mysqli_prepare($con, $checkQuery);
    mysqli_stmt_bind_param($stmt, "s", $namabarang);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Barang sudah ada!'); window.location='index.php';</script>";
    } else {
        $stock = 0;
        $insertQuery = "INSERT INTO stock (namabarang, deskripsi, stock, satuan) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($con, $insertQuery);
        mysqli_stmt_bind_param($stmt, "ssis", $namabarang, $deskripsi, $stock, $satuan); 

        $insertResult = mysqli_stmt_execute($stmt);

        if ($insertResult) {
            echo "<script>alert('Barang berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    }

}

// Logika menghapus barang
if (isset($_GET['id'])) {
    $idbarang = $_GET['id'];

    $deleteQuery = "DELETE FROM stock WHERE idbarang = ?";
    $stmt = mysqli_prepare($con, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $idbarang);
    $deleteResult = mysqli_stmt_execute($stmt);

    if ($deleteResult) {
        echo "<script>alert('Barang berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus barang!'); window.location='index.php';</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Stock Barang</title>
    <link href="tester.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        .warning-box {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .warning-box i {
            font-size: 18px;
        }
    </style>
</head>

<body>
    <header class="navbar">
        <h1><?php echo $_SESSION['username']; ?></h1>
    </header>

    <!-- Sidebar -->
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
        <h2>Stock Barang</h2>
        <?php
        $cekstok = mysqli_query($con, "SELECT * FROM stock WHERE stock < 20");
        if (mysqli_num_rows($cekstok) > 0): ?>
            <div class="warning-box">
                <i class="fas fa-exclamation-circle"></i>
                Ada barang dengan stok kurang dari 20! Segera lakukan restock ya boss!
            </div>
        <?php endif; ?>

        <div class="actions">
            <button class="btn-primary" onclick="openModal()">Tambah Barang</button>
            <button onclick="location.href='reportstock.php'" class="btn-report">Generate Report</button>
        </div>

        <div class="table-wrapper">
            <table class="table" id="dataTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Deskripsi</th>
                        <th>Stock</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ambilsemuadatastock = mysqli_query($con, "SELECT * FROM stock");
                    $i = 1;
                    while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                        $namabarang = $data['namabarang'];
                        $deskripsi = $data['deskripsi'];
                        $satuan = $data['satuan'];
                        $stock = $data['stock'];
                        $idb = $data['idbarang'];
                        ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $namabarang; ?></td>
                            <td><?= $deskripsi; ?></td>
                            <td><?= $stock; ?></td>
                            <td><?= $satuan; ?></td>
                            <td>
                                <a href="edit.php?id=<?= $idb; ?>" class="icon-action">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="index.php?id=<?= $idb; ?>"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?');"
                                    class="icon-action">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="myModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h4>
                    <i class="fas fa-box-open"></i>
                    Tambah Barang Baru
                </h4>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="namabarang">
                            <i class="fas fa-box"></i> Nama Barang
                        </label>
                        <input type="text" name="namabarang" id="namabarang" class="form-control" required
                            placeholder="Masukkan nama barang">
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">
                            <i class="fas fa-align-left"></i> Deskripsi
                        </label>
                        <input type="text" name="deskripsi" id="deskripsi" class="form-control" required
                            placeholder="Masukkan deskripsi barang">
                    </div>
                    <div class="form-group">
                        <label for="satuan">
                            <i class="fas fa-balance-scale"></i> Satuan
                        </label>
                        <div class="select-wrapper">
                            <select name="satuan" id="satuan" class="form-control" required>
                                <option value="" disabled selected>Pilih satuan</option>
                                <option value="pcs">Pieces (pcs)</option>
                                <option value="unit">Unit</option>
                                <option value="kg">Kilogram (kg)</option>
                                <option value="liter">Liter</option>
                                <option value="box">Box</option>
                                <option value="pack">Pack</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-reject" onclick="closeModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary" name="addnewbarang">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>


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

    <script>
        $(document).ready(function () {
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
    </script>
</body>

</html>