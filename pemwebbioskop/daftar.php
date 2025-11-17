
<?php
include "connection.php";

if (isset($_POST['daftar'])) {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];


    if ($password !== $confirm) {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
    } else {


        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Username sudah digunakan, silakan pilih username lain!');</script>";
        } else {


            $hash = password_hash($password, PASSWORD_DEFAULT);


            mysqli_query($koneksi, 
                "INSERT INTO users (nama_lengkap, username, password)
                 VALUES ('$fullname', '$username', '$hash')");

            header("Location: masuk.php?status=registered");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .image {
            width: 700px;
            height: 770px;
        }
        body {
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 p-0">
            <img src="film.jpg" class="image" alt="">
        </div>

        <div class="col-md-6 d-flex align-items-center">
            <div class="form-card w-75">

                <h3 class="fw-bold">Register</h3>
                <p class="text-secondary">Isi semua data dengan benar</p>

                <form method="POST">

                    <label>Nama Lengkap</label>
                    <input type="text" name="fullname"
                           class="form-control mb-3"
                           placeholder="Nama Lengkap" required>

                    <label>Username</label>
                    <input type="text" name="username"
                           class="form-control mb-3"
                           placeholder="Username" required>

                    <label>Password</label>
                    <input type="password" name="password"
                           class="form-control mb-3"
                           placeholder="Password" required>

                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password"
                           class="form-control mb-3"
                           placeholder="Konfirmasi Password" required>

                    <button class="btn btn-dark" name="daftar">Register</button>
                    <a href="masuk.php" class="btn btn-secondary">Kembali</a>

                    <p class="mt-3">Sudah punya akun?
                        <a href="masuk.php">Login di sini</a>
                    </p>

                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>
