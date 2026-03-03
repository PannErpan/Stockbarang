<?php
require 'function.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cek ke tabel admin
    $cekAdmin = mysqli_query($con, "SELECT * FROM admin WHERE email='$email' AND password='$password'");

    // Cek ke tabel user
    $cekUser = mysqli_query($con, "SELECT * FROM user WHERE email='$email' AND password='$password'");

    if (mysqli_num_rows($cekAdmin) > 0) {
        $data = mysqli_fetch_assoc($cekAdmin);
        $_SESSION['log'] = 'True';
        $_SESSION['username'] = $data['username'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['role'] = 'admin';
        $_SESSION['idadmin'] = $data['idadmin'];

        header('Location: dashboard.php');
        exit();

    } elseif (mysqli_num_rows($cekUser) > 0) {
        $data = mysqli_fetch_assoc($cekUser);
        $_SESSION['log'] = 'True';
        $_SESSION['username'] = $data['username'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['role'] = 'user';
        $_SESSION['iduser'] = $data['iduser'];

        header('Location: USER/index_user.php');
        exit();

    } else {
        echo "<script>alert('Email atau Password salah!'); window.location='login.php';</script>";
        exit();
    }
}

// Kalau user udah login, langsung redirect ke dashboard masing-masing
if (isset($_SESSION['log'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: dashboard.php');
    } elseif ($_SESSION['role'] == 'user') {
        header('Location: USER/index_user.php');
    }
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Inventory</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="left-panel">
            <h2>Welcome to E-Inventory</h2>
            <p>Manage your stock effortlessly with a modern dashboard</p>
        </div>
        <div class="right-panel">
            <div class="form-box">
                <h3>Login</h3>
                <form method="post">
                    <div class="input-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" name="login" class="btn-login">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>