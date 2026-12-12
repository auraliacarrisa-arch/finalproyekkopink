<?php
require 'config/fungsi.php';

$judul = "About";
$halaman = "about";

include 'includes/header.php';
?>

    <main class="about-container">

        <div class="about-image animate-slide-in">
            <img src="img/about.webp" alt="Foto Kopi KoPink">
            <div class="image-deco-box"></div>
        </div>

        <div class="about-text animate-fade-in">
            <span class="sub-title">Tentang Kami</span>
            <h1>Menyedu Kebahagiaan di Setiap Cangkir</h1>
            <p>
                Selamat datang di <strong>KoPink (Kopi Pink)</strong>! Kami percaya bahwa kopi bukan sekadar minuman penahan kantuk, melainkan sebuah seni dan jembatan kehangatan cerita antar manusia. Dibuat khusus oleh mahasiswa Sistem Informasi untuk menemani hari-hari produktif Anda.
            </p>
            <p>
                Setiap biji kopi kami pilih dari perkebunan lokal terbaik, diseduh dengan presisi tinggi untuk menghasilkan cita rasa yang seimbang, manis, dan bikin nagih. Tempat terbaik untuk coding, berdiskusi kelompok, atau sekadar bersantai.
            </p>

            <a href="menu.php" class="btn-explore">Jelajahi Menu</a>
        </div>

    </main>

<?php include 'includes/footer.php'; ?>
