<?php
// fungsi-fungsi bantuan yang dipakai di banyak halaman

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// biar aman dari XSS saat menampilkan data
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return "Rp " . number_format((int)$angka, 0, ',', '.');
}

function sudah_login()
{
    return isset($_SESSION['admin_id']);
}

// dipanggil di paling atas setiap halaman admin
function cek_login()
{
    if (!sudah_login()) {
        header("Location: login.php");
        exit;
    }
}

// token csrf untuk form tambah, edit, dan hapus
function buat_token()
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token'];
}

function cek_token($token)
{
    return isset($_SESSION['token']) && is_string($token) && hash_equals($_SESSION['token'], $token);
}

// upload gambar menu
// return: nama file kalau berhasil, null kalau tidak ada file, false kalau gagal
function upload_gambar($file, &$pesan)
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $pesan = "Upload gambar gagal.";
        return false;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $pesan = "Ukuran gambar maksimal 2 MB.";
        return false;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $boleh = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $boleh) || !@getimagesize($file['tmp_name'])) {
        $pesan = "File harus berupa gambar (jpg, png, webp).";
        return false;
    }

    $nama_baru = uniqid('menu_') . '.' . $ext;
    $tujuan = __DIR__ . '/../uploads/' . $nama_baru;
    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        $pesan = "Gagal menyimpan gambar.";
        return false;
    }
    return $nama_baru;
}

function hapus_gambar($nama)
{
    if ($nama) {
        $path = __DIR__ . '/../uploads/' . basename($nama);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

// daftar kategori yang valid
function daftar_kategori()
{
    return ['Coffee', 'Milkshake', 'Pastry'];
}
