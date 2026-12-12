<?php
require '../config/koneksi.php';
require '../config/fungsi.php';

// kalau sudah login langsung ke dashboard
if (sudah_login()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username == '' || $password == '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id, nama, password FROM admin WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        // password dicek pakai password_verify karena di database disimpan dalam bentuk hash
        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - KoPink</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="halaman-login">
        <div class="login-card kotak-login">
            <h2>login admin</h2>

            <?php if ($error != '') : ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" class="form-login-home">
                <input type="text" name="username" placeholder="username" value="<?= e($_POST['username'] ?? '') ?>" required>
                <input type="password" name="password" placeholder="password" required>
                <button type="submit" class="btn-login">login</button>
            </form>
            <p class="signup-text"><a href="../index.php">&laquo; kembali ke website</a></p>
        </div>
    </div>
</body>
</html>
