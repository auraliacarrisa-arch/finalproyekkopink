<?php
require '../config/koneksi.php';
require '../config/fungsi.php';
cek_login();

$judul = "Edit Menu";
$halaman = "menu";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ambil data lama
$stmt = mysqli_prepare($koneksi, "SELECT * FROM menu WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$menu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$menu) {
    $_SESSION['pesan'] = "Data menu tidak ditemukan.";
    header("Location: menu.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $kategori  = $_POST['kategori'] ?? '';
    $harga     = trim($_POST['harga'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status    = $_POST['status'] ?? '';

    // isi ulang form kalau ada error
    $menu['nama'] = $nama;
    $menu['kategori'] = $kategori;
    $menu['harga'] = $harga;
    $menu['deskripsi'] = $deskripsi;
    $menu['status'] = $status;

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
        $gambar_baru = upload_gambar($_FILES['gambar'], $error);

        if ($gambar_baru !== false) {
            $harga_int = (int)$harga;
            $gambar_lama = $menu['gambar'];
            // kalau tidak upload foto baru, pakai foto lama
            $gambar_simpan = $gambar_baru ?? $gambar_lama;

            $stmt = mysqli_prepare($koneksi, "UPDATE menu SET nama = ?, kategori = ?, harga = ?, deskripsi = ?, gambar = ?, status = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssisssi", $nama, $kategori, $harga_int, $deskripsi, $gambar_simpan, $status, $id);

            if (mysqli_stmt_execute($stmt)) {
                if ($gambar_baru !== null) {
                    hapus_gambar($gambar_lama);
                }
                $_SESSION['pesan'] = "Menu berhasil diubah.";
                header("Location: menu.php");
                exit;
            } else {
                $error = "Gagal mengubah data.";
            }
        }
    }
}

$token = buat_token();

include 'header.php';
?>

        <h1 class="judul-admin">Edit Menu</h1>

        <div class="kotak-putih">
            <?php if ($error != '') : ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="form-admin">
                <input type="hidden" name="token" value="<?= e($token) ?>">

                <label for="nama">Nama Menu</label>
                <input type="text" id="nama" name="nama" value="<?= e($menu['nama']) ?>" required>

                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <?php foreach (daftar_kategori() as $k) : ?>
                        <option value="<?= e($k) ?>" <?= $menu['kategori'] == $k ? 'selected' : '' ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" min="1" value="<?= e($menu['harga']) ?>" required>

                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"><?= e($menu['deskripsi']) ?></textarea>

                <label>Foto saat ini</label>
                <?php if ($menu['gambar']) : ?>
                    <img src="../uploads/<?= e($menu['gambar']) ?>" class="foto-preview" alt="">
                <?php else : ?>
                    <p class="catatan">Belum ada foto.</p>
                <?php endif; ?>

                <label for="gambar">Ganti foto (kosongkan kalau tidak diganti)</label>
                <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">

                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="tampil" <?= $menu['status'] == 'tampil' ? 'selected' : '' ?>>Tampilkan</option>
                    <option value="sembunyi" <?= $menu['status'] == 'sembunyi' ? 'selected' : '' ?>>Sembunyikan</option>
                </select>

                <div class="tombol-form">
                    <button type="submit" class="btn-admin">Simpan Perubahan</button>
                    <a href="menu.php" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>

<?php include 'footer.php'; ?>
