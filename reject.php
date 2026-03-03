<?php
require 'function.php';
require 'cek.php';

if (isset($_POST['idReject']) && isset($_POST['keterangan'])) {
    $ids = explode(',', $_POST['idReject']);
    $alasan = mysqli_real_escape_string($con, $_POST['keterangan']);

    foreach ($ids as $id) {
        $id_clean = htmlspecialchars($id);
        mysqli_query($con, "UPDATE request_barang SET status='rejected', keterangan='$alasan' WHERE id_request='$id_clean'");
    }

    echo "<script>
        alert('Request berhasil ditolak!');
        window.location.href = 'request_admin.php';
    </script>";
} else {
    echo "<script>
        alert('Data tidak lengkap!');
        window.location.href = 'request_admin.php';
    </script>";
}
