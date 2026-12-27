<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung arahkan ke halaman pesanan
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: pesanan.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($query) === 1) {
        $admin = mysqli_fetch_assoc($query);
        // Verifikasi password hash
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username']  = $admin['username'];
            header("Location: pesanan.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Naisha Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf8f5; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { width: 100%; max-width: 400px; border: none; }
        .btn-login { background-color: #8b4513; color: white; }
        .btn-login:hover { background-color: #5c2e0e; color: white; }
    </style>
</head>
<body>

<div class="card shadow p-4">
    <div class="text-center mb-4">
        <h3 class="fw-bold" style="color: #8b4513;">🍞 Naisha Bakery</h3>
        <p class="text-muted small">Login Admin untuk Kelola Pesanan</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Username</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-login w-100 fw-bold mb-3">Masuk</button>
        <div class="text-center">
            <a href="index.php" class="text-decoration-none small text-muted">← Kembali ke Halaman Utama</a>
        </div>
    </form>
</div>

</body>
</html>