<?php
// Koneksi database
require 'function.php';

// Cek koneksi
if (!$con) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil data berdasarkan ID jika ada
if (isset($_GET['id'])) {
    $idbarang = (int) $_GET['id']; // Casting ID untuk menghindari injeksi SQL
    $query = "SELECT * FROM stock WHERE idbarang = ?";

    // Menggunakan prepared statement untuk keamanan
    if ($stmt = mysqli_prepare($con, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $idbarang); // Bind parameter
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        // Jika data tidak ditemukan
        if (!$data) {
            echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
            exit;
        }
        mysqli_stmt_close($stmt); // Menutup prepared statement
    }
}

// Proses update data
if (isset($_POST['update'])) {
    $namabarang = mysqli_real_escape_string($con, $_POST['namabarang']); // Menghindari XSS
    $deskripsi = mysqli_real_escape_string($con, $_POST['deskripsi']);
    $stock = (int) $_POST['stock']; // Casting stock sebagai integer
    $satuan = mysqli_real_escape_string($con, $_POST['satuan']);

    // Menyiapkan query update dengan prepared statement
    $updateQuery = "UPDATE stock SET namabarang = ?, deskripsi = ?, stock = ? , satuan = ? WHERE idbarang = ?";
    if ($stmt = mysqli_prepare($con, $updateQuery)) {
        mysqli_stmt_bind_param($stmt, "ssisi", $namabarang, $deskripsi, $stock, $satuan, $idbarang);// Bind parameter
        $updateResult = mysqli_stmt_execute($stmt);

        if ($updateResult) {
            echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal mengupdate data!');</script>";
        }
        mysqli_stmt_close($stmt); // Menutup prepared statement
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="edit.css"> <!-- Link CSS eksternal -->
</head>

<body>
    <div class="form-container">
        <h2>Edit Data Barang</h2>
        <form method="POST" action="">
            <label for="namabarang">Nama Barang:</label>
            <input type="text" id="namabarang" name="namabarang" value="<?= htmlspecialchars($data['namabarang']); ?>"
                required><br><br>

            <label for="deskripsi">Deskripsi:</label>
            <textarea id="deskripsi" name="deskripsi"
                required><?= htmlspecialchars($data['deskripsi']); ?></textarea><br><br>

            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" value="<?= htmlspecialchars($data['stock']); ?>"
                required><br><br>

            <label for="satuan">Satuan:</label>
            <input type="text" id="satuan" name="satuan" value="<?= htmlspecialchars($data['satuan']); ?>"
                required><br><br>

            <button type="submit" name="update">Update</button>
            <a href="masuk.php" class="btn-back">Kembali</a>
        </form>
    </div>
</body>

</html>