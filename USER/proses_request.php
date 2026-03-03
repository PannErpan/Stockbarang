<?php
include '../function.php';

// Pastikan user sudah login untuk mendapatkan email
if (!isset($_SESSION['email'])) {
    die("Anda harus login untuk mengakses fitur ini.");
}

// Memeriksa apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Periksa apakah data tersedia
    if (!isset($_POST['barang']) || !isset($_POST['jumlah'])) {
        echo "<script>alert('Data barang atau jumlah tidak tersedia. Pastikan Anda telah memilih barang dan mengisi jumlah.'); window.location.href = 'request.php';</script>";
        exit;
    }

    // Mengambil data dari form
    $barangArray = $_POST['barang']; // Array nama barang
    $jumlahArray = $_POST['jumlah']; // Array jumlah barang

    // Validasi bahwa array tidak kosong dan sama panjang
    if (empty($barangArray) || empty($jumlahArray) || count($barangArray) !== count($jumlahArray)) {
        die('Form tidak valid. Pastikan semua barang dan jumlah telah diisi.');
    }

    $iduser = $_SESSION['iduser'];

    $all_requests_successful = true;

    // Loop untuk memproses setiap barang yang diminta
    for ($i = 0; $i < count($barangArray); $i++) {
        $barang = mysqli_real_escape_string($con, $barangArray[$i]);
        $jumlah = (int)$jumlahArray[$i];

        // Validasi data input
        if (empty($barang) || $jumlah <= 0) {
            echo "<script>alert('Data barang atau jumlah tidak valid untuk permintaan ke-$i.');</script>";
            $all_requests_successful = false;
            continue;
        }

        // Ambil idbarang dulu
        $sql = "SELECT idbarang FROM stock WHERE namabarang = '$barang'";
        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $idbarang = $row['idbarang'];

            // Cek apakah ada request barang yang sedang pending
            $cek = mysqli_query($con, "SELECT * FROM request_barang WHERE idbarang = '$idbarang' AND iduser = '$iduser' AND status = 'pending'");

            if (mysqli_num_rows($cek) > 0) {
                // Jika ada request dengan status 'pending', barang ini ditolak
                echo "<script>
                        alert('Barang \"$barang\" sudah pernah diminta dan masih dalam status pending. Tidak bisa request ulang.');
                        window.location.href = 'request.php';
                    </script>";
                $all_requests_successful = false;
                continue; // Skip barang ini
            }

            // Jika belum ada yang pending atau status sudah selesai (approved), lanjutkan insert
            $insert_sql = "INSERT INTO request_barang (idbarang, iduser, qty, status, tanggal_request)
                           VALUES ($idbarang, $iduser, $jumlah, 'pending', NOW())";

            if (!mysqli_query($con, $insert_sql)) {
                echo "<script>alert('Gagal menambahkan request untuk barang $barang: " . mysqli_error($con) . "');</script>";
                $all_requests_successful = false;
            }
        } else {
            echo "<script>alert('Barang $barang tidak ditemukan dalam database.');</script>";
            $all_requests_successful = false;
        }
    }

    // Jika semua berhasil
    if ($all_requests_successful) {
        echo "<script>
                alert('Permintaan berhasil dikirim. Menunggu persetujuan admin.');
                localStorage.removeItem('cart'); // Menghapus keranjang setelah permintaan berhasil
                window.location.href = 'history.php'; // Redirect ke halaman riwayat
            </script>";
    } else {
        echo "<script>
                alert('Sebagian atau semua permintaan gagal dikirim.');
                window.location.href = 'request.php'; // Kembali ke halaman request jika gagal
            </script>";
    }

    mysqli_close($con);
} else {
    echo "<script>alert('Form tidak disubmit dengan benar.'); window.location.href = 'request.php';</script>";
}
?>
