<?php
require 'function.php'; // koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    $divisi = $role === 'admin' ? 'admin' : $_POST['divisi'];  // Set divisi otomatis untuk admin

    // Validasi password
    if ($password !== $confirm_password) {
        echo "<script>alert('Password dan konfirmasi tidak cocok!'); window.location='register.php';</script>";
        exit();
    }

    // Tanpa hash password (untuk keperluan testing)
    $hashed_password = $password;

    // Cek apakah username/email sudah digunakan
    if ($role === 'admin') {
        $sql_check = "SELECT * FROM admin WHERE email = ? OR username = ?";
    } else {
        $sql_check = "SELECT * FROM user WHERE email = ? OR username = ?";
    }

    $stmt_check = $con->prepare($sql_check);
    $stmt_check->bind_param('ss', $email, $username);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        echo "<script>alert('Username atau email sudah terdaftar!'); window.location='register.php';</script>";
        $stmt_check->close();
        exit();
    }

    // Insert user baru
    if ($role === 'admin') {
        $sql = "INSERT INTO admin (username, email, password, divisi) VALUES (?, ?, ?, ?)";
    } else {
        $sql = "INSERT INTO user (username, email, password, divisi) VALUES (?, ?, ?, ?)";
    }

    $stmt = $con->prepare($sql);
    $stmt->bind_param('ssss', $username, $email, $hashed_password, $divisi);

    if ($stmt->execute()) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal registrasi: " . $stmt->error . "'); window.location='register.php';</script>";
    }

    $stmt->close();
    $stmt_check->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="register.css">
    <script>
        // JavaScript untuk menyembunyikan form divisi jika memilih role admin
        window.onload = function() {
            var role = document.getElementById("role").value;
            var divisiGroup = document.getElementById("divisi-group");
            var divisiInput = document.getElementById("divisi");

            // Mengecek apakah role adalah admin
            if (role === "admin") {
                divisiGroup.style.display = "none";  // Sembunyikan input divisi
                divisiInput.value = "admin";  // Set divisi menjadi admin otomatis
            }

            // Event listener untuk memilih role
            document.getElementById("role").addEventListener("change", function() {
                role = this.value;
                if (role === "admin") {
                    divisiGroup.style.display = "none";  // Sembunyikan input divisi
                    divisiInput.value = "admin";  // Set divisi menjadi admin otomatis
                } else {
                    divisiGroup.style.display = "block";  // Tampilkan input divisi untuk user
                    divisiInput.value = "";  // Kosongkan input divisi
                }
            });
        }
    </script>
</head>

<body>
    <div class="register-wrapper">
        <div class="illustration">
            <h2>Welcome to E-Inventory</h2>
            <p>Manage your stock effortlessly with a modern dashboard</p>
        </div>
        <div class="register-container">
            <h2>Create Account</h2>
            <form method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
                <div class="form-group" id="divisi-group">
                    <label for="divisi">Divisi</label>
                    <input type="text" id="divisi" name="divisi" placeholder="Enter your divisi" required>
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" required>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>

</html>
