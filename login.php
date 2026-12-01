<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Auth.php';

$db = new Database();
$auth = new Auth($db->conn);

if ($auth->cekLogin()) {
    $u = $auth->userAktif();
    header("Location: " . ($u['role'] === 'kasir' ? "kasir.php" : "index.php"));
    exit;
}

$pesanError = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['masuk'])) {
    $ok = $auth->login($_POST['username'] ?? '', $_POST['password'] ?? '');
    if ($ok) {
        $u = $auth->userAktif();
        header("Location: " . ($u['role'] === 'kasir' ? "kasir.php" : "index.php"));
        exit;
    } else {
        $pesanError = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Kasir & Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<div class="login-box">
    <h4 class="mb-1">Login Aplikasi Kasir</h4>
    <p class="text-muted small mb-4">Masuk pakai akun admin atau kasir</p>

    <?php if ($pesanError !== ""): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($pesanError) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="masuk" class="btn btn-success w-100">Masuk</button>
    </form>
</div>
</body>
</html>