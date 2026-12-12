<?php
require '../config/koneksi.php';
require '../config/fungsi.php';
cek_login();

$judul = "Tambah Menu";
$halaman = "menu";

$error = "";
$nama = $kategori = $deskripsi = "";
$harga = "";
$status = "tampil";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $kategori  = $_POST['kategori'] ?? '';
    $harga     = trim($_POST['harga'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status    = $_POST['status'] ?? '';

    // validasi input
    if (!cek_token($_POST['token'] ?? '')) {
        $error = "Sesi form tidak valid, silakan coba lagi.";
    } elseif ($nama == '' || strlen($nama) > 100) {
        $error = "Nama menu wajib diisi (maksimal 100 karakter).";
    } elseif (!in_array($kategori, daftar_kategori())) {
        $error = "Kategori tidak valid.";
    } elseif (!ctype_digit($harga) || (int)$harga <= 0) {
        $error = "Harga harus berupa angka lebih dari 0.";
    } elseif (!in_array($status, ['tampil', 'sembunyi'])) {
        $error = "Status tidak valid.";
    } else {
        $gambar = upload_gambar($_FILES['gambar'], $error);

        if ($gambar !== false) {
            $harga_int = (int)$harga;
            $stmt = mysqli_prepare($koneksi, "INSERT INTO menu (nama, kategori, harga, deskripsi, gambar, status) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssisss", $nama, $kategori, $harga_int, $deskripsi, $gambar, $status);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['pesan'] = "Menu berhasil ditambahkan.";
                header("Location: menu.php");
                exit;
            } else {
                $error = "Gagal menyimpan data.";
            }
        }
    }
}

$token = buat_token();

include 'header.php';
?>

        <h1 class="judul-admin">Tambah Menu</h1>

        <div class="kotak-putih">
            <?php if ($error != '') : ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="form-admin">
                <input type="hidden" name="token" value="<?= e($token) ?>">

                <label for="nama">Nama Menu</label>
                <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required>

                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <?php foreach (daftar_kategori() as $k) : ?>
                        <option value="<?= e($k) ?>" <?= $kategori == $k ? 'selected' : '' ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" min="1" value="<?= e($harga) ?>" required>

                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"><?= e($deskripsi) ?></textarea>

                <label for="gambar">Foto (jpg / png / webp, maks 2 MB)</label>
                <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">

                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="tampil" <?= $status == 'tampil' ? 'selected' : '' ?>>Tampilkan</option>
                    <option value="sembunyi" <?= $status == 'sembunyi' ? 'selected' : '' ?>>Sembunyikan</option>
                </select>

                <div class="tombol-form">
                    <button type="submit" class="btn-admin">Simpan</button>
                    <a href="menu.php" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>

<?php include 'footer.php'; ?>
