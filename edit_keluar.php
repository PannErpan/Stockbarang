<?php
require 'function.php'; // Pastikan koneksi database Anda ada di sini

// Ambil data berdasarkan ID
if (isset($_GET['id'])) {
    $idkeluar = (int)$_GET['id']; // Ambil ID yang dikirimkan via URL
    $query = "SELECT * FROM keluar WHERE idkeluar = ?";
    
    if ($stmt = mysqli_prepare($con, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $idkeluar);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        if (!$data) {
            echo "<script>alert('Data tidak ditemukan!'); window.location='keluar.php';</script>";
            exit;
        }
    }
} else {
    echo "<script>alert('ID tidak valid!'); window.location='keluar.php';</script>";
    exit;
}

// Proses Update Data
if (isset($_POST['update'])) {
    $tanggal = $_POST['tanggal'];
    $idbarang = $_POST['idbarang']; // ID Barang yang dipilih
    $qty = $_POST['qty'];
    $penerima = $_POST['penerima'];

    $updateQuery = "UPDATE keluar SET tanggal = ?, idbarang = ?, qty = ?, penerima = ? WHERE idkeluar = ?";
    
    if ($stmt = mysqli_prepare($con, $updateQuery)) {
        mysqli_stmt_bind_param($stmt, "siisi", $tanggal, $idbarang, $qty, $penerima, $idkeluar);
        $success = mysqli_stmt_execute($stmt);

        if ($success) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location='keluar.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data!'); window.location='edit_keluar.php?id=$idkeluar';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Keluar</title>
    <link rel="stylesheet" href="edit_keluar.css"> <!-- Link CSS eksternal -->
</head>
<body>
    <div class="form-container">
        <h2>Edit Data Keluar</h2>
        <form method="POST" action="">
            <label for="tanggal">Tanggal:</label>
            <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($data['tanggal']); ?>" required><br><br>

            <label for="idbarang">Nama Barang:</label>
            <select name="idbarang" id="idbarang" required>
                <?php
                // Ambil data barang untuk dropdown
                $barang_query = mysqli_query($con, "SELECT * FROM stock");
                while ($barang = mysqli_fetch_array($barang_query)) {
                    $selected = ($barang['idbarang'] == $data['idbarang']) ? 'selected' : ''; // Pilih yang sesuai
                    echo "<option value='" . $barang['idbarang'] . "' $selected>" . $barang['namabarang'] . "</option>";
                }
                ?>
            </select><br><br>

            <label for="qty">Jumlah:</label>
            <input type="number" id="qty" name="qty" value="<?= htmlspecialchars($data['qty']); ?>" required><br><br>

            <label for="penerima">Penerima:</label>
            <input type="text" id="penerima" name="penerima" value="<?= htmlspecialchars($data['penerima']); ?>" required><br><br>

            <button type="submit" name="update">Update</button>
            <a href="keluar.php">Kembali</a>
        </form>
    </div>
</body>
</html>
