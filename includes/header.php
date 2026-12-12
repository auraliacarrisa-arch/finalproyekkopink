<?php
// header dan navbar untuk halaman visitor
// variabel $judul dan $halaman diisi dari masing-masing halaman
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> - KoPink</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="navbar-logo">
        <div class="logo animate-fade-in">KoPink</div>
        <nav class="navbar animate-fade-in">
            <div class="menu-links">
                <a href="index.php" <?= $halaman == 'home' ? 'class="active"' : '' ?>>home</a>
                <a href="about.php" <?= $halaman == 'about' ? 'class="active"' : '' ?>>about</a>
                <a href="menu.php" <?= $halaman == 'menu' ? 'class="active"' : '' ?>>menu</a>
                <a href="service.php" <?= $halaman == 'service' ? 'class="active"' : '' ?>>service</a>
                <a href="admin/login.php">admin</a>
            </div>
        </nav>
    </div>
