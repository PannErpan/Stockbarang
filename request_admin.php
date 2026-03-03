<?php
require 'function.php';
require 'cek.php';

if (isset($_GET['id'])) {
    $id_request = htmlspecialchars($_GET['id']);

    // Ambil data request_barang + nama user
    $query = mysqli_query($con, "SELECT rb.*, u.nama AS nama_user 
                                 FROM request_barang rb 
                                 JOIN user u ON rb.iduser = u.iduser 
                                 WHERE rb.id_request='$id_request'");
    $data = mysqli_fetch_array($query);

    // Ambil data
    $idbarang = $data['idbarang'];
    $qty = $data['qty'];
    $status = 'approved';
    $tanggal_keluar = date('Y-m-d');
    $pekerja = $data['nama_user']; // <-- otomatis isi nama yang request

    // Insert ke tabel keluar
    $insertQuery = mysqli_query($con, "INSERT INTO keluar (idbarang, qty, status, tanggal_keluar, pekerja) 
                                      VALUES ('$idbarang', '$qty', '$status', '$tanggal_keluar', '$pekerja')");

    // Jika insert berhasil, hapus data dari request_barang
    if ($insertQuery) {
        $deleteQuery = mysqli_query($con, "DELETE FROM request_barang WHERE id_request='$id_request'");
        echo "<script>
                alert('Request berhasil diproses dan barang telah keluar!');
                window.location.href = 'request_admin.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memproses request!');
                window.location.href = 'request_admin.php';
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
    <title>Request Data</title>
    <link href="tester.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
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
        <h2>Request Barang</h2>

        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Perequest</th>
                            <th>Divisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $groupQuery = mysqli_query($con, "
                        SELECT DISTINCT rb.tanggal_request, rb.iduser, u.divisi 
                        FROM request_barang rb 
                        JOIN user u ON rb.iduser = u.iduser 
                        WHERE rb.status = 'pending' 
                        ORDER BY rb.tanggal_request DESC
                    ");                    
                        while ($group = mysqli_fetch_array($groupQuery)) {
                            $tanggal_request = $group['tanggal_request'];
                            $iduser = $group['iduser'];
                            $divisi = $group['divisi'];  // Ambil nilai divisi dari hasil query
                            
                            // Ambil username user dari tabel user
                            $result = mysqli_query($con, "SELECT * FROM user WHERE iduser = '$iduser'");
                            $user_data = mysqli_fetch_array($result);
                            $username = $user_data['username'];
                        ?>
                            <tr>
                                <td><?= $tanggal_request; ?></td>
                                <td><?= $username; ?></td>
                                <td><?= $divisi; ?></td>
                                <td>
                                    <button class="btn-detail" onclick="openDetailModal('<?= $tanggal_request; ?>', '<?= $iduser; ?>')"><i class='fas fa-eye'></i> Lihat Detail</button>
                                </td>
                            </tr>
                        <?php } ?>                        
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Detail -->
        <div id="modalDetail" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeDetailModal()">&times;</span>
                <h2>Detail Permintaan</h2>
                <div id="detailContainer"></div>
            </div>
        </div>

        <!-- Modal Reject -->
        <div id="modalReject" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeRejectModal()">&times;</span>
                <h2>Reject Request</h2>
                <form action="reject.php" method="POST">
                    <input type="hidden" id="idReject" name="idReject">
                    <label for="keterangan">Alasan Penolakan:</label>
                    <textarea id="keterangan" name="keterangan" rows="4" placeholder="Masukkan alasan penolakan..." required></textarea>
                    <div class="modal-actions">
                        <button type="button" onclick="closeRejectModal()">Batal</button>
                        <button type="submit">Kirim</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openDetailModal(tanggal, iduser) {
                $('#detailContainer').html(''); // Kosongkan konten modal terlebih dahulu

                $.ajax({
                    url: 'get_detail_request.php',
                    type: 'POST',
                    data: { tanggal: tanggal, iduser: iduser },
                    success: function (response) {
                        $('#detailContainer').html(response);
                        $('#modalDetail').css('display', 'block');
                    }
                });
            }

            function closeDetailModal() {
                $('#modalDetail').fadeOut(300, function() {
                    $('#detailContainer').html('');
                });
            }

            function openRejectModal(id) {
                $('#modalReject').css('display', 'block');
                $('#idReject').val(id);
            }

            function closeRejectModal() {
                $('#modalReject').css('display', 'none');
            }

            $(document).ready(function () {
                $('#dataTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [5, 10],
                    "searching": true,
                    "language": {
                        "search": "Cari Request:",
                        "lengthMenu": "Tampilkan _MENU_ data per halaman",
                        "zeroRecords": "Data tidak ditemukan",
                        "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                        "infoEmpty": "Tidak ada data yang tersedia",
                        "infoFiltered": "(disaring dari _MAX_ total data)"
                    }
                });
            });
        </script>

        <style>
            .modal {
                display: none;
                position: fixed;
                z-index: 999;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
            }

            .modal-content {
                background-color: #fff;
                margin-left: 33%;
                margin-top: 90px;
                padding: 20px;
                border-radius: 12px;
                width: 100%;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                animation: fadeIn 0.3s ease-in-out;
            }

            .close {
                float: right;
                font-size: 20px;
                cursor: pointer;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: scale(0.95);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            .modal-actions {
                margin-top: 15px;
                display: flex;
                gap: 10px;
            }
        </style>
    </div>
</body>
</html>
