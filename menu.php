<?php
require 'config/koneksi.php';
require 'config/fungsi.php';

$judul = "Menu";
$halaman = "menu";

// ambil kata kunci pencarian dan filter kategori dari url
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

if ($kategori != '' && !in_array($kategori, daftar_kategori())) {
    $kategori = '';
}

$sql = "SELECT * FROM menu WHERE status = 'tampil'";
$tipe = "";
$param = [];

if ($cari != '') {
    $sql .= " AND nama LIKE ?";
    $tipe .= "s";
    $param[] = "%" . $cari . "%";
}
if ($kategori != '') {
    $sql .= " AND kategori = ?";
    $tipe .= "s";
    $param[] = $kategori;
}
$sql .= " ORDER BY kategori, nama";

$stmt = mysqli_prepare($koneksi, $sql);
if ($tipe != '') {
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

// kelompokkan per kategori supaya tampilannya sama seperti desain awal
$data = [];
while ($row = mysqli_fetch_assoc($hasil)) {
    $data[$row['kategori']][] = $row;
}

$judul_kategori = [
    'Coffee'    => '☕ Coffee Series',
    'Milkshake' => '🥤 Milkshake Series',
    'Pastry'    => '🥐 Pastries & Kue'
];

include 'includes/header.php';
?>

    <main class="wrapper-menu animate-fade-in">

        <div class="header-halaman">
            <span class="tagline">Daftar Menu</span>
            <h1>Pilihan Varian KoPink</h1>
            <p>Semua menu premium kami dipatok rata satu harga biar ga pusing mikirin kembalian!</p>
        </div>

        <form method="get" action="menu.php" class="search-box">
            <input type="text" name="cari" placeholder="cari menu..." value="<?= e($cari) ?>">
            <select name="kategori">
                <option value="">Semua kategori</option>
                <?php foreach (daftar_kategori() as $k) : ?>
                    <option value="<?= e($k) ?>" <?= $kategori == $k ? 'selected' : '' ?>><?= e($k) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Cari</button>
        </form>

        <?php if (count($data) == 0) : ?>
            <p class="kosong">Menu yang kamu cari tidak ditemukan.</p>
        <?php endif; ?>

        <?php foreach ($data as $nama_kat => $daftar) : ?>
            <h2 class="judul-kategori"><?= e($judul_kategori[$nama_kat]) ?></h2>
            <div class="grid-produk">
                <?php foreach ($daftar as $m) : ?>
                    <a href="detail.php?id=<?= (int)$m['id'] ?>" class="kartu-menu kartu-link">
                        <?php if ($m['gambar']) : ?>
                            <img src="uploads/<?= e($m['gambar']) ?>" alt="<?= e($m['nama']) ?>">
                        <?php else : ?>
                            <div class="tanpa-gambar">Belum ada foto</div>
                        <?php endif; ?>
                        <h3><?= e($m['nama']) ?></h3>
                        <div class="tag-harga"><?= rupiah($m['harga']) ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

    </main>

<?php include 'includes/footer.php'; ?>
