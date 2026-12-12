<?php
require '../config/koneksi.php';
require '../config/fungsi.php';
cek_login();

// hapus hanya boleh lewat POST dan harus ada token yang benar
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !cek_token($_POST['token'] ?? '')) {
    $_SESSION['pesan'] = "Permintaan hapus tidak valid.";
    header("Location: menu.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

// ambil nama gambar dulu supaya filenya ikut terhapus
$stmt = mysqli_prepare($koneksi, "SELECT gambar FROM menu WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$menu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($menu) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM menu WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    hapus_gambar($menu['gambar']);
    $_SESSION['pesan'] = "Menu berhasil dihapus.";
} else {
    $_SESSION['pesan'] = "Data menu tidak ditemukan.";
}

header("Location: menu.php");
exit;
