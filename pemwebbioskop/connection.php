<?php
$koneksi = mysqli_connect("localhost", "root", "", "film");

if (!$koneksi) {
    die("Koneksi gagal : " . mysqli_connect_error());
}
?>