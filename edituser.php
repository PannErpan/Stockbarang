<?php
require 'function.php';
require 'cek.php';

if (isset($_GET['id']) && isset($_GET['tipe'])) {
    $id = $_GET['id'];
    $tipe = $_GET['tipe'];

    // Pilih tabel dan field berdasarkan tipe
    if ($tipe == 'user') {
        $query = "SELECT * FROM user WHERE iduser = ?";
        $updateQuery = "UPDATE user SET username = ?, email = ?, divisi = ? WHERE iduser = ?";
    } elseif ($tipe == 'admin') {
        $query = "SELECT * FROM admin WHERE idadmin = ?";
        $updateQuery = "UPDATE admin SET username = ?, email = ?, divisi = ? WHERE idadmin = ?";
    } else {
        echo "<script>alert('Tipe user tidak valid!'); window.location='data_pegawai.php';</script>";
        exit();
    }

    // Ambil data user/admin
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='data_pegawai.php';</script>";
        exit();
    }

    $data = $result->fetch_assoc();

    // Proses update
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $divisi = $_POST['divisi'];

        $stmtUpdate = $con->prepare($updateQuery);
        $stmtUpdate->bind_param('sssi', $username, $email, $divisi, $id);

        if ($stmtUpdate->execute()) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location='data_pegawai.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data!');</script>";
        }
    }
} else {
    echo "<script>alert('ID atau tipe tidak ditemukan!'); window.location='data_pegawai.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pegawai</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <div class="register-container">
        <h2>Edit Data Pegawai</h2>
        <form method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= $data['username']; ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= $data['email']; ?>" required>
            </div>
            <div class="form-group">
                <label>Divisi</label>
                <input type="text" name="divisi" value="<?= $data['divisi']; ?>" required>
            </div>
            <button type="submit" class="btn">Update</button>
        </form>
        <a href="data_pegawai.php" class="back-btn">Kembali</a>
    </div>
</body>
</html>
