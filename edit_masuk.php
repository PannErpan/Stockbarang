<?php
require 'function.php';

// Ambil data berdasarkan ID
if (isset($_GET['id'])) {
    $idmasuk = (int) $_GET['id'];
    $query = "SELECT * FROM masuk WHERE idmasuk = ?";
    if ($stmt = mysqli_prepare($con, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $idmasuk);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        if (!$data) {
            echo "<script>alert('Data tidak ditemukan!'); window.location='masuk.php';</script>";
            exit;
        }
    }
} else {
    echo "<script>alert('ID tidak valid!'); window.location='masuk.php';</script>";
    exit;
}

// Proses Update Data
if (isset($_POST['update'])) {
    $tanggal = $_POST['tanggal'];
    $qty = $_POST['qty'];
    $keterangan = $_POST['keterangan'];
    $suplier = $_POST['suplier'];

    $updateQuery = "UPDATE masuk SET tanggal = ?, qty = ?, keterangan = ?, suplier = ? WHERE idmasuk = ?";
    if ($stmt = mysqli_prepare($con, $updateQuery)) {
        mysqli_stmt_bind_param($stmt, "ssssi", $tanggal, $qty, $keterangan, $suplier, $idmasuk);
        $success = mysqli_stmt_execute($stmt);

        if ($success) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location='masuk.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data!'); window.location='edit_masuk.php?id=$idmasuk';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Masuk</title>
    <link rel="stylesheet" href="edit_masuk.css">
</head>

<body>
    <div class="form-container">
        <h2>Edit Data Barang Masuk</h2>
        <form method="POST" action="">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" value="<?= htmlspecialchars($data['tanggal']); ?>" required>

            <label for="qty">Jumlah (Qty)</label>
            <input type="number" name="qty" id="qty" value="<?= htmlspecialchars($data['qty']); ?>" required>

            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="4"
                required><?= htmlspecialchars($data['keterangan']); ?></textarea>

            <label for="suplier">suplier</label>
            <input type="text" name="suplier" id="suplier" value="<?= htmlspecialchars($data['suplier']); ?>" required>

            <div class="form-actions">
                <button type="submit" name="update">Update</button>
                <a href="masuk.php" class="btn-back">Kembali</a>

            </div>
        </form>
    </div>
</body>

</html>