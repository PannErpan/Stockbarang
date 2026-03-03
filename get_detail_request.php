<?php
require 'function.php';

$tanggal = $_POST['tanggal'];
$iduser = $_POST['iduser'];

// Ambil nama user dari tabel login
$getUser = mysqli_query($con, "SELECT username FROM user WHERE iduser = '$iduser'");
$userData = mysqli_fetch_array($getUser);
$username = $userData['username'];

$query = mysqli_query($con, "SELECT rb.id_request, s.namabarang, rb.qty, s.satuan
FROM request_barang rb 
JOIN stock s ON rb.idbarang = s.idbarang 
WHERE rb.tanggal_request='$tanggal' 
  AND rb.iduser='$iduser' 
  AND rb.status='pending'");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Permintaan</title>
    <script src="https://kit.fontawesome.com/yourkitid.js" crossorigin="anonymous"></script>
    <style>
        /* Styles seperti sebelumnya */
    </style>
</head>

<body>
    <div class="detail-box">
        <p><strong class="label">Username:</strong> <span class="bold-text"><?= $username ?></span></p>
        <p><strong>Tanggal:</strong> <?= $tanggal ?></p>

        <form action="approve.php" method="POST" id="formApproveAll">
            <div style="margin-bottom: 10px;">
                <input type="checkbox" id="selectAll" onchange="toggleAllCheckbox(this)">
                <label for="selectAll">Centang Semua</label>
            </div>

            <table class="detail-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_array($query)): ?>
                        <tr>
                            <td><input type="checkbox" class="checkbox-item" name="id_request[]"
                                    value="<?= $row['id_request'] ?>"></td>
                            <td><?= $row['namabarang'] ?></td>
                            <td><?= $row['qty'] ?></td>
                            <td><?= $row['satuan'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div class="modal-actions">
                <button type="submit" class="btn-approve-detail"><i class="fa-solid fa-check-double"></i>
                    Approve</button>
                <button type="button" class="btn-reject" onclick="openRejectModalMulti()"><i
                        class="fa-solid fa-xmark"></i> Reject</button>
            </div>
        </form>
    </div>

    <!-- Modal Reject Multiple -->
    <div id="rejectModalMulti" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeRejectModal('rejectModalMulti')">&times;</span>
            <h2>Alasan Penolakan</h2>
            <form action="reject.php" method="POST">
                <input type="hidden" id="rejectIdsInput" name="idReject">
                <input type="text" name="keterangan" required placeholder="Masukkan alasan penolakan"
                    style="width: 93%; height: 40px; font-size: 16px; padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">
                <br><br>
                <button type="submit" class="btn-reject-submit"><i class="fa-solid fa-xmark"></i> Tolak Request</button>
            </form>
        </div>
    </div>

    <!-- Modal Reject Single -->
    <div id="rejectModalSingle" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeRejectModal('rejectModalSingle')">&times;</span>
            <h2>Alasan Penolakan</h2>
            <form action="reject.php" method="POST">
                <input type="hidden" id="singleRejectId" name="idReject">
                <textarea name="keterangan" required placeholder="Masukkan alasan penolakan" rows="4"></textarea>
                <br><br>
                <button type="submit" class="btn-reject-submit"><i class="fa-solid fa-xmark"></i> Tolak Request</button>
            </form>
        </div>
    </div>

    <script>
        function toggleAllCheckbox(source) {
            document.querySelectorAll('.checkbox-item').forEach(cb => cb.checked = source.checked);
        }

        function openRejectModalMulti() {
            const checked = document.querySelectorAll('.checkbox-item:checked');
            if (checked.length === 0) {
                alert("Pilih minimal satu item untuk ditolak.");
                return;
            }
            const ids = Array.from(checked).map(cb => cb.value).join(',');
            document.getElementById('rejectIdsInput').value = ids;
            document.getElementById('rejectModalMulti').style.display = 'block';
        }

        function openRejectModalSingle(id) {
            document.getElementById('singleRejectId').value = id;
            document.getElementById('rejectModalSingle').style.display = 'block';
        }

        function closeRejectModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function (event) {
            const modals = ['rejectModalMulti', 'rejectModalSingle'];
            modals.forEach(id => {
                const modal = document.getElementById(id);
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }
    </script>
</body>

</html>