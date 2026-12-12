<?php
require '../config/koneksi.php';
require '../config/fungsi.php';
cek_login();

$judul = "Dashboard";
$halaman = "dashboard";

// hitung jumlah data
$total    = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM menu"))[0];
$tampil   = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM menu WHERE status = 'tampil'"))[0];
$sembunyi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM menu WHERE status = 'sembunyi'"))[0];

$per_kategori = mysqli_query($koneksi, "SELECT kategori, COUNT(*) AS jumlah FROM menu GROUP BY kategori");
$terbaru = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY id DESC LIMIT 5");

include 'header.php';
?>

        <h1 class="judul-admin">Dashboard</h1>
        <p class="sapaan">Halo, <strong><?= e($_SESSION['admin_nama']) ?></strong>. Selamat datang di panel admin KoPink.</p>

        <div class="kotak-statistik">
            <div class="statistik">
                <span class="angka"><?= (int)$total ?></span>
                <span class="label">Total Menu</span>
            </div>
            <div class="statistik">
                <span class="angka"><?= (int)$tampil ?></span>
                <span class="label">Ditampilkan</span>
            </div>
            <div class="statistik">
                <span class="angka"><?= (int)$sembunyi ?></span>
                <span class="label">Disembunyikan</span>
            </div>
            <?php while ($k = mysqli_fetch_assoc($per_kategori)) : ?>
                <div class="statistik">
                    <span class="angka"><?= (int)$k['jumlah'] ?></span>
                    <span class="label"><?= e($k['kategori']) ?></span>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="kotak-putih">
            <div class="baris-judul">
                <h2>Menu Terbaru</h2>
                <a href="tambah.php" class="btn-admin">+ Tambah Menu</a>
            </div>
            <div class="tabel-scroll">
                <table class="tabel-admin">
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                    <?php while ($m = mysqli_fetch_assoc($terbaru)) : ?>
                        <tr>
                            <td><?= e($m['nama']) ?></td>
                            <td><?= e($m['kategori']) ?></td>
                            <td><?= rupiah($m['harga']) ?></td>
                            <td><span class="badge badge-<?= e($m['status']) ?>"><?= e($m['status']) ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>

<?php include 'footer.php'; ?>
