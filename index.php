<?php
require 'config/koneksi.php';
require 'config/fungsi.php';

$judul = "Home";
$halaman = "home";

// ambil 3 menu terbaru yang statusnya tampil
$hasil = mysqli_query($koneksi, "SELECT * FROM menu WHERE status = 'tampil' ORDER BY id DESC LIMIT 3");

include 'includes/header.php';
?>

    <main class="hero-container">

        <div class="hero-text">
            <h1 style="text-align: left;">Big Coffee</h1>
            <p>Iced americanos, cloud topped lattes and slow cold brew,<br> poured so generously you could sit on the lid.</p>
            <a href="menu.php" class="btn-order">Lihat Menu</a>
        </div>

        <div class="login-card">
            <h2>login admin</h2>
            <form action="admin/login.php" method="post" class="form-login-home">
                <input type="text" name="username" placeholder="enter username here" required>
                <input type="password" name="password" placeholder="enter password here" required>
                <button type="submit" class="btn-login">login</button>
            </form>
            <p class="signup-text">khusus pengelola KoPink. Pengunjung tidak perlu login.</p>
        </div>

    </main>

    <section class="wrapper-menu">
        <h2 class="judul-kategori">Menu Terbaru</h2>
        <div class="grid-produk">
            <?php while ($m = mysqli_fetch_assoc($hasil)) : ?>
                <a href="detail.php?id=<?= (int)$m['id'] ?>" class="kartu-menu kartu-link">
                    <?php if ($m['gambar']) : ?>
                        <img src="uploads/<?= e($m['gambar']) ?>" alt="<?= e($m['nama']) ?>">
                    <?php else : ?>
                        <div class="tanpa-gambar">Belum ada foto</div>
                    <?php endif; ?>
                    <h3><?= e($m['nama']) ?></h3>
                    <div class="tag-harga"><?= rupiah($m['harga']) ?></div>
                </a>
            <?php endwhile; ?>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
