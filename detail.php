<?php
require 'config/koneksi.php';
require 'config/fungsi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM menu WHERE id = ? AND status = 'tampil'");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$menu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$judul = $menu ? $menu['nama'] : "Menu tidak ditemukan";
$halaman = "menu";
3
include 'includes/header.php';
?>

    <main class="wrapper-menu animate-fade-in">

        <?php if (!$menu) : ?>
            <p class="kosong">Menu tidak ditemukan atau sudah tidak ditampilkan.</p>
            <p class="kosong"><a href="menu.php" class="link-kembali">&laquo; kembali ke daftar menu</a></p>
        <?php else : ?>
            <div class="detail-menu">
                <div class="detail-gambar">
                    <?php if ($menu['gambar']) : ?>
                        <img src="uploads/<?= e($menu['gambar']) ?>" alt="<?= e($menu['nama']) ?>">
                    <?php else : ?>
                        <div class="tanpa-gambar">Belum ada foto</div>
                    <?php endif; ?>
                </div>
                <div class="detail-info">
                    <span class="tagline"><?= e($menu['kategori']) ?></span>
                    <h1><?= e($menu['nama']) ?></h1>
                    <div class="tag-harga"><?= rupiah($menu['harga']) ?></div>
                    <p><?= nl2br(e($menu['deskripsi'])) ?></p>
                    <a href="menu.php" class="btn-explore">Kembali ke Menu</a>
                </div>
            </div>
        <?php endif; ?>

    </main>

<?php include 'includes/footer.php'; ?>
