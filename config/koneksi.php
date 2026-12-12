<?php
// koneksi ke database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kopink";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal, cek file config/koneksi.php");
}

mysqli_set_charset($koneksi, "utf8mb4");
