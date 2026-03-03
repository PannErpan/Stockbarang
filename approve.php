<?php
require 'function.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Anda harus login sebagai admin.'); window.location.href='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_requests = $_POST['id_request']; // array id request yang dicentang
    $pekerja = $_SESSION['username']; // admin yang approve

    // Cek jika ada id_request
    if (empty($id_requests)) {
        echo "<script>alert('Tidak ada request yang dipilih!'); window.location.href='request_admin.php';</script>";
        exit;
    }

    foreach ($id_requests as $id_request) {
        // Ambil data permintaan
        $get = mysqli_query($con, "SELECT * FROM request_barang WHERE id_request='$id_request' AND status='pending'");
        if (!$get || mysqli_num_rows($get) == 0) {
            echo "<script>alert('Data permintaan tidak ditemukan atau sudah diproses!'); window.location.href='request_admin.php';</script>";
            exit;
        }

        $row = mysqli_fetch_assoc($get);

        $idbarang = $row['idbarang'];
        $qty = $row['qty'];
        $iduser = $row['iduser'];

        // Ambil username user dari tabel login
        $get_user = mysqli_query($con, "SELECT username FROM user WHERE iduser = '$iduser'");
        $data_user = mysqli_fetch_assoc($get_user);
        $penerima = $data_user['username'];

        // Cek stok sekarang
        $cek_stok = mysqli_query($con, "SELECT stock FROM stock WHERE idbarang='$idbarang'");
        if (!$cek_stok) {
            echo "<script>alert('Gagal mengambil data stok!'); window.location.href='request_admin.php';</script>";
            exit;
        }

        $stok_data = mysqli_fetch_assoc($cek_stok);
        $stok_sekarang = $stok_data['stock'];

        if ($stok_sekarang >= $qty) {
            // Kurangi stok
            $stok_baru = $stok_sekarang - $qty;
            if (!mysqli_query($con, "UPDATE stock SET stock='$stok_baru' WHERE idbarang='$idbarang'")) {
                echo "<script>alert('Gagal mengurangi stok!'); window.location.href='request_admin.php';</script>";
                exit;
            }

            // Periksa apakah id_request sudah ada di tabel keluar (untuk menghindari duplikasi)
            $cek_keluar = mysqli_query($con, "SELECT * FROM keluar WHERE id_request='$id_request'");
            if (mysqli_num_rows($cek_keluar) > 0) {
                echo "<script>alert('Permintaan sudah diproses sebelumnya!'); window.location.href='request_admin.php';</script>";
                exit;
            }

            // Tambahkan ke tabel keluar dan sertakan id_request
            if (!mysqli_query($con, "INSERT INTO keluar (idbarang, iduser, qty, penerima, pekerja, tanggal_keluar, id_request)
                                    VALUES ('$idbarang', '$iduser', '$qty', '$penerima', '$pekerja', NOW(), '$id_request')")) {
                echo "<script>alert('Gagal memproses keluar barang!'); window.location.href='request_admin.php';</script>";
                exit;
            }

            // Update status request menjadi approved
            if (!mysqli_query($con, "UPDATE request_barang SET status='approved' WHERE id_request='$id_request'")) {
                echo "<script>alert('Gagal mengupdate status permintaan!'); window.location.href='request_admin.php';</script>";
                exit;
            }

        } else {
            echo "<script>alert('Stok tidak cukup untuk item ID $idbarang!'); window.location.href='request_admin.php';</script>";
            exit;
        }
    }

    echo "<script>alert('Permintaan berhasil di-approve!'); window.location.href='request_admin.php';</script>";
} else {
    header("Location: request_admin.php");
}
?>
