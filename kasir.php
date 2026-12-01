<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/Akses.php';
require_once __DIR__ . '/classes/barang.php';

$db = new Database();
$auth = new Auth($db->conn);

if (!$auth->cekLogin()) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {
    $auth->logout();
    header("Location: login.php");
    exit;
}

$userAktif = $auth->userAktif();
$akses = new Akses($userAktif['role']);

if ($akses->getRole() !== 'kasir') {
    header("Location: index.php");
    exit;
}

$barang = new Barang($db->conn);
$notif = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_jual'])) {
    $notif = $barang->transaksiJual($_POST['barang_id'] ?? 0, $_POST['qty'] ?? 0);
}

$listBarang = $barang->ambilSemua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Transaksi Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="topbar-app py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <strong>Halaman Kasir</strong>
            <span class="badge bg-info text-dark ms-2"><?= htmlspecialchars($userAktif['role']) ?></span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="small text-muted">Kasir: <?= htmlspecialchars($userAktif['username']) ?></span>
            <a href="kasir.php?logout=1" class="btn btn-sm btn-outline-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <h4 class="mb-3">Transaksi Penjualan</h4>

    <?php if ($notif): ?>
        <div class="alert <?= $notif['ok'] ? 'alert-success' : 'alert-danger' ?> py-2">
            <?= htmlspecialchars($notif['pesan']) ?>
        </div>
    <?php endif; ?>

    <div class="box-panel p-3 mb-4">
        <form method="POST" class="row g-2 align-items-end">
            <div class="col-md-7">
                <label class="form-label small">Pilih Barang</label>
                <select name="barang_id" class="form-select" required>
                    <option value="">-- Pilih barang --</option>
                    <?php foreach ($listBarang as $b): ?>
                        <option value="<?= $b['id'] ?>">
                            <?= htmlspecialchars($b['nama_barang']) ?> — Rp <?= number_format($b['harga'], 0, ',', '.') ?> (Stok: <?= $b['stok'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Jumlah Beli</label>
                <input type="number" name="qty" min="1" class="form-control" placeholder="Qty" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="proses_jual" class="btn btn-success w-100">Proses Jual</button>
            </div>
        </form>
    </div>

    <div class="box-panel p-3">
        <h6 class="mb-3">Daftar Stok Saat Ini</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Sisa Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($listBarang) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center py-3">Belum ada barang dari admin.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($listBarang as $b): ?>
                            <?php $st = IndukData::statusStok($b['stok']); ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                                <td><?= htmlspecialchars($b['nama_kategori']) ?></td>
                                <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                                <td><?= $b['stok'] ?></td>
                                <td>
                                    <span class="badge <?= $st == 'Aman' ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $st ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>