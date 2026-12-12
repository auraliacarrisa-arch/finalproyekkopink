<?php
require '../config/koneksi.php';
require '../config/fungsi.php';
cek_login();

$judul = "Data Menu";
$halaman = "menu";

// pesan setelah tambah / edit / hapus
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

if ($cari != '') {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM menu WHERE nama LIKE ? ORDER BY id DESC");
    $like = "%" . $cari . "%";
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $hasil = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY id DESC");
}

$token = buat_token();

include 'header.php';
?>

        <div class="baris-judul">
            <h1 class="judul-admin">Data Menu</h1>
            <a href="tambah.php" class="btn-admin">+ Tambah Menu</a>
        </div>

        <?php if ($pesan != '') : ?>
            <div class="alert alert-sukses"><?= e($pesan) ?></div>
        <?php endif; ?>

        <form method="get" class="search-box">
            <input type="text" name="cari" placeholder="cari nama menu..." value="<?= e($cari) ?>">
            <button type="submit">Cari</button>
        </form>

        <div class="kotak-putih">
            <div class="tabel-scroll">
                <table class="tabel-admin">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                    <?php $no = 1; while ($m = mysqli_fetch_assoc($hasil)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if ($m['gambar']) : ?>
                                    <img src="../uploads/<?= e($m['gambar']) ?>" class="foto-kecil" alt="">
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= e($m['nama']) ?></td>
                            <td><?= e($m['kategori']) ?></td>
                            <td><?= rupiah($m['harga']) ?></td>
                            <td><span class="badge badge-<?= e($m['status']) ?>"><?= e($m['status']) ?></span></td>
                            <td class="aksi">
                                <a href="edit.php?id=<?= (int)$m['id'] ?>" class="btn-kecil btn-edit">Edit</a>
                                <form method="post" action="hapus.php" onsubmit="return confirm('Yakin mau hapus menu ini?')">
                                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                    <input type="hidden" name="token" value="<?= e($token) ?>">
                                    <button type="submit" class="btn-kecil btn-hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($no == 1) : ?>
                        <tr><td colspan="7" class="kosong">Belum ada data menu.</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

<?php include 'footer.php'; ?>
