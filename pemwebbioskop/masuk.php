
<?php
session_start();
include "connection.php";

$pesan = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] == "registered") $pesan = "Register berhasil! Silakan login.";
    if ($_GET['status'] == "logout") $pesan = "Anda telah logout.";
    if ($_GET['status'] == "belum_login") $pesan = "Silakan login terlebih dahulu!";
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if (password_verify($password, $data['password'])) {

            $_SESSION['username'] = $data['username'];
            $_SESSION['fullname'] = $data['fullname'];

            header("Location: index.php");
            exit;
        } else {
            $pesan = "Password salah!";
        }
    } else {
        $pesan = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<style>
        .image {
            width: 700px;
            height: 770px;
        }
        body {
            overflow: hidden;
        }
    </style>
<body class="bg-light">
    <div class="row">
        <div class="col-md-6 p-0">
            <img src="film.jpg" class="image" alt="">
        </div>
<div class="col-md-6 d-flex mt-5">
            <div class="form-card w-75">
    <h3 class="text-dark fw-bold">Login</h3>
    <p class="text-secondary">Masukkan username dan password</p>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" class="form-control mb-3" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" class="form-control mb-3" placeholder="Masukkan password" required>

        <button class="btn btn-dark" name="login">Login</button>

        <p class="mt-3">
            Belum punya akun? <a href="daftar.php">Daftar di sini</a>
        </p>
    </form>
    </div>
</div>

</body>
</html>
