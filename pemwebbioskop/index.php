
<?php
session_start();
include "connection.php";

if (!isset($_SESSION['username'])) {
    header("Location: masuk.php?status=belum_login");
}

$data = mysqli_query($koneksi, "SELECT * FROM film");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<style>
    .header-section {
            background-color: #273642ff;
            color: white;
            padding: 20px;
            margin-bottom: 30px;
        }
</style>
<body>
    <div class="header-section">
            <h1>Manajemen Film Bioskop</h1>
            <p>Selamat datang, <?=$_SESSION['username'];?>! <a href="keluar.php" class="text-white">Logout</a></p>
            
    </div>
<div class="container mt-5">
    <a href="add.php" class="btn btn-success mt-3">Tambah Film</a>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>ID Film</th>
                <th>Judul Film</th>
                <th>Sutradara</th>
                <th>Harga Tiket</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php 
            $total = 0;
            while ($x = mysqli_fetch_assoc($data)) { 
                $total += $x['harga_tiket'];
            ?>
            <tr>
                <td><?=$x['id_film'];?></td>
                <td><?=$x['judul_film'];?></td>
                <td><?=$x['sutradara'];?></td>
                <td>Rp <?=number_format($x['harga_tiket']);?></td>
                <td>
                    <a class="btn btn-secondary btn-sm" href="edit.php?id=<?=$x['id_film'];?>">Edit</a>
                    <a class="btn btn-danger btn-sm" href="delete.php?id=<?=$x['id_film'];?>" onclick="return confirm('Hapus film ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <h5 class="mt-3">Total Harga Tiket Rp <?=number_format($total);?></h5>
</div>

</body>
</html>
