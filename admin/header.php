<?php
// header untuk semua halaman admin
// variabel $judul dan $halaman diisi dari masing-masing halaman
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> - Admin KoPink</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="navbar-logo">
        <div class="logo">KoPink Admin</div>
        <nav class="navbar">
            <div class="menu-links">
                <a href="dashboard.php" <?= $halaman == 'dashboard' ? 'class="active"' : '' ?>>dashboard</a>
                <a href="menu.php" <?= $halaman == 'menu' ? 'class="active"' : '' ?>>data menu</a>
                <a href="../index.php" target="_blank">lihat website</a>
                <a href="logout.php">logout</a>
            </div>
        </nav>
    </div>
    <main class="admin-wrap">
