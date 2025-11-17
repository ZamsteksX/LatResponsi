
<?php
include "connection.php";

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul_film'];
    $sutradara = $_POST['sutradara'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "INSERT INTO film VALUES (NULL, '$judul', '$sutradara', '$harga')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<style>
    .header-section {
            background-color: #273642ff;
            color: white;
            padding: 20px;
            margin-bottom: 30px;
        }
</style>
<div class="header-section">
        <div class="container">
            <h1>Tambah Film Baru</h1>
            <p>Isi form untuk menambahkan film</p>
        </div>
    </div>
<body class="bg-light">
<div class="container mt-5">

    <form method="POST">
        <label>Judul Film</label>
        <input type="text" name="judul_film" class="form-control mb-2" required>

        <label>Sutradara</label>
        <input type="text" name="sutradara" class="form-control mb-2" required>

        <label>Harga Tiket (Rp)</label>
        <input type="number" name="harga" class="form-control mb-2" required>

        <button class="btn btn-success" name="simpan">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
